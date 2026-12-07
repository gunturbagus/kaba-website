<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Order;
use App\Models\Product;
use App\Support\Format;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/** Keranjang disimpan di session; checkout membuat pesanan (FR-05). */
class KeranjangController extends Controller
{
    /** @return array<string, array{product_id:int, qty:int, varian:?string}> */
    protected function isi(Request $request): array
    {
        return $request->session()->get('keranjang', []);
    }

    public function index(Request $request)
    {
        $isi = $this->isi($request);
        $produk = Product::with('photos')->whereIn('id', collect($isi)->pluck('product_id'))->get()->keyBy('id');
        $baris = collect($isi)
            ->filter(fn ($i) => $produk->has($i['product_id']))
            ->map(fn ($i, $kunci) => $i + ['kunci' => $kunci, 'produk' => $produk[$i['product_id']], 'subtotal' => $produk[$i['product_id']]->harga * $i['qty']]);

        return view('keranjang', [
            'baris' => $baris,
            'total' => $baris->sum('subtotal'),
            'tidakBisaKirim' => $baris->filter(fn ($b) => ! $b['produk']->is_dikirim)->pluck('produk.nama')->unique()->values(),
            'slot' => Event::slotAmbil(6),
            'pilihEvent' => $request->query('event'),
        ]);
    }

    public function tambah(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'qty' => ['required', 'integer', 'min:1', 'max:99'],
            'varian' => ['nullable', 'string', 'max:100'],
        ]);
        $p = Product::findOrFail($data['product_id']);
        abort_unless($p->is_active, 404);

        $varian = $data['varian'] ?? null;
        if ($p->daftarVarian() && ! in_array($varian, $p->daftarVarian(), true)) {
            return back()->withErrors(['varian' => 'Pilih rasa yang tersedia.']);
        }

        $isi = $this->isi($request);
        $kunci = md5($p->id.'|'.$varian);
        $isi[$kunci] = [
            'product_id' => $p->id,
            'qty' => min(99, ($isi[$kunci]['qty'] ?? 0) + (int) $data['qty']),
            'varian' => $varian,
        ];
        $request->session()->put('keranjang', $isi);

        return back()->with('ok', "{$p->nama} ×{$data['qty']} masuk keranjang.");
    }

    public function ubah(Request $request, string $kunci)
    {
        $isi = $this->isi($request);
        if (isset($isi[$kunci])) {
            $qty = $isi[$kunci]['qty'] + ($request->input('aksi') === 'tambah' ? 1 : -1);
            if ($qty < 1) {
                unset($isi[$kunci]);
            } else {
                $isi[$kunci]['qty'] = min(99, $qty);
            }
            $request->session()->put('keranjang', $isi);
        }

        return back();
    }

    public function hapus(Request $request, string $kunci)
    {
        $isi = $this->isi($request);
        unset($isi[$kunci]);
        $request->session()->put('keranjang', $isi);

        return back();
    }

    public function checkout(Request $request)
    {
        $isi = $this->isi($request);
        if (! $isi) {
            return redirect()->route('menu.index')->withErrors(['keranjang' => 'Keranjang masih kosong.']);
        }

        $data = $request->validate([
            'metode_serah' => ['required', 'in:ambil,kirim'],
            'slot' => ['required_if:metode_serah,ambil', 'nullable', 'string'],
            'alamat_pengiriman' => ['required_if:metode_serah,kirim', 'nullable', 'string', 'min:10', 'max:500'],
            'tanggal_kirim' => ['required_if:metode_serah,kirim', 'nullable', 'date', 'after:today'],
            'catatan_pengiriman' => ['nullable', 'string', 'max:255'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ], [
            'slot.required_if' => 'Pilih event dan tanggal ambil.',
            'alamat_pengiriman.required_if' => 'Isi alamat lengkap untuk pengiriman.',
            'alamat_pengiriman.min' => 'Alamat terlalu singkat, tulis lebih lengkap.',
            'tanggal_kirim.required_if' => 'Isi tanggal kirim.',
            'tanggal_kirim.after' => 'Tanggal kirim paling cepat besok.',
        ]);

        $produk = Product::whereIn('id', collect($isi)->pluck('product_id'))->get()->keyBy('id');

        $order = new Order([
            'user_id' => $request->user()->id,
            'metode_serah' => $data['metode_serah'],
            'status' => 'menunggu',
            'catatan' => $data['catatan'] ?? null,
        ]);

        if ($data['metode_serah'] === 'ambil') {
            [$eventId, $tanggal] = array_pad(explode('|', $data['slot']), 2, null);
            $valid = Event::slotAmbil(6)->first(fn ($s) => (string) $s['event']->id === (string) $eventId && $s['tanggal']->toDateString() === $tanggal);
            if (! $valid) {
                return back()->withErrors(['slot' => 'Jadwal ambil tidak tersedia. Pilih jadwal lain.'])->withInput();
            }
            $order->event_id = (int) $eventId;
            $order->tanggal_serah = $tanggal;
        } else {
            $tidakBisa = collect($isi)->filter(fn ($i) => ! ($produk[$i['product_id']]->is_dikirim ?? false));
            if ($tidakBisa->isNotEmpty()) {
                return back()->withErrors(['metode_serah' => 'Ada menu yang hanya bisa diambil di stand. Hapus dulu atau pilih ambil di stand.'])->withInput();
            }
            $order->alamat_pengiriman = $data['alamat_pengiriman'];
            $order->tanggal_serah = Carbon::parse($data['tanggal_kirim'])->toDateString();
            $order->catatan_pengiriman = $data['catatan_pengiriman'] ?? null;
        }

        DB::transaction(function () use ($order, $isi, $produk) {
            $order->save();
            foreach ($isi as $i) {
                $order->items()->create([
                    'product_id' => $i['product_id'],
                    'qty' => $i['qty'],
                    'harga_satuan' => $produk[$i['product_id']]->harga,
                    'varian' => $i['varian'],
                ]);
            }
            $order->hitungTotal();
        });

        $request->session()->forget('keranjang');

        return redirect()->route('riwayat.show', $order)->with('ok', "Pesanan {$order->nomor()} tersimpan. Total produk ".Format::rupiah($order->total_produk).'.');
    }
}

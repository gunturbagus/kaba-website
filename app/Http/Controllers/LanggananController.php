<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Product;
use App\Models\Subscription;
use App\Support\Format;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/** FR-10: pelanggan membuat, menjeda, dan membatalkan langganan. */
class LanggananController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return view('langganan', [
            'user' => $user,
            'langganan' => $user && $user->role === 'pelanggan'
                ? $user->subscriptions()->with(['event', 'items.product'])->latest('id')->get()
                : collect(),
            'produk' => Product::aktif()->orderBy('id')->get(),
            'event' => Event::all()->filter(fn ($e) => $e->is_rutin || $e->tanggal?->gte(today()))->values(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'qty' => ['required', 'array'],
            'qty.*' => ['nullable', 'integer', 'min:0', 'max:50'],
            'hari' => ['required', 'array', 'min:1'],
            'hari.*' => [Rule::in(array_keys(Format::HARI_LABEL))],
            'metode_serah' => ['required', 'in:ambil,kirim'],
            'event_id' => ['required_if:metode_serah,ambil', 'nullable', 'exists:events,id'],
            'alamat_pengiriman' => ['required_if:metode_serah,kirim', 'nullable', 'string', 'min:10', 'max:500'],
            'tanggal_mulai' => ['required', 'date', 'after_or_equal:today'],
            'tanggal_akhir' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
        ], [
            'hari.required' => 'Pilih minimal satu hari.',
            'tanggal_akhir.after_or_equal' => 'Tanggal berakhir harus sama atau setelah tanggal mulai.',
            'alamat_pengiriman.required_if' => 'Isi alamat pengiriman.',
        ]);

        $produk = Product::aktif()->get()->keyBy('id');
        $items = collect($data['qty'])
            ->filter(fn ($q, $id) => (int) $q > 0 && $produk->has($id))
            ->map(fn ($q, $id) => ['product_id' => (int) $id, 'qty' => (int) $q])
            ->values();

        if ($items->isEmpty()) {
            return back()->withErrors(['qty' => 'Isi jumlah minimal satu menu.'])->withInput();
        }

        if ($data['metode_serah'] === 'ambil') {
            $event = Event::findOrFail($data['event_id']);
            $hariEvent = $event->is_rutin ? $event->hari_rutin : Format::hariDari($event->tanggal);
            if (collect($data['hari'])->contains(fn ($h) => $h !== $hariEvent)) {
                return back()->withErrors(['hari' => "{$event->nama} hanya ada hari ".Format::HARI_LABEL[$hariEvent].'. Sesuaikan pilihan hari.'])->withInput();
            }
        } else {
            $tidakBisa = $items->filter(fn ($i) => ! $produk[$i['product_id']]->is_dikirim);
            if ($tidakBisa->isNotEmpty()) {
                return back()->withErrors(['metode_serah' => $tidakBisa->map(fn ($i) => $produk[$i['product_id']]->nama)->implode(', ').' hanya bisa diambil di stand.'])->withInput();
            }
        }

        // Satu baris langganan per hari (sesuai ERD: kolom "hari" bertipe enum tunggal)
        DB::transaction(function () use ($data, $items, $request) {
            foreach ($data['hari'] as $hari) {
                $s = Subscription::create([
                    'user_id' => $request->user()->id,
                    'event_id' => $data['metode_serah'] === 'ambil' ? $data['event_id'] : null,
                    'metode_serah' => $data['metode_serah'],
                    'alamat_pengiriman' => $data['metode_serah'] === 'kirim' ? $data['alamat_pengiriman'] : null,
                    'hari' => $hari,
                    'tanggal_mulai' => $data['tanggal_mulai'],
                    'tanggal_akhir' => $data['tanggal_akhir'],
                    'status' => 'aktif',
                ]);
                $s->items()->createMany($items->all());
            }
        });

        // Jika hari pertama jatuh besok, pesanannya langsung dibuat
        Subscription::buatPesananUntuk(today()->addDay());

        $n = count($data['hari']);

        return redirect()->route('langganan.index')->with('ok', $n > 1 ? "{$n} langganan dibuat (satu per hari)." : 'Langganan dibuat.');
    }

    public function status(Request $request, Subscription $subscription)
    {
        abort_unless((int) $subscription->user_id === (int) $request->user()->id, 404);
        $data = $request->validate(['status' => ['required', 'in:aktif,dijeda,dibatalkan']]);

        if (! in_array($subscription->status, ['aktif', 'dijeda'], true)) {
            return back()->withErrors(['status' => 'Langganan ini sudah tidak bisa diubah.']);
        }

        $subscription->update(['status' => $data['status']]);

        return back()->with('ok', match ($data['status']) {
            'dijeda' => 'Langganan dijeda.',
            'aktif' => 'Langganan dilanjutkan.',
            default => 'Langganan dibatalkan.',
        });
    }
}

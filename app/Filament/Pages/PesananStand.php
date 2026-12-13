<?php

namespace App\Filament\Pages;

use App\Models\Event;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Support\Format;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Halaman kerja admin saat hari stand (tampilan opsi D).
 * FR-06: lihat & ubah status pesanan per event / pesanan kirim.
 * FR-04/11: menu aktif + jumlah dipesan (termasuk pesanan otomatis dari langganan).
 * Tidak ada stok (tidak termasuk PRD).
 */
class PesananStand extends Page
{
    protected string $view = 'filament.pages.pesanan-stand';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-building-storefront';

    protected static ?string $navigationLabel = 'Pesanan Stand';

    protected static ?string $title = 'Pesanan Stand';

    protected static ?int $navigationSort = 1;

    /** "ambil" atau "kirim" */
    public string $mode = 'ambil';

    /** Jadwal ambil terpilih: "eventId|Y-m-d" */
    public string $slot = '';

    public string $kategori = '';

    public string $cari = '';

    /** Pesanan manual (dari WhatsApp): [product_id => qty] */
    public array $draft = [];

    public ?string $pelangganId = null;

    public string $namaBaru = '';

    public string $waBaru = '';

    public string $alamat = '';

    public function mount(): void
    {
        $pertama = $this->daftarSlot()->first();
        $this->slot = $pertama ? $pertama['kunci'] : '';
    }

    public function getSubheading(): ?string
    {
        return Format::tanggal(today(), 'l, j F Y');
    }

    public static function getNavigationBadge(): ?string
    {
        $n = Order::where('status', 'menunggu')->count();

        return $n > 0 ? (string) $n : null;
    }

    // ---------- data untuk view ----------

    /** Pilihan jadwal ambil: 2 tanggal terdekat tiap event rutin + event sekali yang akan datang. */
    public function daftarSlot(): Collection
    {
        return Event::slotAmbil(2)->map(fn ($s) => [
            'kunci' => $s['event']->id.'|'.$s['tanggal']->toDateString(),
            'label' => Format::tanggal($s['tanggal'], 'D, j M').' · '.$s['event']->nama,
            'event' => $s['event'],
            'tanggal' => $s['tanggal'],
        ])->values();
    }

    public function slotAktif(): ?array
    {
        return $this->daftarSlot()->firstWhere('kunci', $this->slot);
    }

    protected function queryAmbil()
    {
        [$eventId, $tanggal] = array_pad(explode('|', $this->slot), 2, null);

        return Order::where('metode_serah', 'ambil')->where('event_id', $eventId)->whereDate('tanggal_serah', $tanggal);
    }

    protected function queryKirim()
    {
        return Order::where('metode_serah', 'kirim')->whereDate('tanggal_serah', '>=', today());
    }

    /** Pesanan pada mode aktif (tanpa yang dibatalkan), menunggu → dikonfirmasi → selesai. */
    public function pesanan(): Collection
    {
        $urut = ['menunggu' => 0, 'dikonfirmasi' => 1, 'selesai' => 2];

        return ($this->mode === 'kirim' ? $this->queryKirim() : $this->queryAmbil())
            ->with(['user', 'items.product'])
            ->where('status', '!=', 'dibatalkan')
            ->when($this->cari !== '', fn ($q) => $q->whereHas('user', fn ($u) => $u->whereLike('name', "%{$this->cari}%")))
            ->orderBy('tanggal_serah')
            ->get()
            ->sortBy(fn (Order $o) => [$urut[$o->status] ?? 9, $o->id])
            ->values();
    }

    public function jumlahMode(): array
    {
        return [
            'ambil' => $this->slot ? $this->queryAmbil()->where('status', '!=', 'dibatalkan')->count() : 0,
            'kirim' => $this->queryKirim()->where('status', '!=', 'dibatalkan')->count(),
        ];
    }

    /** [product_id => qty] yang dipesan pada mode aktif. */
    public function dipesan(): array
    {
        $hasil = [];
        foreach ($this->pesanan() as $o) {
            foreach ($o->items as $i) {
                $hasil[$i->product_id] = ($hasil[$i->product_id] ?? 0) + $i->qty;
            }
        }

        return $hasil;
    }

    public function kategoriKartu(): Collection
    {
        $dipesan = $this->dipesan();

        return Product::aktif()->get()->groupBy('kategori')->map(function (Collection $produk, string $nama) use ($dipesan) {
            $kirim = $produk->where('is_dikirim', true)->count();

            return [
                'nama' => $nama,
                'menu' => $produk->count(),
                'dipesan' => $produk->sum(fn ($p) => $dipesan[$p->id] ?? 0),
                'label' => $kirim === $produk->count() ? 'Bisa dikirim' : ($kirim === 0 ? 'Ambil di stand saja' : 'Sebagian bisa dikirim'),
                'peringatan' => $kirim === 0,
            ];
        })->values();
    }

    public function produk(): Collection
    {
        return Product::aktif()->with('photos')
            ->when($this->kategori !== '', fn ($q) => $q->where('kategori', $this->kategori))
            ->when($this->cari !== '', fn ($q) => $q->whereLike('nama', "%{$this->cari}%"))
            ->orderBy('id')
            ->get();
    }

    public function totalProduk(): int
    {
        return (int) $this->pesanan()->sum('total_produk');
    }

    public function daftarPelanggan(): Collection
    {
        return User::where('role', 'pelanggan')->orderBy('name')->pluck('name', 'id');
    }

    public function draftBaris(): Collection
    {
        $produk = Product::whereIn('id', array_keys($this->draft))->get()->keyBy('id');

        return collect($this->draft)
            ->filter(fn ($q, $id) => $produk->has($id))
            ->map(fn ($q, $id) => ['id' => $id, 'produk' => $produk[$id], 'qty' => $q]);
    }

    // ---------- aksi ----------

    public function pilihMode(string $mode): void
    {
        $this->mode = $mode === 'kirim' ? 'kirim' : 'ambil';
    }

    public function pilihSlot(string $kunci): void
    {
        $this->slot = $kunci;
        $this->mode = 'ambil';
    }

    public function pilihKategori(string $nama): void
    {
        $this->kategori = $this->kategori === $nama ? '' : $nama;
    }

    public function ubahStatus(int $id, string $status): void
    {
        if (! in_array($status, ['dikonfirmasi', 'selesai', 'dibatalkan'], true)) {
            return;
        }
        $o = Order::findOrFail($id);
        $o->update(['status' => $status]);
        Notification::make()->title("Pesanan {$o->nomor()}: ".Format::STATUS_PESANAN[$status])->success()->send();
    }

    public function tambah(int $productId): void
    {
        $this->draft[$productId] = min(99, ($this->draft[$productId] ?? 0) + 1);
    }

    public function kurangi(int $productId): void
    {
        if (! isset($this->draft[$productId])) {
            return;
        }
        $this->draft[$productId]--;
        if ($this->draft[$productId] < 1) {
            unset($this->draft[$productId]);
        }
    }

    public function batalDraft(): void
    {
        $this->reset(['draft', 'pelangganId', 'namaBaru', 'waBaru', 'alamat']);
    }

    public function simpanManual(): void
    {
        $this->validate([
            'pelangganId' => ['required_without:namaBaru', 'nullable', 'exists:users,id'],
            'namaBaru' => ['nullable', 'string', 'max:255'],
            'waBaru' => ['nullable', 'regex:/^[0-9+\-\s]{9,20}$/'],
            'draft' => ['required', 'array', 'min:1'],
            'alamat' => $this->mode === 'kirim' ? ['required', 'string', 'min:10'] : ['nullable'],
        ], [
            'pelangganId.required_without' => 'Pilih pelanggan atau ketik nama pembeli baru.',
            'waBaru.regex' => 'Nomor WhatsApp hanya boleh berisi angka, minimal 9 digit.',
            'draft.required' => 'Tambahkan minimal satu menu dengan tombol +.',
            'alamat.required' => 'Isi alamat pengiriman.',
            'alamat.min' => 'Alamat terlalu singkat.',
        ]);

        $produk = Product::whereIn('id', array_keys($this->draft))->get()->keyBy('id');

        if ($this->mode === 'kirim') {
            $tidakBisa = $produk->where('is_dikirim', false)->pluck('nama');
            if ($tidakBisa->isNotEmpty()) {
                Notification::make()->title($tidakBisa->implode(', ').' hanya bisa diambil di stand.')->danger()->send();

                return;
            }
        }

        [$eventId, $tanggal] = array_pad(explode('|', $this->slot), 2, null);
        if ($this->mode === 'ambil' && ! $tanggal) {
            Notification::make()->title('Pilih jadwal event dulu.')->danger()->send();

            return;
        }

        $order = DB::transaction(function () use ($produk, $eventId, $tanggal) {
            $o = Order::create([
                'user_id' => trim($this->namaBaru) !== ''
                    ? User::catatPelanggan($this->namaBaru, $this->waBaru)->id
                    : $this->pelangganId,
                'event_id' => $this->mode === 'ambil' ? $eventId : null,
                'metode_serah' => $this->mode,
                'tanggal_serah' => $this->mode === 'ambil' ? $tanggal : today()->addDay()->toDateString(),
                'alamat_pengiriman' => $this->mode === 'kirim' ? $this->alamat : null,
                'status' => 'dikonfirmasi',
                'catatan' => 'Dicatat admin',
            ]);
            foreach ($this->draft as $id => $qty) {
                $o->items()->create(['product_id' => $id, 'qty' => $qty, 'harga_satuan' => $produk[$id]->harga]);
            }
            $o->hitungTotal();

            return $o;
        });

        $this->batalDraft();
        Notification::make()->title("Pesanan {$order->nomor()} disimpan")->body('Total produk '.Format::rupiah($order->total_produk))->success()->send();
    }
}

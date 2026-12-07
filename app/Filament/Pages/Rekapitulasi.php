<?php

namespace App\Filament\Pages;

use App\Models\Event;
use App\Models\Order;
use App\Support\Format;
use BackedEnum;
use Filament\Pages\Page;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** FR-07: rekap penjualan per periode, event, produk, dan metode serah. */
class Rekapitulasi extends Page
{
    protected string $view = 'filament.pages.rekapitulasi';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $navigationLabel = 'Rekapitulasi';

    protected static ?string $title = 'Rekapitulasi Penjualan';

    protected static ?int $navigationSort = 2;

    public string $dari = '';

    public string $sampai = '';

    public string $eventId = '';

    public string $metode = '';

    public function mount(): void
    {
        $this->dari = now()->subDays(60)->toDateString();
        $this->sampai = now()->toDateString();
    }

    /** Hanya pesanan berstatus Selesai yang dihitung. */
    protected function pesanan(): Collection
    {
        return Order::query()
            ->with(['event', 'user', 'items.product'])
            ->where('status', 'selesai')
            ->when($this->dari, fn (Builder $q) => $q->whereDate('tanggal_serah', '>=', $this->dari))
            ->when($this->sampai, fn (Builder $q) => $q->whereDate('tanggal_serah', '<=', $this->sampai))
            ->when($this->metode, fn (Builder $q) => $q->where('metode_serah', $this->metode))
            ->when($this->eventId, fn (Builder $q) => $q->where('event_id', $this->eventId))
            ->orderBy('tanggal_serah')
            ->get();
    }

    public function daftarEvent(): Collection
    {
        return Event::orderBy('nama')->pluck('nama', 'id');
    }

    public function rekap(): array
    {
        $orders = $this->pesanan();
        $total = (int) $orders->sum('total_produk');

        $perTanggal = $orders->groupBy(fn (Order $o) => $o->tanggal_serah->toDateString())
            ->map(fn ($g) => (int) $g->sum('total_produk'));

        $perProduk = [];
        foreach ($orders as $o) {
            foreach ($o->items as $i) {
                $nama = $i->product?->nama ?? '?';
                $perProduk[$nama]['qty'] = ($perProduk[$nama]['qty'] ?? 0) + $i->qty;
                $perProduk[$nama]['nilai'] = ($perProduk[$nama]['nilai'] ?? 0) + $i->qty * $i->harga_satuan;
            }
        }
        uasort($perProduk, fn ($a, $b) => $b['nilai'] <=> $a['nilai']);

        $perEvent = $orders->groupBy(fn (Order $o) => $o->metode_serah === 'kirim' ? 'Dikirim (tanpa event)' : ($o->event?->nama ?? '-'))
            ->map(fn ($g) => ['jumlah' => $g->count(), 'nilai' => (int) $g->sum('total_produk')])
            ->sortByDesc('nilai');

        $perMetode = collect(Format::METODE)->map(fn ($label, $kode) => [
            'label' => $label,
            'jumlah' => $orders->where('metode_serah', $kode)->count(),
            'nilai' => (int) $orders->where('metode_serah', $kode)->sum('total_produk'),
        ]);

        $terlaris = collect($perProduk)->sortByDesc('qty')->keys()->first();

        return [
            'jumlah' => $orders->count(),
            'total' => $total,
            'rata' => $orders->count() ? intdiv($total, $orders->count()) : 0,
            'terlaris' => $terlaris,
            'terlarisQty' => $terlaris ? $perProduk[$terlaris]['qty'] : 0,
            'perTanggal' => $perTanggal,
            'maxTanggal' => max(1, (int) $perTanggal->max()),
            'perProduk' => $perProduk,
            'maxProduk' => max(1, (int) collect($perProduk)->max('nilai')),
            'perEvent' => $perEvent,
            'perMetode' => $perMetode,
        ];
    }

    public function exportCsv(): StreamedResponse
    {
        $orders = $this->pesanan();

        return response()->streamDownload(function () use ($orders) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['no_pesanan', 'tanggal_serah', 'pelanggan', 'metode_serah', 'event', 'menu', 'total_produk']);
            foreach ($orders as $o) {
                fputcsv($out, [$o->nomor(), $o->tanggal_serah->toDateString(), $o->user?->name, $o->metode_serah, $o->event?->nama, $o->ringkasanItem(), $o->total_produk]);
            }
            fclose($out);
        }, 'rekap-kaba-'.$this->dari.'-sd-'.$this->sampai.'.csv', ['Content-Type' => 'text/csv']);
    }
}

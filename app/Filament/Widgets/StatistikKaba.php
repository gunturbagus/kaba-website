<?php

namespace App\Filament\Widgets;

use App\Models\Feedback;
use App\Models\Order;
use App\Models\Subscription;
use App\Support\Format;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatistikKaba extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $menunggu = Order::where('status', 'menunggu')->count();
        $pendapatanBulanIni = Order::where('status', 'selesai')
            ->whereBetween('tanggal_serah', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])
            ->sum('total_produk');

        return [
            Stat::make('Pesanan menunggu', $menunggu)
                ->description($menunggu ? 'Perlu dikonfirmasi' : 'Semua sudah diproses')
                ->color($menunggu ? 'warning' : 'success'),
            Stat::make('Diserahkan hari ini', Order::whereDate('tanggal_serah', today())->where('status', '!=', 'dibatalkan')->count()),
            Stat::make('Pendapatan bulan ini', Format::rupiah($pendapatanBulanIni))->description('Dari pesanan berstatus Selesai'),
            Stat::make('Langganan aktif', Subscription::where('status', 'aktif')->count()),
            Stat::make('Rating rata-rata', number_format((float) Feedback::avg('rating'), 1, ',', '.').' / 5')
                ->description(Feedback::count().' feedback'),
        ];
    }
}

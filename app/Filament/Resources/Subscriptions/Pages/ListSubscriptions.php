<?php

namespace App\Filament\Resources\Subscriptions\Pages;

use App\Filament\Resources\Subscriptions\SubscriptionResource;
use App\Models\Subscription;
use App\Support\Format;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Carbon;

class ListSubscriptions extends ListRecords
{
    protected static string $resource = SubscriptionResource::class;

    /** Kebutuhan produksi dari langganan aktif selama 7 hari ke depan. */
    public function getSubheading(): ?string
    {
        $butuh = [];
        $aktif = Subscription::with('items.product')->where('status', 'aktif')->get();
        for ($i = 1; $i <= 7; $i++) {
            $tgl = today()->addDays($i);
            foreach ($aktif as $s) {
                if ($s->hari === Format::hariDari($tgl) && $s->tanggal_mulai->lte($tgl) && $s->tanggal_akhir->gte($tgl)) {
                    foreach ($s->items as $item) {
                        $nama = $item->product?->nama ?? '?';
                        $butuh[$nama] = ($butuh[$nama] ?? 0) + $item->qty;
                    }
                }
            }
        }
        if (! $butuh) {
            return 'Tidak ada langganan aktif yang jatuh tempo 7 hari ke depan.';
        }

        return 'Kebutuhan produksi 7 hari ke depan: '.collect($butuh)->map(fn ($q, $n) => "{$n} ×{$q}")->implode(', ');
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('penjadwal')
                ->label('Jalankan penjadwal')
                ->icon('heroicon-o-play')
                ->modalDescription('Membuat pesanan dari langganan aktif untuk tanggal yang dipilih. Penjadwal juga berjalan otomatis setiap hari untuk tanggal besok.')
                ->schema([
                    DatePicker::make('tanggal')->label('Tanggal serah')->default(today()->addDay())->required(),
                ])
                ->action(function (array $data) {
                    $tgl = Carbon::parse($data['tanggal']);
                    $n = Subscription::buatPesananUntuk($tgl);
                    Notification::make()
                        ->title($n > 0 ? "{$n} pesanan dibuat untuk ".Format::tanggal($tgl) : 'Tidak ada pesanan baru untuk '.Format::tanggal($tgl))
                        ->body($n > 0 ? 'Lihat di menu Pesanan.' : 'Pesanan sudah dibuat sebelumnya, atau tidak ada langganan aktif di hari itu.')
                        ->success()
                        ->send();
                }),
        ];
    }
}

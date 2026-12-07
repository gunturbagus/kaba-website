<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use App\Support\Format;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class PesananTerbaru extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Pesanan terbaru')
            ->query(fn (): Builder => Order::query()->with(['user', 'items.product'])->latest('id'))
            ->defaultKeySort(false)
            ->paginated([5])
            ->columns([
                TextColumn::make('id')->label('No.')->formatStateUsing(fn ($state) => '#'.str_pad((string) $state, 3, '0', STR_PAD_LEFT)),
                TextColumn::make('user.name')->label('Pelanggan'),
                TextColumn::make('menu')->state(fn (Order $record) => $record->ringkasanItem())->wrap(),
                TextColumn::make('tanggal_serah')->label('Tgl serah')->date('d M Y'),
                TextColumn::make('total_produk')->label('Total')->formatStateUsing(fn ($state) => Format::rupiah($state)),
                TextColumn::make('status')->badge()
                    ->formatStateUsing(fn (string $state) => Format::STATUS_PESANAN[$state] ?? $state)
                    ->color(fn (string $state) => match ($state) {
                        'menunggu' => 'warning',
                        'dikonfirmasi' => 'info',
                        'selesai' => 'success',
                        default => 'danger',
                    }),
            ])
            ->recordActions([
                Action::make('buka')->label('Buka')->url(fn (Order $record) => OrderResource::getUrl('edit', ['record' => $record])),
            ]);
    }
}

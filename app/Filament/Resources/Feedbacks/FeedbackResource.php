<?php

namespace App\Filament\Resources\Feedbacks;

use App\Filament\Resources\Feedbacks\Pages\ListFeedbacks;
use App\Models\Feedback;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class FeedbackResource extends Resource
{
    protected static ?string $model = Feedback::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-star';

    protected static ?int $navigationSort = 7;

    protected static ?string $navigationLabel = 'Feedback';

    protected static ?string $modelLabel = 'feedback';

    protected static ?string $pluralModelLabel = 'feedback';

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['user', 'product']))
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')->label('Tanggal')->date('d M Y')->sortable(),
                TextColumn::make('user.name')->label('Pelanggan')->searchable(),
                TextColumn::make('product.nama')->label('Tentang')->placeholder('Pelayanan umum'),
                TextColumn::make('rating')
                    ->formatStateUsing(fn (int $state) => str_repeat('★', $state).str_repeat('☆', 5 - $state))
                    ->color(fn (int $state) => $state >= 4 ? 'success' : ($state === 3 ? 'warning' : 'danger'))
                    ->sortable(),
                TextColumn::make('komentar')->wrap()->searchable(),
                ToggleColumn::make('is_visible')->label('Tampil di website'),
            ])
            ->filters([
                SelectFilter::make('rating')->options([5 => '5 bintang', 4 => '4 bintang', 3 => '3 bintang', 2 => '2 bintang', 1 => '1 bintang']),
                SelectFilter::make('product_id')->label('Produk')->relationship('product', 'nama'),
                TernaryFilter::make('is_visible')->label('Tampil di website'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFeedbacks::route('/'),
        ];
    }
}

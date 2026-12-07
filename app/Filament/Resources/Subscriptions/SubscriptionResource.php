<?php

namespace App\Filament\Resources\Subscriptions;

use App\Filament\Resources\Subscriptions\Pages\EditSubscription;
use App\Filament\Resources\Subscriptions\Pages\ListSubscriptions;
use App\Models\Product;
use App\Models\Subscription;
use App\Support\Format;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SubscriptionResource extends Resource
{
    protected static ?string $model = Subscription::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-arrow-path';

    protected static ?string $navigationLabel = 'Langganan';

    protected static ?string $modelLabel = 'langganan';

    protected static ?string $pluralModelLabel = 'langganan';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Langganan')
                ->columns(2)
                ->columnSpanFull()
                ->schema([
                    Select::make('user_id')->label('Pelanggan')->relationship('user', 'name')->disabled(),
                    Select::make('status')->options(Format::STATUS_LANGGANAN)->required(),
                    Select::make('hari')->options(Format::HARI_LABEL)->required(),
                    Select::make('metode_serah')->label('Metode serah')->options(Format::METODE)->live()->required(),
                    Select::make('event_id')->label('Lokasi ambil')->relationship('event', 'nama')
                        ->visible(fn (Get $get) => $get('metode_serah') === 'ambil'),
                    Textarea::make('alamat_pengiriman')->rows(2)
                        ->visible(fn (Get $get) => $get('metode_serah') === 'kirim')->columnSpanFull(),
                    DatePicker::make('tanggal_mulai')->required(),
                    DatePicker::make('tanggal_akhir')->required()->afterOrEqual('tanggal_mulai'),
                ]),
            Section::make('Menu per kali pesan')
                ->columnSpanFull()
                ->schema([
                    Repeater::make('items')
                        ->relationship()
                        ->hiddenLabel()
                        ->columns(3)
                        ->schema([
                            Select::make('product_id')->label('Menu')->options(fn () => Product::orderBy('nama')->pluck('nama', 'id'))->required()->columnSpan(2),
                            TextInput::make('qty')->label('Jumlah')->numeric()->minValue(1)->required(),
                        ])
                        ->minItems(1),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['user', 'event', 'items.product']))
            ->defaultSort('status')
            ->columns([
                TextColumn::make('user.name')->label('Pelanggan')->searchable(),
                TextColumn::make('menu')->state(fn (Subscription $record) => $record->ringkasanItem())->wrap(),
                TextColumn::make('hari')->formatStateUsing(fn (string $state) => Format::HARI_LABEL[$state] ?? $state),
                TextColumn::make('metode_serah')->label('Metode')->badge()
                    ->formatStateUsing(fn (string $state) => $state === 'kirim' ? 'Kirim' : 'Ambil')
                    ->color(fn (string $state) => $state === 'kirim' ? 'warning' : 'gray'),
                TextColumn::make('lokasi')->label('Lokasi / alamat')
                    ->state(fn (Subscription $record) => $record->metode_serah === 'ambil' ? $record->event?->lokasi : $record->alamat_pengiriman)
                    ->wrap(),
                TextColumn::make('periode')->state(fn (Subscription $record) => Format::tanggal($record->tanggal_mulai, 'j M').' – '.Format::tanggal($record->tanggal_akhir, 'j M Y')),
                TextColumn::make('status')->badge()
                    ->formatStateUsing(fn (string $state) => Format::STATUS_LANGGANAN[$state] ?? $state)
                    ->color(fn (string $state) => match ($state) {
                        'aktif' => 'success',
                        'dijeda' => 'warning',
                        default => 'gray',
                    }),
            ])
            ->filters([
                SelectFilter::make('status')->options(Format::STATUS_LANGGANAN),
                SelectFilter::make('hari')->options(Format::HARI_LABEL),
            ])
            ->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSubscriptions::route('/'),
            'edit' => EditSubscription::route('/{record}/edit'),
        ];
    }
}

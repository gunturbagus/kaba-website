<?php

namespace App\Filament\Resources\Orders;

use App\Filament\Resources\Orders\Pages\CreateOrder;
use App\Filament\Resources\Orders\Pages\EditOrder;
use App\Filament\Resources\Orders\Pages\ListOrders;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Support\Format;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-shopping-bag';

    protected static ?string $navigationLabel = 'Semua Pesanan';

    protected static ?string $modelLabel = 'pesanan';

    protected static ?string $pluralModelLabel = 'pesanan';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        $kirim = fn (Get $get) => $get('metode_serah') === 'kirim';
        $ambil = fn (Get $get) => $get('metode_serah') === 'ambil';

        return $schema->components([
            Section::make('Pesanan')
                ->columns(2)
                ->columnSpanFull()
                ->schema([
                    Select::make('user_id')->label('Pelanggan')->relationship('user', 'name')->searchable()->preload()->required()
                        ->helperText('Pembeli belum terdaftar? Tekan tombol + untuk mengetik namanya.')
                        ->createOptionForm([
                            TextInput::make('name')->label('Nama pembeli')->required()->maxLength(255),
                            TextInput::make('no_wa')->label('Nomor WhatsApp (opsional)')->tel()->maxLength(20)->regex('/^[0-9+\-\s]{9,20}$/'),
                        ])
                        ->createOptionUsing(fn (array $data): int => User::catatPelanggan($data['name'], $data['no_wa'] ?? null)->getKey())
                        ->createOptionAction(fn (Action $action) => $action->modalHeading('Pembeli baru')),
                    Select::make('status')->options(Format::STATUS_PESANAN)->default('menunggu')->required(),
                    Select::make('metode_serah')->label('Metode serah')->options(Format::METODE)->default('ambil')->live()->required(),
                    DatePicker::make('tanggal_serah')->label('Tanggal ambil / kirim')->required(),
                    Select::make('event_id')->label('Event / lokasi ambil')->relationship('event', 'nama')->visible($ambil)->required($ambil),
                    TextInput::make('catatan_pengiriman')->label('Catatan kurir')->visible($kirim),
                    Textarea::make('alamat_pengiriman')->label('Alamat pengiriman')->rows(2)->visible($kirim)->required($kirim)->columnSpanFull(),
                    Textarea::make('catatan')->label('Catatan pesanan')->rows(2)->columnSpanFull(),
                ]),
            Section::make('Menu yang dipesan')
                ->description('Total produk dihitung otomatis dari item di bawah. Ongkir tidak dihitung sistem (dikoordinasikan via WhatsApp).')
                ->columnSpanFull()
                ->schema([
                    Repeater::make('items')
                        ->relationship()
                        ->hiddenLabel()
                        ->columns(4)
                        ->schema([
                            Select::make('product_id')
                                ->label('Menu')
                                ->options(fn () => Product::orderBy('nama')->pluck('nama', 'id'))
                                ->required()
                                ->live()
                                ->afterStateUpdated(fn ($state, Set $set) => $set('harga_satuan', Product::find($state)?->harga))
                                ->columnSpan(2),
                            TextInput::make('qty')->label('Jumlah')->numeric()->minValue(1)->default(1)->required(),
                            TextInput::make('harga_satuan')->label('Harga satuan')->prefix('Rp')->numeric()->required(),
                            TextInput::make('varian')->label('Rasa / varian')->columnSpan(2),
                        ])
                        ->minItems(1)
                        ->defaultItems(1)
                        ->addActionLabel('Tambah menu'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['user', 'event', 'items.product']))
            ->defaultSort('tanggal_serah', 'desc')
            ->columns([
                TextColumn::make('id')->label('No.')->formatStateUsing(fn ($state) => '#'.str_pad((string) $state, 3, '0', STR_PAD_LEFT))->sortable(),
                TextColumn::make('user.name')->label('Pelanggan')->searchable(),
                TextColumn::make('menu')->label('Menu')->state(fn (Order $record) => $record->ringkasanItem())->wrap(),
                TextColumn::make('metode_serah')
                    ->label('Metode')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => $state === 'kirim' ? 'Kirim' : 'Ambil')
                    ->color(fn (string $state) => $state === 'kirim' ? 'warning' : 'gray'),
                TextColumn::make('lokasi')->label('Lokasi / alamat')->state(fn (Order $record) => $record->lokasiLabel())->wrap()->toggleable(),
                TextColumn::make('tanggal_serah')->label('Tgl serah')->date('d M Y')->sortable(),
                TextColumn::make('total_produk')->label('Total produk')->formatStateUsing(fn ($state) => Format::rupiah($state))->alignEnd()->sortable(),
                TextColumn::make('sumber')->state(fn (Order $record) => $record->subscription_id ? 'Langganan' : 'Manual')->toggleable(),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => Format::STATUS_PESANAN[$state] ?? $state)
                    ->color(fn (string $state) => match ($state) {
                        'menunggu' => 'warning',
                        'dikonfirmasi' => 'info',
                        'selesai' => 'success',
                        default => 'danger',
                    }),
            ])
            ->filters([
                SelectFilter::make('status')->options(Format::STATUS_PESANAN),
                SelectFilter::make('metode_serah')->label('Metode serah')->options(Format::METODE),
                SelectFilter::make('event_id')->label('Event')->relationship('event', 'nama'),
            ])
            ->recordActions([
                Action::make('konfirmasi')
                    ->label('Konfirmasi')
                    ->icon('heroicon-o-check')
                    ->color('info')
                    ->visible(fn (Order $record) => $record->status === 'menunggu')
                    ->action(fn (Order $record) => $record->update(['status' => 'dikonfirmasi'])),
                Action::make('selesai')
                    ->label('Selesai')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->visible(fn (Order $record) => $record->status === 'dikonfirmasi')
                    ->action(fn (Order $record) => $record->update(['status' => 'selesai'])),
                ActionGroup::make([
                    Action::make('whatsapp')
                        ->label('Chat WhatsApp pelanggan')
                        ->visible(fn (Order $record) => filled($record->user?->no_wa))
                        ->icon('heroicon-o-chat-bubble-left-right')
                        ->url(fn (Order $record) => Format::waLink(
                            $record->user?->no_wa,
                            "Halo {$record->user?->name}, terkait pesanan KABA {$record->nomor()} untuk ".Format::tanggal($record->tanggal_serah, 'l, j F Y').'.'
                        ), shouldOpenInNewTab: true),
                    EditAction::make()->label('Detail / ubah'),
                    Action::make('batal')
                        ->label('Batalkan')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->visible(fn (Order $record) => in_array($record->status, ['menunggu', 'dikonfirmasi']))
                        ->action(fn (Order $record) => $record->update(['status' => 'dibatalkan'])),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOrders::route('/'),
            'create' => CreateOrder::route('/create'),
            'edit' => EditOrder::route('/{record}/edit'),
        ];
    }
}

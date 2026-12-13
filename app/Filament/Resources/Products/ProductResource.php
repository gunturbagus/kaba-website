<?php

namespace App\Filament\Resources\Products;

use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Filament\Resources\Products\Pages\ListProducts;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\SubscriptionItem;
use App\Support\Format;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cake';

    protected static ?string $navigationLabel = 'Produk';

    protected static ?string $modelLabel = 'produk';

    protected static ?string $pluralModelLabel = 'produk';

    protected static ?int $navigationSort = 5;

    protected static ?string $recordTitleAttribute = 'nama';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data produk')
                ->columns(2)
                ->columnSpanFull()
                ->schema([
                    TextInput::make('nama')->required()->maxLength(255),
                    TextInput::make('harga')->label('Harga')->prefix('Rp')->numeric()->minValue(0)->required(),
                    Select::make('kategori')
                        ->options(['Puding' => 'Puding', 'Minuman' => 'Minuman', 'Es Krim' => 'Es Krim', 'Lainnya' => 'Lainnya'])
                        ->required(),
                    Select::make('jenis')
                        ->options(['rumahan' => 'Produk rumahan', 'kerjasama' => 'Produk kerjasama'])
                        ->default('rumahan')
                        ->required(),
                    Textarea::make('deskripsi')->rows(3)->columnSpanFull(),
                    TextInput::make('varian')
                        ->label('Varian rasa / ukuran')
                        ->helperText('Pisahkan dengan koma, mis. Cokelat, Stroberi, Vanila. Kosongkan jika tidak ada.')
                        ->columnSpanFull(),
                    Toggle::make('is_active')->label('Aktif dijual')->default(true),
                    Toggle::make('is_dikirim')->label('Bisa dikirim')->helperText('Matikan untuk menu yang mudah mencair.'),
                ]),
            Section::make('Foto produk')
                ->description('Bisa lebih dari satu foto. Tandai satu sebagai foto utama.')
                ->columnSpanFull()
                ->schema([
                    Repeater::make('photos')
                        ->relationship()
                        ->hiddenLabel()
                        ->schema([
                            FileUpload::make('foto_url')->fetchFileInformation(false)->label('Foto')->image()->disk('public')->directory('produk')->required(),
                            Toggle::make('is_utama')->label('Foto utama'),
                        ])
                        ->orderColumn('urutan')
                        ->grid(3)
                        ->defaultItems(1)
                        ->addActionLabel('Tambah foto'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('photos'))
            ->columns([
                ImageColumn::make('foto')->checkFileExistence(false)
                    ->label('Foto')
                    ->state(fn (Product $record) => $record->fotoUtamaPath())
                    ->disk('public')
                    ->square(),
                TextColumn::make('nama')->searchable()->sortable()->description(fn (Product $record) => $record->varian),
                TextColumn::make('kategori')->badge(),
                TextColumn::make('jenis')->formatStateUsing(fn (string $state) => $state === 'kerjasama' ? 'Kerjasama' : 'Rumahan'),
                TextColumn::make('harga')->formatStateUsing(fn ($state) => Format::rupiah($state))->alignEnd()->sortable(),
                ToggleColumn::make('is_active')->label('Aktif'),
                ToggleColumn::make('is_dikirim')->label('Bisa dikirim'),
            ])
            ->filters([
                SelectFilter::make('jenis')->options(['rumahan' => 'Rumahan', 'kerjasama' => 'Kerjasama']),
                SelectFilter::make('kategori')->options(['Puding' => 'Puding', 'Minuman' => 'Minuman', 'Es Krim' => 'Es Krim', 'Lainnya' => 'Lainnya']),
            ])
            ->recordActions([
                EditAction::make(),
                // Produk yang sudah pernah dipesan tidak dihapus (agar rekap tetap utuh); nonaktifkan saja.
                DeleteAction::make()->visible(fn (Product $record) => ! OrderItem::where('product_id', $record->id)->exists()
                    && ! SubscriptionItem::where('product_id', $record->id)->exists()),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProducts::route('/'),
            'create' => CreateProduct::route('/create'),
            'edit' => EditProduct::route('/{record}/edit'),
        ];
    }
}

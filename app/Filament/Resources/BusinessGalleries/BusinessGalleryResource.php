<?php

namespace App\Filament\Resources\BusinessGalleries;

use App\Filament\Resources\BusinessGalleries\Pages\CreateBusinessGallery;
use App\Filament\Resources\BusinessGalleries\Pages\EditBusinessGallery;
use App\Filament\Resources\BusinessGalleries\Pages\ListBusinessGalleries;
use App\Models\BusinessGallery;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class BusinessGalleryResource extends Resource
{
    protected static ?string $model = BusinessGallery::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-photo';

    protected static string|UnitEnum|null $navigationGroup = 'Informasi Usaha';

    protected static ?string $navigationLabel = 'Galeri Foto';

    protected static ?string $modelLabel = 'foto';

    protected static ?string $pluralModelLabel = 'galeri foto';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()
                ->columnSpanFull()
                ->schema([
                    FileUpload::make('foto_url')->fetchFileInformation(false)->label('Foto')->image()->disk('public')->directory('galeri')->required(),
                    TextInput::make('caption')->label('Keterangan'),
                    TextInput::make('urutan')->numeric()->minValue(1)->default(fn () => BusinessGallery::max('urutan') + 1)->required(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('urutan')
            ->reorderable('urutan')
            ->columns([
                ImageColumn::make('foto_url')->checkFileExistence(false)->label('Foto')->disk('public')->square(),
                TextColumn::make('caption')->label('Keterangan'),
                TextColumn::make('urutan')->label('#'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBusinessGalleries::route('/'),
            'create' => CreateBusinessGallery::route('/create'),
            'edit' => EditBusinessGallery::route('/{record}/edit'),
        ];
    }
}

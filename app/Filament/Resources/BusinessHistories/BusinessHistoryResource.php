<?php

namespace App\Filament\Resources\BusinessHistories;

use App\Filament\Resources\BusinessHistories\Pages\CreateBusinessHistory;
use App\Filament\Resources\BusinessHistories\Pages\EditBusinessHistory;
use App\Filament\Resources\BusinessHistories\Pages\ListBusinessHistories;
use App\Models\BusinessHistory;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class BusinessHistoryResource extends Resource
{
    protected static ?string $model = BusinessHistory::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clock';

    protected static string|UnitEnum|null $navigationGroup = 'Informasi Usaha';

    protected static ?string $navigationLabel = 'Timeline Sejarah';

    protected static ?string $modelLabel = 'peristiwa';

    protected static ?string $pluralModelLabel = 'timeline sejarah';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()
                ->columns(2)
                ->columnSpanFull()
                ->schema([
                    TextInput::make('tahun')->required()->maxLength(20)->helperText('Contoh: 2022, 2022–2024, atau Kini'),
                    TextInput::make('urutan')->numeric()->minValue(1)->default(fn () => BusinessHistory::max('urutan') + 1)->required(),
                    TextInput::make('judul')->required()->columnSpanFull(),
                    Textarea::make('deskripsi')->label('Cerita singkat')->rows(3)->columnSpanFull(),
                    FileUpload::make('foto_url')->fetchFileInformation(false)->label('Foto (opsional)')->image()->disk('public')->directory('sejarah')->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('urutan')
            ->reorderable('urutan')
            ->columns([
                TextColumn::make('urutan')->label('#'),
                TextColumn::make('tahun'),
                TextColumn::make('judul'),
                TextColumn::make('deskripsi')->wrap()->limit(100),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBusinessHistories::route('/'),
            'create' => CreateBusinessHistory::route('/create'),
            'edit' => EditBusinessHistory::route('/{record}/edit'),
        ];
    }
}

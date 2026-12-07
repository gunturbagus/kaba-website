<?php

namespace App\Filament\Resources\BusinessProfiles;

use App\Filament\Resources\BusinessProfiles\Pages\EditBusinessProfile;
use App\Filament\Resources\BusinessProfiles\Pages\ListBusinessProfiles;
use App\Models\BusinessProfile;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class BusinessProfileResource extends Resource
{
    protected static ?string $model = BusinessProfile::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-building-storefront';

    protected static string|UnitEnum|null $navigationGroup = 'Informasi Usaha';

    protected static ?string $navigationLabel = 'Profil Usaha';

    protected static ?string $modelLabel = 'profil usaha';

    protected static ?string $pluralModelLabel = 'profil usaha';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()
                ->columns(2)
                ->columnSpanFull()
                ->schema([
                    TextInput::make('nama_usaha')->required(),
                    TextInput::make('pemilik'),
                    TextInput::make('tagline')->columnSpanFull(),
                    Textarea::make('deskripsi')->rows(5)->columnSpanFull(),
                    Textarea::make('keunggulan')->helperText('Satu keunggulan per baris.')->rows(4)->columnSpanFull(),
                    TextInput::make('alamat')->label('Alamat / lokasi')->columnSpanFull(),
                    TextInput::make('kontak_wa')->label('Kontak WhatsApp'),
                    TextInput::make('nib')->label('NIB'),
                    TextInput::make('skala')->label('Skala usaha'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_usaha'),
                TextColumn::make('kontak_wa')->label('WhatsApp'),
                TextColumn::make('nib')->label('NIB'),
                TextColumn::make('updated_at')->label('Terakhir diubah')->since(),
            ])
            ->paginated(false)
            ->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBusinessProfiles::route('/'),
            'edit' => EditBusinessProfile::route('/{record}/edit'),
        ];
    }
}

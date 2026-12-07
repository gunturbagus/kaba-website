<?php

namespace App\Filament\Resources\Events;

use App\Filament\Resources\Events\Pages\CreateEvent;
use App\Filament\Resources\Events\Pages\EditEvent;
use App\Filament\Resources\Events\Pages\ListEvents;
use App\Models\Event;
use App\Support\Format;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class EventResource extends Resource
{
    protected static ?string $model = Event::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-map-pin';

    protected static ?string $navigationLabel = 'Event & Lokasi';

    protected static ?string $modelLabel = 'event';

    protected static ?string $pluralModelLabel = 'event';

    protected static ?int $navigationSort = 6;

    protected static ?string $recordTitleAttribute = 'nama';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()
                ->columns(2)
                ->columnSpanFull()
                ->schema([
                    TextInput::make('nama')->label('Nama event')->required()->columnSpanFull(),
                    TextInput::make('lokasi')->required()->columnSpanFull(),
                    Toggle::make('is_rutin')->label('Event rutin mingguan')->live()->columnSpanFull(),
                    DatePicker::make('tanggal')
                        ->visible(fn (Get $get) => ! $get('is_rutin'))
                        ->required(fn (Get $get) => ! $get('is_rutin')),
                    Select::make('hari_rutin')
                        ->label('Hari')
                        ->options(Format::HARI_LABEL)
                        ->visible(fn (Get $get) => (bool) $get('is_rutin'))
                        ->required(fn (Get $get) => (bool) $get('is_rutin')),
                    TimePicker::make('jam_mulai')->seconds(false)->required(),
                    TimePicker::make('jam_selesai')->seconds(false)->required()->after('jam_mulai'),
                    Textarea::make('keterangan')->rows(2)->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('tanggal', 'desc')
            ->columns([
                TextColumn::make('nama')->searchable()->description(fn (Event $record) => $record->keterangan)->wrap(),
                TextColumn::make('lokasi')->wrap(),
                IconColumn::make('is_rutin')->label('Rutin')->boolean(),
                TextColumn::make('jadwal')
                    ->label('Tanggal / hari')
                    ->state(fn (Event $record) => $record->is_rutin
                        ? 'Setiap '.(Format::HARI_LABEL[$record->hari_rutin] ?? '-')
                        : Format::tanggal($record->tanggal)),
                TextColumn::make('jam')->state(fn (Event $record) => $record->jamLabel()),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()->visible(fn (Event $record) => ! $record->orders()->exists() && ! $record->subscriptions()->exists()),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListEvents::route('/'),
            'create' => CreateEvent::route('/create'),
            'edit' => EditEvent::route('/{record}/edit'),
        ];
    }
}

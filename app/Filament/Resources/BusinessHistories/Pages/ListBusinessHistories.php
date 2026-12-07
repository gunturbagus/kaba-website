<?php

namespace App\Filament\Resources\BusinessHistories\Pages;

use App\Filament\Resources\BusinessHistories\BusinessHistoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBusinessHistories extends ListRecords
{
    protected static string $resource = BusinessHistoryResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}

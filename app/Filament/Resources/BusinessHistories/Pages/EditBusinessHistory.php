<?php

namespace App\Filament\Resources\BusinessHistories\Pages;

use App\Filament\Resources\BusinessHistories\BusinessHistoryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBusinessHistory extends EditRecord
{
    protected static string $resource = BusinessHistoryResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

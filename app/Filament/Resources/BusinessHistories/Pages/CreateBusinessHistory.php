<?php

namespace App\Filament\Resources\BusinessHistories\Pages;

use App\Filament\Resources\BusinessHistories\BusinessHistoryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBusinessHistory extends CreateRecord
{
    protected static string $resource = BusinessHistoryResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

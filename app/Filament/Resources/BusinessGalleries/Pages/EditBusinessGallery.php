<?php

namespace App\Filament\Resources\BusinessGalleries\Pages;

use App\Filament\Resources\BusinessGalleries\BusinessGalleryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBusinessGallery extends EditRecord
{
    protected static string $resource = BusinessGalleryResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

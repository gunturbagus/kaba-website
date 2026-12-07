<?php

namespace App\Filament\Resources\BusinessGalleries\Pages;

use App\Filament\Resources\BusinessGalleries\BusinessGalleryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBusinessGallery extends CreateRecord
{
    protected static string $resource = BusinessGalleryResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

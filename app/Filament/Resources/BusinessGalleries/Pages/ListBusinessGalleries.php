<?php

namespace App\Filament\Resources\BusinessGalleries\Pages;

use App\Filament\Resources\BusinessGalleries\BusinessGalleryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBusinessGalleries extends ListRecords
{
    protected static string $resource = BusinessGalleryResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}

<?php

namespace App\Filament\Resources\ProviderGalleries\Pages;

use App\Filament\Resources\ProviderGalleries\ProviderGalleryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProviderGalleries extends ListRecords
{
    protected static string $resource = ProviderGalleryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

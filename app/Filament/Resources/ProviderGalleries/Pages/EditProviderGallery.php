<?php

namespace App\Filament\Resources\ProviderGalleries\Pages;

use App\Filament\Resources\ProviderGalleries\ProviderGalleryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditProviderGallery extends EditRecord
{
    protected static string $resource = ProviderGalleryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

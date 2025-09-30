<?php

namespace App\Filament\Resources\GovernmentEntities\Pages;

use App\Filament\Resources\GovernmentEntities\GovernmentEntityResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGovernmentEntities extends ListRecords
{
    protected static string $resource = GovernmentEntityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

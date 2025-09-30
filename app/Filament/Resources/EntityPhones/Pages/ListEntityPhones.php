<?php

namespace App\Filament\Resources\EntityPhones\Pages;

use App\Filament\Resources\EntityPhones\EntityPhoneResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListEntityPhones extends ListRecords
{
    protected static string $resource = EntityPhoneResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

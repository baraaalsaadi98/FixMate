<?php

namespace App\Filament\Resources\EntityPhones\Pages;

use App\Filament\Resources\EntityPhones\EntityPhoneResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditEntityPhone extends EditRecord
{
    protected static string $resource = EntityPhoneResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

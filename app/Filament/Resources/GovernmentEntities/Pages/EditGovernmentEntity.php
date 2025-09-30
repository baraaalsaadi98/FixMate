<?php

namespace App\Filament\Resources\GovernmentEntities\Pages;

use App\Filament\Resources\GovernmentEntities\GovernmentEntityResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditGovernmentEntity extends EditRecord
{
    protected static string $resource = GovernmentEntityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

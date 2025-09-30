<?php

namespace App\Filament\Resources\GovernmentEntities\Pages;

use App\Filament\Resources\GovernmentEntities\GovernmentEntityResource;
use Filament\Resources\Pages\CreateRecord;

class CreateGovernmentEntity extends CreateRecord
{
    protected static string $resource = GovernmentEntityResource::class;
}

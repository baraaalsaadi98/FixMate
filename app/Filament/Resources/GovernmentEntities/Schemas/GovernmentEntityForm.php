<?php

namespace App\Filament\Resources\GovernmentEntities\Schemas;

use Filament\Forms;
use Filament\Schemas\Schema;

class GovernmentEntityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\TextInput::make('name')->required(),
            Forms\Components\Textarea::make('description')->nullable(),
        ]);
    }
}

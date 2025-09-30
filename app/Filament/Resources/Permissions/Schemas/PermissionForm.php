<?php

namespace App\Filament\Resources\Permissions\Schemas;

use Filament\Forms;
use Filament\Schemas\Schema;

class PermissionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\TextInput::make('name')->required(),
        ]);
    }
}

<?php

namespace App\Filament\Resources\States\Schemas;

use Filament\Forms;
use Filament\Schemas\Schema;

class StateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\TextInput::make('name')->required(),
        ]);
    }
}

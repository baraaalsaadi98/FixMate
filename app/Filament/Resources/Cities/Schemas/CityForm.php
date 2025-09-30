<?php

namespace App\Filament\Resources\Cities\Schemas;

use Filament\Forms;
use Filament\Schemas\Schema;

class CityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\TextInput::make('name')->required(),
            Forms\Components\Select::make('state_id')
                ->relationship('state', 'name')
                ->required(),
        ]);
    }
}

<?php

namespace App\Filament\Resources\EntityPhones\Schemas;

use Filament\Forms;
use Filament\Schemas\Schema;

class EntityPhoneForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\TextInput::make('phone')->required(),
            Forms\Components\Select::make('entity_id')
                ->relationship('entity', 'name')
                ->required(),
        ]);
    }
}

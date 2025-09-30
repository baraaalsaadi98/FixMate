<?php

namespace App\Filament\Resources\Tags\Schemas;

use Filament\Forms;
use Filament\Schemas\Schema;

class TagForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\TextInput::make('name')->required(),
        ]);
    }
}

<?php

namespace App\Filament\Resources\Sliders\Schemas;

use Filament\Forms;
use Filament\Schemas\Schema;

class SliderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\FileUpload::make('image')->image()->required(),
            Forms\Components\TextInput::make('title')->nullable(),
            Forms\Components\Textarea::make('description')->nullable(),
        ]);
    }
}

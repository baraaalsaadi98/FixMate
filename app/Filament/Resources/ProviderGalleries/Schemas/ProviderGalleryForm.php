<?php

namespace App\Filament\Resources\ProviderGalleries\Schemas;

use Filament\Forms;
use Filament\Schemas\Schema;


class ProviderGalleryForm
{
    public static function configure(Schema $schema): Schema
    {
return $schema->schema([
            Forms\Components\FileUpload::make('image')->image()->required(),
            Forms\Components\Textarea::make('description')->nullable(),
            Forms\Components\Select::make('provider_id')
                ->relationship('provider', 'name')
                ->required(),
        ]);
    }
}

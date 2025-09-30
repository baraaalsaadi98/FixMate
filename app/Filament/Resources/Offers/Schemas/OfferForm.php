<?php

namespace App\Filament\Resources\Offers\Schemas;

use Filament\Forms;
use Filament\Schemas\Schema;


class OfferForm
{
    public static function configure(Schema $schema): Schema
    {
       return $schema->schema([
            Forms\Components\TextInput::make('title')->required(),
            Forms\Components\Textarea::make('description')->nullable(),
            Forms\Components\TextInput::make('price')->numeric()->required(),
            Forms\Components\Select::make('status')->options([
                'active' => 'Active',
                'inactive' => 'Inactive',
                'expired' => 'Expired',
            ])->required(),
        ]);
    }
}

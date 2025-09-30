<?php

namespace App\Filament\Resources\Subcategories\Schemas;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Schemas\Schema;

class SubcategoryForm
{
    public static function  configure(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\TextInput::make('name')->required(),
            Forms\Components\Select::make('category_id')
                ->relationship('category', 'name')
                ->required(),
            Forms\Components\Textarea::make('description')->nullable(),
        ]);
    }
}

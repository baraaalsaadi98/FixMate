<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms;
use Filament\Schemas\Schema;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\TextInput::make('name')
                ->required()
                ->maxLength(255)
                ->label('name'),

            Forms\Components\FileUpload::make('image')
                ->image()
                ->directory('categories')
                ->label('image'),

            Forms\Components\Textarea::make('description')
                ->rows(3)
                ->label('discription'),

            Forms\Components\Select::make('status')
                ->options([
                    'active' => 'active',
                    'inactive' => 'inactive',
                ])
                ->default('active')
                ->required()
                ->label('status'),
        ]);
    }
}

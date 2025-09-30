<?php

namespace App\Filament\Resources\ServiceProviders\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use App\Enums\Status\Status;

class ServiceProviderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            TextInput::make('name')
                ->label('Provider Name')
                ->required()
                ->maxLength(255),

            TextInput::make('email')
                ->label('Email')
                ->email()
                ->unique(ignoreRecord: true)
                ->required(),

            TextInput::make('phone')
                ->label('Phone')
                ->tel()
                ->unique(ignoreRecord: true)
                ->required()
                ->maxLength(15),

            TextInput::make('experience')
                ->label('experience')
                ->numeric()
                ->minValue(0),

            Select::make('category_id')
                ->label('Category')
                ->relationship('category', 'name')
                ->required(),

            Select::make('status')
                ->label('Status')
                ->options(
                    collect(Status::cases())
                        ->mapWithKeys(fn ($case) => [$case->value => $case->name])
                )
                ->default(Status::ACTIVE->value)
                ->required(),
        ]);
    }
}

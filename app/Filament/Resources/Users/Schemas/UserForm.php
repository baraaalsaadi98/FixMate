<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use App\Enums\Status\UserStatus;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            TextInput::make('name')
                ->label('Full Name')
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

            TextInput::make('password')
                ->label('Password ')
                ->password()
                ->required(fn (string $context): bool => $context === 'create')
                ->dehydrateStateUsing(fn ($state) => !empty($state) ? bcrypt($state) : null)
                ->dehydrated(fn ($state) => filled($state)),

            Select::make('status')
                ->label('Status')
                ->options(
                    collect(UserStatus::cases())
                        ->mapWithKeys(fn ($case) => [$case->value => $case->name])
                )
                ->default(UserStatus::ACTIVE->value)
                ->required(),
        ]);
    }
}

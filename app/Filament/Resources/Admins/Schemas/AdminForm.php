<?php

namespace App\Filament\Resources\Admins\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use App\Enums\Status\AdminStatus;
use App\Enums\Status\AdminType;
use Spatie\Permission\Models\Role;

class AdminForm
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
                ->maxLength(10),

            TextInput::make('password')
                ->label('Password')
                ->password()
                ->required(fn (string $context): bool => $context === 'create')
                ->dehydrateStateUsing(fn ($state) => !empty($state) ? bcrypt($state) : null)
                ->dehydrated(fn ($state) => filled($state)),

            Select::make('admin_type')
                ->label('Admin Type')
                ->options(
                    collect(AdminType::cases())
                        ->mapWithKeys(fn ($case) => [$case->value => $case->name])
                )
                ->required(),

            Select::make('status')
                ->label('Status')
                ->options(
                    collect(AdminStatus::cases())
                        ->mapWithKeys(fn ($case) => [$case->value => $case->name])
                )
                ->default(AdminStatus::Active->value)
                ->required(),

            Select::make('Roles')
                ->label('Roles')
                ->multiple()
                ->options(
                    Role::query()->pluck('name', 'name')
                )
                ->preload()
                ->searchable(),
        ]);
    }
}

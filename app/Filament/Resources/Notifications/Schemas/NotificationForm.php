<?php

namespace App\Filament\Resources\Notifications\Schemas;

use Filament\Forms;
use Filament\Schemas\Schema;

class NotificationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\Textarea::make('message')->required(),
            Forms\Components\Select::make('audience')->options([
                'all'  => 'All',
                'user' => 'User',
            ])->required(),
         
        ]);
    }
}

<?php

namespace App\Filament\Resources\Notifications\Tables;

use Filament\Actions\Action;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Actions\DeleteBulkAction;

class NotificationTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('id')->sortable(),
            TextColumn::make('message')->limit(50),
            BadgeColumn::make('audience')->colors([
                'info' => 'all',
                'success' => 'user',
            ]),
            TextColumn::make('created_at')->dateTime(),
             Action::make('markAsRead')
    ->label('Mark as Read')
    ->action(fn($record) => $record->markAsRead())

        ])
       ->recordActions([
            EditAction::make(),
            DeleteAction::make(),
            
        ])
       ->toolbarActions([
            DeleteBulkAction::make(),
        ]);
    }
}

<?php

namespace App\Filament\Resources\Offers\Tables;

use Filament\Tables;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Columns\BadgeColumn;
class OfferTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('id')->sortable(),
            TextColumn::make('title')->searchable(),
            TextColumn::make('price'),
            BadgeColumn::make('status')->colors([
                'success' => 'active',
                'warning' => 'inactive',
                'danger'  => 'expired',
            ]),
            Tables\Columns\TextColumn::make('created_at')->dateTime(),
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

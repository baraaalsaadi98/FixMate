<?php

namespace App\Filament\Resources\GovernmentEntities\Tables;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteBulkAction;

class GovernmentEntityTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('id')->sortable(),
            Tables\Columns\TextColumn::make('name')->searchable(),
            Tables\Columns\TextColumn::make('created_at')->dateTime(),
        ])
  ->recordActions(actions: [
            EditAction::make(),
            DeleteAction::make(),
        ])
        ->toolbarActions([
           DeleteBulkAction::make(),
        ]);
    }
}

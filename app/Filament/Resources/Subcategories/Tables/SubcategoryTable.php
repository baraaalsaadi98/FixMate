<?php

namespace App\Filament\Resources\Subcategories\Tables;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Actions\DeleteBulkAction;

class SubcategoryTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('name')->searchable(),
            Tables\Columns\TextColumn::make('category.name'),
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

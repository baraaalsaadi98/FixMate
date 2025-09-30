<?php

namespace App\Filament\Resources\ProviderGalleries\Tables;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;

class ProviderGalleryTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\ImageColumn::make('image'),
            Tables\Columns\TextColumn::make('description')->limit(30),
            Tables\Columns\TextColumn::make('provider.name'),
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

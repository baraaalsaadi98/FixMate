<?php

namespace App\Filament\Resources\ProviderGalleries;

use App\Filament\Resources\ProviderGalleries\Pages;
use App\Filament\Resources\ProviderGalleries\Schemas\ProviderGalleryForm;
use App\Filament\Resources\ProviderGalleries\Tables\ProviderGalleryTable;
use App\Models\ProviderGallery;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use BackedEnum;
use UnitEnum;

class ProviderGalleryResource extends Resource
{
    protected static ?string $model = ProviderGallery::class;
   protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-tag';
    protected static string|UnitEnum|null $navigationGroup = 'Providers';

    public static function form(Schema $schema): Schema
    {
        return ProviderGalleryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProviderGalleryTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListProviderGalleries::route('/'),
            'create' => Pages\CreateProviderGallery::route('/create'),
            'edit'   => Pages\EditProviderGallery::route('/{record}/edit'),
        ];
    }
}

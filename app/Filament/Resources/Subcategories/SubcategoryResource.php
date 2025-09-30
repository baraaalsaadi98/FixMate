<?php

namespace App\Filament\Resources\Subcategories;

use App\Filament\Resources\Subcategories\Pages;
use App\Filament\Resources\Subcategories\Schemas\SubcategoryForm;
use App\Filament\Resources\Subcategories\Tables\SubcategoryTable;
use App\Models\Subcategory;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use BackedEnum;
use UnitEnum;
use Filament\Schemas\Schema;

class SubcategoryResource extends Resource
{
    protected static ?string $model = Subcategory::class;
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-rectangle-group';
    protected static string|UnitEnum|null $navigationGroup = 'Categories';

    public static  function form(Schema $schema): Schema
    {
        return SubcategoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SubcategoryTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListSubcategories::route('/'),
            'create' => Pages\CreateSubcategory::route('/create'),
            'edit'   => Pages\EditSubcategory::route('/{record}/edit'),
        ];
    }
}

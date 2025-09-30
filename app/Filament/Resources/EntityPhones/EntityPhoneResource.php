<?php

namespace App\Filament\Resources\EntityPhones;

use App\Filament\Resources\EntityPhones\Pages;
use App\Filament\Resources\EntityPhones\Schemas\EntityPhoneForm;
use App\Filament\Resources\EntityPhones\Tables\EntityPhoneTable;
use App\Models\EntityPhone;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use BackedEnum;
use UnitEnum;

class EntityPhoneResource extends Resource
{
    protected static ?string $model = EntityPhone::class;
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-phone';
    protected static string|UnitEnum|null $navigationGroup = 'Entities';

    public static function form(Schema $schema): Schema
    {
        return EntityPhoneForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EntityPhoneTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListEntityPhones::route('/'),
            'create' => Pages\CreateEntityPhone::route('/create'),
            'edit'   => Pages\EditEntityPhone::route('/{record}/edit'),
        ];
    }
}

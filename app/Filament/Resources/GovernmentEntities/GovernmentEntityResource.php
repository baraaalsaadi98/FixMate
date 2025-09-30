<?php

namespace App\Filament\Resources\GovernmentEntities;

use App\Filament\Resources\GovernmentEntities\Pages;
use App\Filament\Resources\GovernmentEntities\Schemas\GovernmentEntityForm;
use App\Filament\Resources\GovernmentEntities\Tables\GovernmentEntityTable;
use App\Models\GovernmentEntity;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use BackedEnum;
use UnitEnum;

class GovernmentEntityResource extends Resource
{
    protected static ?string $model = GovernmentEntity::class;
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-building-library';
    protected static string|UnitEnum|null $navigationGroup = 'Entities';

    public static function form(Schema $schema): Schema
    {
        return GovernmentEntityForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GovernmentEntityTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListGovernmentEntities::route('/'),
            'create' => Pages\CreateGovernmentEntity::route('/create'),
            'edit'   => Pages\EditGovernmentEntity::route('/{record}/edit'),
        ];
    }
}

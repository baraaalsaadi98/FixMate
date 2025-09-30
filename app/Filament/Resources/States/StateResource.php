<?php

namespace App\Filament\Resources\States;

use App\Filament\Resources\States\Pages;
use App\Filament\Resources\States\Schemas\StateForm;
use App\Filament\Resources\States\Tables\StateTable;
use App\Models\State;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use BackedEnum;
use UnitEnum;

class StateResource extends Resource
{
    protected static ?string $model = State::class;
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-map';
    protected static string|UnitEnum|null $navigationGroup = 'Locations';

    public static function form(Schema $schema): Schema
    {
        return StateForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StateTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListStates::route('/'),
            'create' => Pages\CreateState::route('/create'),
            'edit'   => Pages\EditState::route('/{record}/edit'),
        ];
    }
}

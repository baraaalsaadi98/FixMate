<?php

namespace App\Filament\Resources\JoinRequests;

use App\Filament\Resources\JoinRequests\Pages;
use App\Filament\Resources\JoinRequests\Schemas\JoinRequestForm;
use App\Filament\Resources\JoinRequests\Tables\JoinRequestTable;
use App\Models\JoinRequest;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use BackedEnum;
use UnitEnum;
class JoinRequestResource extends Resource
{
    protected static ?string $model = JoinRequest::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-user-plus';
    protected static string|UnitEnum|null $navigationGroup = 'Requests Management';
    protected static ?string $navigationLabel = 'Join Requests';

    public static function form(Schema $schema): Schema
    {
        return JoinRequestForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return JoinRequestTable::configure($table);
    }
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListJoinRequests::route('/'),
            'edit'  => Pages\EditJoinRequest::route('/{record}/edit'),
        ];
    }
}

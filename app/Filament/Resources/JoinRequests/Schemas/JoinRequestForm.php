<?php

namespace App\Filament\Resources\JoinRequests\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms;

class JoinRequestForm
{
    public static function configure(Schema $schema): Schema
    {
    {
         return $schema
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->nullable()
                    ->searchable()
                    ->label('المستخدم'),

                Forms\Components\TextInput::make('provider_name')
                    ->label('اسم المزود'),

                Forms\Components\Select::make('category_id')
                    ->relationship('category', 'name')
                    ->required()
                    ->label('category'),

                Forms\Components\Select::make('subcategory_id')
                    ->relationship('subcategory', 'name')
                    ->required()
                    ->label('subcategory'),

                Forms\Components\TextInput::make('shop_name')
                    ->required()
                    ->label('shop_name'),

                Forms\Components\FileUpload::make('image')
                    ->directory('join_requests')
                    ->image()
                    ->label('image'),

                Forms\Components\Textarea::make('description')
                    ->required()
                    ->label('description'),

                Forms\Components\Select::make('state_id')
                    ->relationship('state', 'name')
                    ->required()
                    ->label('state'),

                Forms\Components\Select::make('city_id')
                    ->relationship('city', 'name')
                    ->required()
                    ->label('city'),

                Forms\Components\TextInput::make('phone')
                    ->tel()
                    ->label('phone'),

                Forms\Components\TextInput::make('whatsapp')
                    ->tel()
                    ->label('Whatsapp'),

                Forms\Components\TextInput::make('facebook')
                    ->url()
                    ->label('Fscebook'),

                Forms\Components\TextInput::make('instagram')
                    ->url()
                    ->label('Instagram'),

                Forms\Components\Select::make('status')
                    ->options([
                        'unread' => 'unread ',
                        'pending' => 'pending ',
                        'approved' => 'approved',
                        'rejected' => 'rejected',
                    ])
                    ->default('pending')
                    ->label('status'),
            ]);
        }}
}

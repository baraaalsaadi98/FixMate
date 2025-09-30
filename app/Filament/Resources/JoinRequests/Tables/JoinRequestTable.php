<?php

namespace App\Filament\Resources\JoinRequests\Tables;

use Filament\Actions\Action;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteBulkAction;

class JoinRequestTable
{
     public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->sortable(),

                Tables\Columns\TextColumn::make('provider_name')
                    ->label('provider_name')
                    ->searchable(),

                Tables\Columns\TextColumn::make('shop_name')
                    ->label('shop_name')
                    ->searchable(),

                Tables\Columns\TextColumn::make('category.id')
                    ->label('category'),

                Tables\Columns\TextColumn::make('subcategory.id')
                    ->label('subcategory'),

                Tables\Columns\TextColumn::make('state.id')
                    ->label('state'),

                Tables\Columns\TextColumn::make('city.id')
                    ->label('city'),

                Tables\Columns\TextColumn::make('phone')
                    ->label('phone'),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('status')
                    ->colors([
                        'secondary' => 'unread',
                        'warning'   => 'pending',
                        'success'   => 'approved',
                        'danger'    => 'rejected',
                    ]),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('created_at')
                    ->dateTime(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'unread' => 'unread',
                        'pending' => 'pending',
                        'approved' => 'approved',
                        'rejected' => 'rejected',
                    ]),
            ])
  ->recordActions(actions: [
                EditAction::make(),
                Action::make('Approve')
                ->color('success')
                    ->visible(fn ($record) => $record->status === 'pending')
                    ->action(fn ($record) => \App\Services\JoinRequestService::approve($record)),
                Action::make('Reject')
                    ->visible(fn ($record) => $record->status === 'pending')
                    ->color('danger')
                    ->action(fn ($record) => \App\Services\JoinRequestService::reject($record)),
            ]);
        
    }

    
}

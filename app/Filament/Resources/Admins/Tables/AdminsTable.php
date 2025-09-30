<?php

namespace App\Filament\Resources\Admins\Tables;

use Filament\Tables\Table;
use Filament\Tables;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Filters\SelectFilter;
use Filament\Forms\Components\TextInput;

class AdminsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                TextColumn::make('name')
                    ->label('Name')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('email')
                    ->label('Email')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('phone')
                    ->label('Phone')
                    ->sortable()
                    ->searchable(),

                BadgeColumn::make('admin_type')
                    ->label('Admin Type')
                    ->colors([
                        'success' => 'Super Admin',
                        'warning' => 'Manager',
                        'info'    => 'Support',
                    ]),

                BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'success' => 'Active',
                        'danger'  => 'Inactive',
                        'warning' => 'Suspended',
                    ]),

                TextColumn::make('created_at')
                    ->label('Created_at')
                    ->dateTime('Y-m-d H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'active'    => 'active',
                        'inactive'  => 'inactive',
                        'suspended' => 'suspended',
                    ]),

                SelectFilter::make('admin_type')
                    ->label('Admin Type')
                    ->options([
                        'super_admin' => 'super_admin',
                        'manager'      => 'manager',
                        'support'   => 'support',
                    ]),

                Tables\Filters\Filter::make('search_custom')
                    ->label('Search')
                    ->schema([
                       TextInput::make('q')
                            ->label('Search')
                            ->placeholder('Search by Name , Email , Phone'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['q'], function ($q) use ($data) {
                                $q->where('name', 'like', "%{$data['q']}%")
                                  ->orWhere('email', 'like', "%{$data['q']}%")
                                  ->orWhere('phone', 'like', "%{$data['q']}%");
                            });
                    }),
            ])
            ->recordActions([
               EditAction::make(),
               DeleteAction::make(),
            ])
             ->toolbarActions([
                BulkActionGroup::make([
                DeleteBulkAction::make(),
                ]),
            ]);
    }
}

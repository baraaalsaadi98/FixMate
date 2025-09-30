<?php

namespace App\Filament\Resources\JoinRequests\Pages;

use App\Filament\Resources\JoinRequests\JoinRequestResource;
use App\Models\ServiceProvider;
use App\Notifications\ProviderApprovedNotification;
use Filament\Actions\Action as Action;
use Filament\Resources\Pages\ListRecords;
use Filament\Tables;
use Illuminate\Support\Facades\DB;

class ListJoinRequests extends ListRecords
{
    protected static string $resource = JoinRequestResource::class;

    // protected function getTableActions(): array
    // {
    //     return [
    //         Action::make('approve')
    //             ->label('Approve')
    //             ->color('success')
    //             ->requiresConfirmation()
    //             ->action(function ($record) {
    //                 DB::transaction(function () use ($record) {
                    
    //                     $record->update(['status' => 'approved']);

                      
    //                     ServiceProvider::create([
    //                         'user_id'    => $record->user_id,
    //                         'provider_name'  => $record->provider_name,
    //                         'phone'      => $record->phone,
    //                         'email'      => $record->email,
    //                         'experience' => $record->experience,
    //                         'category_id'=> $record->category_id,
    //                         'status'     => 'active',
    //                     ]);

                      
    //                     $record->user->notify(new ProviderApprovedNotification($record->name));
    //                 });
    //             }),

    //         Action::make('reject')
    //             ->label('Reject')
    //             ->color('danger')
    //             ->requiresConfirmation()
    //             ->action(fn ($record) => $record->update(['status' => 'rejected'])),
    //     ];
    // }
}

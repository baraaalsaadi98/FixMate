<?php

namespace App\Services;

use App\Models\JoinRequest;
use App\Models\ServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class JoinRequestService
{
    public function store(array $data): JoinRequest
    {
        if (Auth::check()) $data['user_id'] = Auth::id();
        $data['status'] = 'unread';
        return JoinRequest::create($data);
    }
      public static function approve(JoinRequest $joinRequest): void
    {
        DB::transaction(function () use ($joinRequest) {
            $joinRequest->update(['status' => 'approved']);

            ServiceProvider::create([
                'user_id' => $joinRequest->user_id,
                'provider_name'    => $joinRequest->user->name,
                'shop_name' => $joinRequest->shop_name,
                'category_id'=>$joinRequest->category_id,
                'subcategory_id'=>$joinRequest->subcategory_id,
                'city_id'=>$joinRequest->city_id,
                'state_id'=>$joinRequest->state_id,
                'phone'=>$joinRequest->phone
            ]);
        });
    }

    public static function reject(JoinRequest $joinRequest): void
    {
        $joinRequest->update(['status' => 'rejected']);
    }
}

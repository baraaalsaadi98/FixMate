<?php

namespace App\Http\Controllers\Api\Provider;

use App\Http\Controllers\Controller;
use App\Http\Resources\NotificationResource;
use App\Models\Notification;
use Illuminate\Http\Request;

class ProviderNotificationController extends Controller
{
    public function index(Request $request)
    {
        $list = Notification::where('user_id',$request->user()->id)->latest()->paginate(20);
        return NotificationResource::collection($list);
    }

    public function markAsRead(Notification $notification)
    {
        abort_if($notification->user_id !== auth()->id(), 403);
        $notification->update(['is_read'=>true]);
        return response()->json(['message'=>'تم التعليم كمقروء']);
    }
}

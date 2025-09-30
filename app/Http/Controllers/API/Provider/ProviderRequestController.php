<?php

namespace App\Http\Controllers\Api\Provider;

use App\Http\Controllers\Controller;
use App\Http\Resources\JoinRequestResource;
use App\Http\Resources\ContactRequestResource;
use Illuminate\Http\Request;

class ProviderRequestController extends Controller
{
    public function joinRequests(Request $request)
    {
        $providerId = $request->user()->serviceProvider->id;
        $joinRequests = \App\Models\JoinRequest::where('service_provider_id',$providerId)->latest()->get();
        return JoinRequestResource::collection($joinRequests);
    }

    public function contactRequests(Request $request)
    {
        $providerId = $request->user()->serviceProvider->id;
        $contacts = \App\Models\ContactRequest::where('service_provider_id',$providerId)->latest()->get();
        return ContactRequestResource::collection($contacts);
    }
}

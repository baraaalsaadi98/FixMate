<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\OfferResource;
use App\Models\Offer;
use Illuminate\Http\Request;

class OfferController extends Controller
{
    public function index(Request $request)
    {
        $q = Offer::query()->with('serviceProvider')->where('status','active');

        $today = now()->toDateString();
        $q->whereDate('start_date','<=',$today)->whereDate('expire_date','>=',$today);

        if ($request->filled('provider_id')) $q->where('service_provider_id', $request->provider_id);

        return OfferResource::collection($q->latest()->paginate($request->get('per_page', 15)));
    }

    public function show(Offer $offer)
    {
        $offer->load('serviceProvider');
        return new OfferResource($offer);
    }
}

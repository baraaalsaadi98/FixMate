<?php

namespace App\Http\Controllers\Api\Provider;

use App\Http\Controllers\Controller;
use App\Http\Requests\Offer\StoreOfferRequest;
use App\Http\Requests\Offer\UpdateOfferRequest;
use App\Http\Resources\OfferResource;
use App\Models\Offer;
use App\Services\OfferService;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests; 

class ProviderOfferController extends Controller
{use AuthorizesRequests;
    public function __construct(private OfferService $service) {}

    public function index(Request $request)
    {
        $offers = Offer::where('service_provider_id', $request->user()->serviceProvider->id)
                       ->latest()->paginate(15);
        return OfferResource::collection($offers);
    }

    public function store(StoreOfferRequest $request)
    {
        $offer = $this->service->create($request->validated(), $request->user()->serviceProvider->id);
        return new OfferResource($offer);
    }

    public function show(Offer $offer)
    {
        $this->authorize('view', $offer);
        return new OfferResource($offer);
    }

    public function update(UpdateOfferRequest $request, Offer $offer)
    {
        $this->authorize('update', $offer);
        $offer = $this->service->update($offer, $request->validated());
        return new OfferResource($offer);
    }

    public function destroy(Offer $offer)
    {
        $this->authorize('delete', $offer);
        $this->service->delete($offer);
        return response()->json(['message'=>'تم الحذف']);
    }
}

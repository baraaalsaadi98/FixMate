<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Provider\ProviderIndexRequest;
use App\Http\Resources\ProviderGalleryResource;
use App\Http\Resources\ProviderResource;
use App\Models\ServiceProvider;
use App\Services\ProviderService;

class ProviderController extends Controller
{
    public function __construct(private ProviderService $service) {}

    public function index(ProviderIndexRequest $request)
    {
        $data = $this->service->search($request->validated());
        return ProviderResource::collection($data);
    }

    
    public function show(ServiceProvider $provider)
    {
        $this->service->incrementViews($provider);
        $provider->load(['category','subcategory','state','city','tags']);
        return new ProviderResource($provider);
    }

    public function galleries(ServiceProvider $provider)
    {
        return ProviderGalleryResource::collection($provider->galleries()->latest()->get());
    }
}

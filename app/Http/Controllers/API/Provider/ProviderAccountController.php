<?php

namespace App\Http\Controllers\Api\Provider;

use App\Http\Controllers\Controller;
use App\Http\Requests\Provider\ProviderUpdateRequest;
use App\Http\Resources\ProviderResource;
use App\Services\ProviderAccountService;
use Illuminate\Http\Request;

class ProviderAccountController extends Controller
{
    public function __construct(private ProviderAccountService $service) {}

    public function me(Request $request)
    {
        $provider = $request->user();
        return new ProviderResource($provider);
    }

    public function update(ProviderUpdateRequest $request)
    {
        $provider = $this->service->update($request->user()->serviceProvider, $request->validated());
        return new ProviderResource($provider);
    }
}

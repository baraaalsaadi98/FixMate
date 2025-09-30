<?php

namespace App\Http\Controllers\Api\Provider;

use App\Http\Controllers\Controller;
use App\Http\Requests\Gallery\StoreGalleryRequest;
use App\Http\Resources\ProviderGalleryResource;
use App\Models\ProviderGallery;
use App\Services\GalleryService;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests; 


class ProviderGalleryController extends Controller
{use AuthorizesRequests;
    public function __construct(private GalleryService $service) {}

    public function index(Request $request)
    {
        $galleries = $request->user()->serviceProvider->galleries()->latest()->get();
        return ProviderGalleryResource::collection($galleries);
    }

    public function store(StoreGalleryRequest $request)
    {
        $gallery = $this->service->create($request->validated(), $request->user()->serviceProvider->id);
        return new ProviderGalleryResource($gallery);
    }

    public function destroy(ProviderGallery $gallery)
    {
        $this->authorize('delete', $gallery);
        $this->service->delete($gallery);
        return response()->json(['message'=>'تم حذف الصورة']);
    }
}

<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactRequest\StoreContactRequest;
use App\Http\Resources\ContactRequestResource;
use App\Services\ContactRequestService;

class ContactRequestController extends Controller
{
    public function __construct(private ContactRequestService $service) {}

    public function store(StoreContactRequest $request)
    {
        $cr = $this->service->store($request->validated());
        return response()->json([
            'message' => 'تم استلام رسالتك.',
            'data'    => new ContactRequestResource($cr),
        ], 201);
    }
}

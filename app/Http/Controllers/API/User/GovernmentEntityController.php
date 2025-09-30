<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\EntityPhoneResource;
use App\Http\Resources\GovernmentEntityResource;
use App\Models\GovernmentEntity;

class GovernmentEntityController extends Controller
{
    public function index()
    {
        return GovernmentEntityResource::collection(
            GovernmentEntity::where('status','active')->orderBy('name')->get()
        );
    }

    public function phones(GovernmentEntity $entity)
    {
        return EntityPhoneResource::collection($entity->phones()->latest()->get());
    }
}

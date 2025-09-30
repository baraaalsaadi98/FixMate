<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\CityResource;
use App\Http\Resources\StateResource;
use App\Models\City;
use App\Models\State;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function states()
    {
        return StateResource::collection(State::where('status','active')->orderBy('name')->get());
    }

    public function cities(Request $request)
    {
        $q = City::query()->where('status','active');
        if ($request->filled('state_id')) $q->where('state_id', '=',$request->state_id);
        return CityResource::collection($q->orderBy('name')->get());
    }
}

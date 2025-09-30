<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\SliderResource;
use App\Models\Slider;

class SliderController extends Controller
{
    public function index()
    {
        return SliderResource::collection(
            Slider::where('status','active')->latest()->get()
        );
    }
}

<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\SettingResource;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index(Request $request)
    {
        if ($request->filled('keys')) {
            $settings = Setting::whereIn('key', (array) $request->keys)->get();
        } else {
            $settings = Setting::all();
        }
        return SettingResource::collection($settings);
    }
}

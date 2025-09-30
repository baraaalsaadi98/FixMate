<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Profile\ChangePasswordRequest;
use App\Http\Requests\Profile\ProfileUpdateRequest;
use App\Http\Resources\User\UserResource;
use App\Services\ProfileService;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function __construct(private ProfileService $service) {}

    public function me(Request $request)
    {
        return new UserResource($request->user()->load(['state','city']));
    }

    public function update(ProfileUpdateRequest $request)
    {
        $user = $this->service->update($request->user(), $request->validated());
        return response()->json([
            'message' => 'تم التحديث بنجاح',
            'user'    => new UserResource($user->load(['state','city'])),
        ]);
    }

    public function changePassword(ChangePasswordRequest $request)
    {
        $ok = $this->service->changePassword($request->user(), $request->current_password, $request->password);
        if (!$ok) return response()->json(['message'=>'كلمة المرور الحالية غير صحيحة'], 422);
        return response()->json(['message'=>'تم تغيير كلمة المرور بنجاح']);
    }
}

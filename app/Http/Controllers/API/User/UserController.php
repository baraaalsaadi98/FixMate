<?php

namespace App\Http\Controllers\API\User;

use App\Enums\Status\UserStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\Auth\RegisterRequest;
use App\Http\Requests\User\Auth\LoginRequest;
use App\Http\Requests\User\Auth\VerifyOtpRequest;
use App\Http\Requests\User\Auth\ForgotPasswordRequest;
use App\Http\Requests\User\Auth\ResetPasswordRequest;
use App\Http\Requests\User\Auth\SendOtpRequest;
use App\Http\Resources\User\UserResource;
use App\Models\VerificationCode;
use App\Services\UserService;
use App\Models\User; 
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(private UserService $userService) {}

    public function register(RegisterRequest $request)
    {
        $user = $this->userService->register($request->validated());
         $token = $user->createToken('user_token')->plainTextToken;
        return response()->json([
            'message' => 'User registered successfully, OTP sent.',
            'user' => [new UserResource($user),'Token='.$token]
        ], 201);
    }

    public function login(LoginRequest $request)
    {
        $token = $this->userService->login($request->phone, $request->password);

        if (!$token) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        return response()->json([
            'token' => $token,
            'user'  => new UserResource(auth()->user()),
        ]);
    }

    public function verifyOtp(VerifyOtpRequest $request)
       {  $user = User::where('phone', '=', $request->phone)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'المستخدم غير موجود.',
            ], 404);
        }

        $isValid = $this->userService->verifyOtp($user, $request->code);

        if (!$isValid) {
            return response()->json([
                'success' => false,
                'message' => 'رمز التحقق غير صحيح أو منتهي الصلاحية.',
            ], 400);
        }
 $user->update(['status' => UserStatus::ACTIVE->value,
                            'verified_at'=> now()]);
        return response()->json(['message' => 'Account verified']);
        
    
    }

    public function sendOtp(SendOtpRequest $request)
    {
        $user = User::where('phone', $request->phone)->first();

         $this->userService->generate($user,'reset_password',$user->phone);

        return response()->json([
            'message' => 'تم إرسال رمز التحقق', 
        ]);}
    public function forgotPassword(ForgotPasswordRequest $request)
    {
        $isReset = $this->userService->forgotpassword(
            $request->phone,
            $request->code,
            $request->password
        );

        if (!$isReset) {
            return response()->json([
                'message' => 'الكود غير صحيح أو منتهي'
            ], 422);
        }

        return response()->json([
            'message' => 'تم إعادة تعيين كلمة المرور بنجاح'
        ]);
        }

    
    public function logout(Request $request)
    {
        $this->userService->logoutCurrentToken($request->user());
        return response()->json(['message' => 'تم تسجيل الخروج']);
    }

    // جديد: تسجيل خروج من كل الأجهزة
    public function logoutAll(Request $request)
    {
        $this->userService->logoutAll($request->user());
        return response()->json(['message' => 'تم تسجيل الخروج من كل الأجهزة']);
    }
}

<?php

namespace App\Services;

use App\Enums\Status\UserStatus;
use App\Models\User;
use App\Models\VerificationCode;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class UserService
{
    public function register(array $data): User
    {
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'first_name' => $data['first_name'],
                'last_name'  => $data['last_name'],
                'name'=> $data['first_name'].' '.$data['last_name'],
                'phone'      => $data['phone'],
                'state_id'   => $data['state_id'],
                'city_id'    => $data['city_id'],
                'password'   => Hash::make($data['password']),
                'status'     => UserStatus::PENDING->value,
            ]);
            
                     $otp = rand(1111, 9999);

            VerificationCode::create([
                    'user_id'    => $user->id,
                    'phone'      => $user->phone,
                    'code'       => $otp,                  
                    'type'       => 'register',            
                    'resend_count' => 0,
                    'last_sent_at' => now(),
                    'expires_at' => now()->addMinutes(5),
]);

            return $user;
        });
    }

    public function login(string $phone, string $password): ?string
    {
        if (!Auth::attempt(['phone' => $phone, 'password' => $password])) {
            return null;
        }
        $user = Auth::user();
        return $user->createToken('api_token')->plainTextToken;
    }

    public function verifyOtp(User $user, string $code): bool
    {   $verification = VerificationCode::where('user_id', '=',$user->id)
            ->where('code','=',$code)
            ->first();

        if (!$verification) {
            return false;
        }
        if ($verification->expires_at < Carbon::now()) {
            return true;
        }
        return true;
    }

     public function generate(User $user, string $type = 'reset_password',$phone)
    {
        $code = rand(1000, 9999);

        return VerificationCode::create([
            'user_id'     => $user->id,
            'code'        => $code,
            'type'        => $type,
            'phone'       => $phone,
            'last_sent_at'=> now(),
            'expires_at'  => now()->addMinutes(5), 
        ]);
    }
      public function forgotpassword(string $phone, string $code, string $newPassword): bool
    {
        $user = User::where('phone', '=',$phone)->first();
        if (!$user) {
            return false;
        }

        $verification = VerificationCode::where('user_id', '=',$user->id)
            ->where('code','=', $code)
            ->where('expires_at', '>', now())
            ->first();

        if (!$verification) {
            return false; 
        }

        $user->update([
            'password' => Hash::make($newPassword),
        ]);


        return true;
    }
      public function logoutCurrentToken(User $user): void
    {
        $user->currentAccessToken()?->delete();
    }

    // جديد: تسجيل خروج من كل الأجهزة
    public function logoutAll(User $user): void
    {
        $user->tokens()->delete();
    }
}

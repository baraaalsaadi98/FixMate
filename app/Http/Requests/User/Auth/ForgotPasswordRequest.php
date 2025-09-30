<?php

namespace App\Http\Requests\User\Auth;

use Illuminate\Foundation\Http\FormRequest;

class ForgotPasswordRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'phone'    => ['required','string','exists:users,phone'],
            'code'     => ['required','digits:4'],
            'password' => [
                'required','string','min:8',
                'regex:/[a-z]/','regex:/[A-Z]/',
                'regex:/[0-9]/','regex:/[@$!%*#?&]/'
            ],];
    }
}

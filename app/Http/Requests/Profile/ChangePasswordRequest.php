<?php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;

class ChangePasswordRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'current_password' => ['required','string'],
            'password' => [
                'required','string','min:8',
                'regex:/[a-z]/','regex:/[A-Z]/',
                'regex:/[0-9]/','regex:/[@$!%*#?&]/'
            ],
        ];
    }
}

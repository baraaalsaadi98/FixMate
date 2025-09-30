<?php

namespace App\Http\Requests\User\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name' => ['required','string','max:100'],
            'last_name'  => ['required','string','max:100'],
            'phone'      => ['required','string','unique:users,phone','digits:10'],
            'password'   => [
                'required','string','min:8',
                'regex:/[a-z]/','regex:/[A-Z]/',
                'regex:/[0-9]/','regex:/[@$!%*#?&]/'
            ],
            'state_id'   => ['required','exists:states,id'],
            'city_id'    => ['required','exists:cities,id'],
        ];
    }
}

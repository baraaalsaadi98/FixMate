<?php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;

class ProfileUpdateRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'first_name' => ['nullable','string','max:100'],
            'last_name'  => ['nullable','string','max:100'],
            'state_id'   => ['nullable','exists:states,id'],
            'city_id'    => ['nullable','exists:cities,id'],
            'image'      => ['nullable','string','max:255'],
        ];
    }
}

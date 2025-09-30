<?php

namespace App\Http\Requests\Provider;

use Illuminate\Foundation\Http\FormRequest;

class ProviderUpdateRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'provider_name'  => ['required','string','max:150'],
            'shop_name'      => ['required','string','max:150'],
            'description'    => ['nullable','string','max:2000'],
            'state_id'       => ['required','exists:states,id'],
            'city_id'        => ['required','exists:cities,id'],
            'phone'          => ['required','string','digits:10'],
            'whatsapp'       => ['nullable','string','max:30'],
            'facebook'       => ['nullable','url'],
            'instagram'      => ['nullable','url'],
            'image'          => ['nullable','string','max:255'],
        ];
    }
}

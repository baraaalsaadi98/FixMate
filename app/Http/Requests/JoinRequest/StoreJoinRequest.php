<?php

namespace App\Http\Requests\JoinRequest;

use Illuminate\Foundation\Http\FormRequest;

class StoreJoinRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [ 
            // 'provider_name'  => ['required','string','max:150'],
            'shop_name'      => ['required','string','max:150'],
            'category_id'    => ['required','exists:categories,id'],
            'subcategory_id' => ['required','exists:subcategories,id'],
            'state_id'       => ['required','exists:states,id'],
            'city_id'        => ['required','exists:cities,id'],
            // 'phone'          => ['required','string','digits:10'],
            'whatsapp'       => ['nullable','string','max:30'],
            'facebook'       => ['nullable','url'],
            'instagram'      => ['nullable','url'],
            'description'    => ['required','string','max:2000'],
            'image'          => ['nullable','string','max:255'],
        ];
    }
}

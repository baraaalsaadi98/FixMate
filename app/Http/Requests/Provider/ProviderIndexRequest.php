<?php

namespace App\Http\Requests\Provider;

use Illuminate\Foundation\Http\FormRequest;

class ProviderIndexRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'q'              => ['nullable','string','max:100'],
            'category_id'    => ['nullable','exists:categories,id'],
            'subcategory_id' => ['nullable','exists:subcategories,id'],
            'state_id'       => ['nullable','exists:states,id'],
            'city_id'        => ['nullable','exists:cities,id'],
            'tag_id'         => ['nullable','exists:tags,id'],
            'sort'           => ['nullable','in:newest,views'],
            'per_page'       => ['nullable','integer','min:1','max:100'],
        ];
    }
}

<?php

namespace App\Http\Requests\Offer;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOfferRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'       => ['sometimes','string','max:150'],
            'image'       => ['nullable','string','max:255'],
            'start_date'  => ['sometimes','date'],
            'expire_date' => ['sometimes','date','after_or_equal:start_date'],
        ];
    }
}

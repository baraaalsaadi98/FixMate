<?php

namespace App\Http\Requests\Offer;

use Illuminate\Foundation\Http\FormRequest;

class StoreOfferRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'       => ['required','string','max:150'],
            'image'       => ['nullable','string','max:255'],
            'start_date'  => ['required','date'],
            'expire_date' => ['required','date','after_or_equal:start_date'],
        ];
    }
}

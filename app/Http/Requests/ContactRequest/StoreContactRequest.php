<?php

namespace App\Http\Requests\ContactRequest;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'    => ['required','string','max:150'],
            'phone'   => ['required','string','digits:10'],
            'message' => ['required','string','max:2000'],
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePropertyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'   => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'price'   => 'required|numeric|min:0',
            'area'    => 'required|numeric|min:0',
            'type'    => 'required|string|in:apartment,house,commercial',
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePropertyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'   => 'sometimes|string|max:255',
            'address' => 'sometimes|string|max:500',
            'price'   => 'sometimes|numeric|min:0',
            'area'    => 'sometimes|numeric|min:0',
            'type'    => 'sometimes|string|in:apartment,house,commercial',
        ];
    }
}

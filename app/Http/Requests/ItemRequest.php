<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'        => ['required', 'string', 'max:100'],
            'price'       => ['required', 'integer', 'min:1', 'max:10000000'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'image'       => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:4096'],
            'description' => ['nullable', 'string', 'max:255'], // ستون دیتابیس 255 کاراکتر است
            'is_active'   => ['boolean'],
        ];
    }
}

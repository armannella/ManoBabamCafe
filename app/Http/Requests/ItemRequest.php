<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required' , 'string'] ,
            'price' => ['required' , 'integer' , 'min:1' , 'max:10000000'] ,
            'category_id' => ['required' , 'integer' , 'exists:categories,id'] ,
            'image' => ['image' , 'mimes:png,jpg,jpeg' , 'max:10000'] ,
            'description' => ['string|nullable'],
            'is_active' => [ 'boolean']
        ];
    }
}

<?php

namespace App\Http\Requests;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // مقدارهای قدیمی مثل "bi bi-cup" به "bi-cup" تبدیل می‌شوند
        if (is_string($this->icon)) {
            $this->merge(['icon' => trim(last(explode(' ', trim($this->icon))))]);
        }
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:60'],
            'icon' => ['nullable', 'string', Rule::in(Category::ICONS)],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'نام دسته‌بندی را وارد کنید',
            'name.max'      => 'نام دسته‌بندی حداکثر ۶۰ کاراکتر باشد',
            'icon.in'       => 'آیکون انتخاب‌شده معتبر نیست',
        ];
    }
}

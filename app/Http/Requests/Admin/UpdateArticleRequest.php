<?php

namespace App\Http\Requests\Admin;

use App\Models\Category;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'category_id' => [
                'required',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if ($value === 'new') {
                        return;
                    }

                    if (! is_numeric($value) || ! Category::whereKey((int) $value)->exists()) {
                        $fail('Kategori yang dipilih tidak valid.');
                    }
                },
            ],
            'new_category' => ['nullable', 'required_if:category_id,new', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:2048'],
            'body' => ['required', 'string'],
        ];
    }
}

<?php

namespace App\Http\Requests;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $category = $this->route('category');
        $categoryId = $category?->id;
        $name = (string) $this->input('name');
        $slug = Str::slug($name);

        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['required', 'boolean'],
            'slug' => [
                Rule::unique(Category::class, 'slug')->ignore($categoryId)->where(fn ($query) => $query->where('slug', $slug)),
            ],
        ];
    }
}

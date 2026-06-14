<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $validated = $request->safe()->except('slug');

        Category::create([
            ...$validated,
            'slug' => Str::slug($validated['name']),
        ]);

        return to_route('products.index')->with('success', 'Category created successfully.');
    }

    public function update(StoreCategoryRequest $request, Category $category): RedirectResponse
    {
        $validated = $request->safe()->except('slug');

        $category->update([
            ...$validated,
            'slug' => Str::slug($validated['name']),
        ]);

        return to_route('products.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return to_route('products.index')->with('error', 'Cannot delete a category that still has products.');
        }

        $category->delete();

        return to_route('products.index')->with('success', 'Category deleted successfully.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::query()
            ->with('category')
            ->when($request->filled('category_id'), fn ($query) => $query->where('category_id', $request->integer('category_id')))
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('products.index', [
            'products' => $products,
            'categories' => Category::orderBy('name')->get(),
            'categoryToEdit' => $request->filled('category')
                ? Category::find($request->integer('category'))
                : null,
            'selectedCategory' => $request->input('category_id'),
        ]);
    }

    public function create(): View
    {
        return view('products.create', [
            'product' => new Product(),
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $validated = $request->safe()->except('image');

        $product = Product::create([
            ...$validated,
            'slug' => Str::slug($validated['name']),
            'image_path' => $request->hasFile('image')
                ? $request->file('image')->store('products', 'public')
                : 'images/logo/logo-icon.svg',
        ]);

        return to_route('products.edit', $product)->with('success', 'Product created successfully.');
    }

    public function edit(Product $product): View
    {
        return view('products.edit', [
            'product' => $product,
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function update(StoreProductRequest $request, Product $product): RedirectResponse
    {
        $validated = $request->safe()->except('image');

        $payload = [
            ...$validated,
            'slug' => Str::slug($validated['name']),
        ];

        if ($request->hasFile('image')) {
            $payload['image_path'] = $request->file('image')->store('products', 'public');
        }

        $product->update($payload);

        return to_route('products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return to_route('products.index')->with('success', 'Product deleted successfully.');
    }
}

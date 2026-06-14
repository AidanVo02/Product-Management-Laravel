<?php

use App\Models\Category;
use App\Models\Article;
use App\Models\Order;
use App\Models\Product;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('admin can access user management pages', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'is_active' => true,
    ]);

    $managedUser = User::factory()->create();

    $this->actingAs($admin)
        ->get(route('users.index'))
        ->assertOk();

    $this->actingAs($admin)
        ->get(route('users.show', $managedUser))
        ->assertOk();
});

test('editor cannot access admin user management pages', function () {
    $editor = User::factory()->create([
        'role' => 'editor',
        'is_active' => true,
    ]);

    $managedUser = User::factory()->create();

    $this->actingAs($editor)
        ->get(route('users.index'))
        ->assertForbidden();

    $this->actingAs($editor)
        ->get(route('users.show', $managedUser))
        ->assertForbidden();
});

test('editor can access product and order management pages', function () {
    $editor = User::factory()->create([
        'role' => 'editor',
        'is_active' => true,
    ]);

    $category = Category::factory()->create();
    $product = Product::factory()->create([
        'category_id' => $category->id,
    ]);
    $order = Order::factory()->create();

    $this->actingAs($editor)
        ->get(route('products.index'))
        ->assertOk();

    $this->actingAs($editor)
        ->get(route('products.edit', $product))
        ->assertOk();

    $this->actingAs($editor)
        ->get(route('orders.index'))
        ->assertOk();

    $this->actingAs($editor)
        ->get(route('orders.show', $order))
        ->assertOk();
});

test('admin inherits editor management pages', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'is_active' => true,
    ]);

    $category = Category::factory()->create();
    $product = Product::factory()->create([
        'category_id' => $category->id,
    ]);
    $order = Order::factory()->create();

    $this->actingAs($admin)
        ->get(route('products.index'))
        ->assertOk();

    $this->actingAs($admin)
        ->get(route('products.edit', $product))
        ->assertOk();

    $this->actingAs($admin)
        ->get(route('orders.index'))
        ->assertOk();

    $this->actingAs($admin)
        ->get(route('orders.show', $order))
        ->assertOk();
});

test('editor and admin can access the articles page and see related tags', function () {
    $editor = User::factory()->create([
        'role' => 'editor',
        'is_active' => true,
    ]);

    $admin = User::factory()->create([
        'role' => 'admin',
        'is_active' => true,
    ]);

    $author = User::factory()->create();
    $article = Article::factory()->create([
        'user_id' => $author->id,
        'title' => 'Laravel Eloquent article',
    ]);
    $tag = Tag::factory()->create([
        'tag' => 'eloquent',
    ]);
    $article->tags()->attach($tag);

    $this->actingAs($editor)
        ->get(route('articles.index'))
        ->assertOk()
        ->assertSee('Laravel Eloquent article')
        ->assertSee($author->name)
        ->assertSee('eloquent');

    $this->actingAs($admin)
        ->get(route('articles.index'))
        ->assertOk()
        ->assertSee('Laravel Eloquent article');
});

test('order list supports filtering by date range and status', function () {
    $editor = User::factory()->create([
        'role' => 'editor',
        'is_active' => true,
    ]);

    $nonMatchingOrder = Order::factory()->create([
        'status' => 'pending',
        'ordered_at' => now()->subDays(10),
    ]);

    $matchingOrder = Order::factory()->create([
        'status' => 'processing',
        'ordered_at' => now()->subDay(),
    ]);

    $response = $this->actingAs($editor)->get(route('orders.index', [
        'from_date' => now()->subDays(2)->toDateString(),
        'to_date' => now()->toDateString(),
        'status' => 'processing',
    ]));

    $response->assertOk();
    $response->assertSee($matchingOrder->order_number);
    $response->assertDontSee($nonMatchingOrder->order_number);
});

test('order list supports searching by customer phone', function () {
    $editor = User::factory()->create([
        'role' => 'editor',
        'is_active' => true,
    ]);

    $matchingOrder = Order::factory()->create([
        'customer_phone' => '+1 (555) 123-4567',
        'customer_name' => 'Phone Match Customer',
    ]);

    $nonMatchingOrder = Order::factory()->create([
        'customer_phone' => '+1 (555) 999-0000',
        'customer_name' => 'Different Phone Customer',
    ]);

    $response = $this->actingAs($editor)->get(route('orders.index', [
        'customer_phone' => '5551234567',
    ]));

    $response->assertOk();
    $response->assertSee($matchingOrder->order_number);
    $response->assertSee('Phone Match Customer');
    $response->assertDontSee($nonMatchingOrder->order_number);
});

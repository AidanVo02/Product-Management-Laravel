<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Tag;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory(4)->create([
            'role' => 'user',
        ]);

        $editor = User::factory()->create([
            'name' => 'Editor User',
            'email' => 'editor@example.com',
            'role' => 'editor',
            'is_active' => true,
        ]);

        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'role' => 'admin',
            'is_active' => true,
        ]);

        $categories = Category::factory(6)->create();

        $products = Product::factory(18)->make()->each(function (Product $product) use ($categories) {
            $product->category_id = $categories->random()->id;
            $product->slug = Str::slug($product->name.'-'.$product->sku);
            $product->save();
        });

        Order::factory(15)->create()->each(function (Order $order) use ($products) {
            $selectedProducts = $products->random(rand(1, 4));
            $total = 0;

            foreach ($selectedProducts as $product) {
                $quantity = rand(1, 3);
                $subtotal = $quantity * (float) $product->price;
                $total += $subtotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $quantity,
                    'unit_price' => $product->price,
                    'subtotal' => $subtotal,
                ]);
            }

            $order->update(['total_amount' => $total]);
        });

        Tag::factory(20)->create();

        Article::factory(50)->create()->each(function (Article $article) {
            $tagIds = Tag::query()
                ->inRandomOrder()
                ->limit(rand(1, 10))
                ->pluck('id');

            $article->tags()->attach($tagIds);
        });
    }
}

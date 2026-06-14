<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = Str::title(fake()->words(3, true));

        return [
            'category_id' => Category::factory(),
            'name' => $name,
            'slug' => Str::slug($name.'-'.fake()->unique()->numberBetween(100, 999)),
            'sku' => strtoupper(fake()->unique()->bothify('PRD-###??')),
            'description' => fake()->paragraph(),
            'price' => fake()->randomFloat(2, 10, 2000),
            'stock' => fake()->numberBetween(0, 150),
            'image_path' => 'images/logo/logo-icon.svg',
            'is_active' => fake()->boolean(85),
        ];
    }
}

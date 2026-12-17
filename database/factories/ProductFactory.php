<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => Category::inRandomOrder()->value('id'),
            'name' => fake()->words(3, true),
            'description' => fake()->sentence(),
            'price' => fake()->randomFloat(2, 0, 100),
            'stock' => fake()->numberBetween(0, 100),
            'sku' => fake()->unique()->bothify('SKU-###-???'),
        ];
    }

    public function outOfStock(): static
    {
        return $this->state(fn () => ['stock' => 10]);
    }

    public function withoutDescription(): static
    {
        return $this->state(fn () => ['description' => null]);
    }

    public function priced(float $price): static
    {
        return $this->state(fn () => ['price' => $price]);
    }

    public function discounted(float $percent = 20): static
    {
        return $this->state(fn (array $attrs) => [
            'price' => round($attrs['price'] * (1 - $percent / 100), 2),
        ]);
    }
}

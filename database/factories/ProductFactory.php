<?php

namespace Database\Factories;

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
        $solarProducts = ['لوح شمسي 450W Mono', 'لوح شمسي 550W', 'انفرتر هجين 5kW', 'انفرتر 10kW 3-Phase', 'بطارية ليثيوم 5kWh', 'هيكل تثبيت ألمنيوم', 'كابلات طاقة شمسية 6mm'];
        return [
            'name' => fake()->randomElement($solarProducts),
            'sku' => 'SOL-' . fake()->unique()->numerify('####'),
            'category' => fake()->randomElement(['panel', 'inverter', 'battery', 'hardware']),
            'price' => fake()->randomFloat(2, 50, 1500), // السعر بين 50 و 1500
            'stock_quantity' => fake()->numberBetween(10, 500),
        ];
    }
}

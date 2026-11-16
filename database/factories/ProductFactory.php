<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::WhereHas('roles', fn ($q) => $q->where('name', 'owner'))->first()->id,
            'name' => fake()->word(),
            'description' => fake()->sentence(),
            'price' => fake()->numberBetween(20, 50),
            'is_available' => fake()->boolean(),
        ];
    }
}

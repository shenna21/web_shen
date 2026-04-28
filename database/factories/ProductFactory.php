<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    
    public function definition(): array
    {
        return [
            'name'=>fake()->word(),
            'description'=>fake()->sentence(),
            'quantity'=>fake()->randomFloat(1,100),
            'price'=>fake()->randomFloat(2, 10, 5000),
        ];
    }
}

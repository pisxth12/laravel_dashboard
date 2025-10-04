<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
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
            'name'=>$this->faker->name,
            'image'=>$this->faker->imageUrl,
            'desc'=>$this->faker->text(8),
            'price'=>$this->faker->randomFloat(),
            'qty'=>$this->faker->numberBetween(3,7),
            'created_at'=>now(),
            'updated_at'=>now()
        ];
    }
}

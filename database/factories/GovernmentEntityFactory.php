<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\GovernmentEntity>
 */
class GovernmentEntityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->company(),
            'image' => $this->faker->imageUrl(),
            'facebook' => $this->faker->url(),
            'instagram' => $this->faker->url(),
            'status' => 'active',
        ];
    }
}

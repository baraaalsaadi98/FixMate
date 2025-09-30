<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\JoinRequest>
 */
class JoinRequestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => 1,
            'provider_name' => $this->faker->name(),
            'shop_name' => $this->faker->company(),
            'category_id' => 1,
            'subcategory_id' => 1,
            'state_id' => 1,
            'city_id' => 1,
            'description'=>$this->faker->sentence(6),
            'phone' => $this->faker->phoneNumber(),
            'status' => 'pending',
        ];
    }
}

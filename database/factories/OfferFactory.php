<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Offer>
 */
class OfferFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
         return [
            'service_provider_id' => 1,
            'title' => $this->faker->catchPhrase(),
            'image' => $this->faker->imageUrl(),
            'start_date' => now(),
            'expire_date' => now()->addDays(30),
            'status' => 'active',
        ];
    }
}

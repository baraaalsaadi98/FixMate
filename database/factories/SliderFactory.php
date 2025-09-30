<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Slider>
 */
class SliderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
          return [
            'title' => $this->faker->catchPhrase(),
            'image' => $this->faker->imageUrl(),
            'service_provider_id' => 1,
            'status' => 'active',
        ];
    }
}

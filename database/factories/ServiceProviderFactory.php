<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ServiceProvider>
 */
class ServiceProviderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'provider_name' => $this->faker->name(),
            'shop_name'     => $this->faker->company(),
            'category_id'   => 1,
            'subcategory_id'=> 1,
            'state_id'      => 1,
            'city_id'       => 1,
            'description'   => $this->faker->paragraph(),
            'image'         => $this->faker->imageUrl(),
            'phone'         => $this->faker->unique()->numerify(string: '##########'),
            'whatsapp'      => $this->faker->unique()->numerify(string: '##########'),
            'facebook'      => $this->faker->url(),
            'instagram'     => $this->faker->url(),
            'start_date'    => now(),
            'end_date'      => now()->addMonth(),
            'status'        => 'active',
            'views_count'   => $this->faker->randomNumber(2),
        ];
    }
}

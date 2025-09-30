<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\VerificationCode>
 */
class VerificationCodeFactory extends Factory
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
            'phone' => $this->faker->numerify('##########'),
            'code' => $this->faker->numerify('####'),
            'type' => 'register',
            'resend_count' => 0,
            'last_sent_at' => now(),
            'expires_at' => now()->addMinutes(5),
        ];
    }
}

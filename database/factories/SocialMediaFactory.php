<?php

namespace Database\Factories;

use App\Models\SocialMedia;
use Illuminate\Database\Eloquent\Factories\Factory;

class SocialMediaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'url' => fake()->url(),
            'aria-label' => fake()->randomElement(['Instagram', 'Facebook', 'LinkedIn']),
        ];
    }
}

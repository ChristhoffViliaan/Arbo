<?php

namespace Database\Factories;

use App\Models\OurGallery;
use Illuminate\Database\Eloquent\Factories\Factory;

class OurGalleryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'image' => 'ourgallery/1.png',
            'alt_text' => fake()->sentence(),
        ];
    }
}

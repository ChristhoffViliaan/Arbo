<?php

namespace Database\Factories;

use App\Models\Member;
use Illuminate\Database\Eloquent\Factories\Factory;

class MemberFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->name(),
            'title' => fake()->jobTitle(),
            'image' => 'members/Rio Marcellino.png',
        ];
    }
}

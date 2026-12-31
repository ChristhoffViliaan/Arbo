<?php

namespace Database\Factories;

use App\Models\EditingHistory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class EditingHistoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'actor_name' => fake()->name(),
            'action' => 'updated',
            'model_type' => 'App\\Models\\Product',
            'model_id' => null,
            'record_label' => fake()->words(2, true),
            'changes' => [],
        ];
    }
}

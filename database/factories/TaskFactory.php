<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id'     => User::factory(),
            'title'       => fake()->sentence(3),
            'description' => fake()->sentence(),
            'deadline_at' => now()->addDays(5),
            'est_minutes' => 60,
            'priority'    => 'sedang',
            'status'      => 'belum',
        ];
    }
}
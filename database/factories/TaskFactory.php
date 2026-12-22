<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        return [
            'id' => fake()->uuid,
            'exp_number' => Str::random(10),
            'title' => Str::random(10),
            'description' => Str::random(100),
            'status' => 1,
            'source' => Str::random(10),
            'user_id' => fake()->uuid,
            'updated_at' => now(),
            'created_at' => now(),
        ];
    }
}

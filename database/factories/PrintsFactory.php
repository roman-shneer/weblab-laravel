<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Prints>
 */
class PrintsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
  

    public function definition(): array
    {
        return [
            'id' => fake()->randomNumber(),
            'title' => fake()->sentence,
            'description' => fake()->paragraph,
            'date' => fake()->date,
            'photo' => fake()->imageUrl,
            'parents' => fake()->randomNumber(),
            'user_id' => fake()->randomNumber(),
            'task_id' => fake()->randomNumber(),
        ];
    }
    
}
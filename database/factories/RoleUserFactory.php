<?php

namespace Database\Factories;
use MongoDB\BSON\ObjectId;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\RoleUser>
 */
class RoleUserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            '_id' => new ObjectId(),
            'role_id' => new ObjectId(),
            'user_id' => (string) new ObjectId(),
        ];
    }
}

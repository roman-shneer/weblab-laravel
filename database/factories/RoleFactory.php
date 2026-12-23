<?php

namespace Database\Factories;
use MongoDB\BSON\ObjectId;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Role>
 */
class RoleFactory extends Factory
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
            'name' => "admin",
            'guard_name' => "web",
            'created_at'=>now(),
            'updated_at'=>now()
        ];
    }
}

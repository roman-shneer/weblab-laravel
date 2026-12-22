<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Setting>
 */
class SettingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    private $settingKey = 'dataencrypt_key';

    public function definition(): array
    {
        return [
            'user_id' => fake()->uuid,
            'setting_key' => $this->settingKey,
            'setting_value' => Str::random(100),
        ];
    }
}

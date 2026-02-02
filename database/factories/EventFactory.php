<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return void
     */
    public function definition(): array
    {
        return [
            // مثال:
            // 'name' => fake()->name(),
            // 'email' => fake()->unique()->safeEmail(),
        ];
    }

}

<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CourseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => strtoupper(fake()->unique()->bothify('??###')),
            'name' => ucwords(fake()->words(3, true)),
            'semester' => fake()->numberBetween(1, 8),
        ];
    }
}

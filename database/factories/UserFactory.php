<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake('id_ID')->name(),
            'email' => fake()->unique()->userName().'@'.config('tutorsebaya.email_domain'),
            'nim' => fake()->unique()->numerify('12022#####'),
            'study_program' => fake()->randomElement(['Sistem Informasi', 'Informatika', 'Teknik Industri']),
            'batch_year' => fake()->numberBetween(2023, 2026),
            'phone' => '08'.fake()->numerify('##########'),
            'email_verified_at' => now(),
            'password' => Hash::make('password123'),
            'role' => 'mahasiswa',
        ];
    }

    public function admin(): static
    {
        return $this->state(['role' => 'admin', 'nim' => null]);
    }

    public function unverified(): static
    {
        return $this->state(['email_verified_at' => null]);
    }
}

<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $domain = config('tutorsebaya.email_domain');

        // Kata sandi semua akun contoh: password123
        User::factory()->admin()->create(['name' => 'Admin Himpunan', 'email' => "admin@$domain"]);
        User::factory()->create(['name' => 'Tika Tutor', 'email' => "tutor@$domain", 'batch_year' => 2024]);
        User::factory()->create(['name' => 'Maman Mahasiswa', 'email' => "mahasiswa@$domain", 'batch_year' => 2026]);
        User::factory()->create(['name' => 'Cici Calon Tutor', 'email' => "calon@$domain", 'batch_year' => 2025]);
    }
}

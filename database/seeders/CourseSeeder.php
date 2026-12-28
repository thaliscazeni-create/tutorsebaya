<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['SI101', 'Algoritma dan Pemrograman', 1],
            ['SI102', 'Matematika Diskrit', 1],
            ['SI201', 'Basis Data', 2],
            ['SI202', 'Struktur Data', 2],
            ['SI301', 'Analisis dan Perancangan Sistem', 3],
            ['SI302', 'Jaringan Komputer', 3],
            ['SI401', 'Pengembangan Aplikasi Web', 4],
            ['SI402', 'Statistika', 4],
        ] as [$code, $name, $semester]) {
            Course::create(compact('code', 'name', 'semester'));
        }
    }
}

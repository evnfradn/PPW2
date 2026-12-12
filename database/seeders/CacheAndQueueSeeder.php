<?php

namespace Database\Seeders;

use App\Models\Education;
use App\Models\Experience;
use App\Models\Skill;
use Illuminate\Database\Seeder;

class CacheAndQueueSeeder extends Seeder
{
    public function run(): void
    {
        $experiences = [
            [
                'position' => 'Asisten Praktikum Pemrograman Web',
                'company' => 'Departemen Teknik Elektro dan Informatika SV UGM',
                'period' => '2026 - Sekarang',
                'description' => 'Membimbing mahasiswa dalam implementasi Laravel MVC, Eloquent ORM, REST API, serta optimasi performa menggunakan Cache dan Queue.',
                'sort_order' => 1,
            ],
            [
                'position' => 'Junior Fullstack Web Developer (Freelance)',
                'company' => 'Proyek Sistem Informasi Kampus',
                'period' => '2025 - 2026',
                'description' => 'Mengembangkan sistem informasi akademik dan portal portofolio berbasis Laravel 12, Tailwind CSS, dan SQLite/MySQL.',
                'sort_order' => 2,
            ],
            [
                'position' => 'UI/UX & Frontend Contributor',
                'company' => 'Komunitas Mahasiswa Software Engineering',
                'period' => '2024 - 2025',
                'description' => 'Merancang antarmuka web responsif bergaya minimalis serta mengintegrasikan Blade templating dengan Vite.',
                'sort_order' => 3,
            ],
        ];

        foreach ($experiences as $exp) {
            Experience::updateOrCreate(
                ['position' => $exp['position'], 'company' => $exp['company']],
                $exp
            );
        }

        $educations = [
            [
                'degree' => 'D4 Teknologi Rekayasa Perangkat Lunak',
                'institution' => 'Universitas Gadjah Mada',
                'period' => '2025 - Sekarang (Semester 3)',
                'description' => 'Sedang menempuh semester 3 dengan fokus pada mata kuliah Pemrograman Web Lanjut (PPWL).',
                'badges' => 'Web Programming, Laravel Framework, Cache & Queue',
                'sort_order' => 1,
            ],
            [
                'degree' => 'Jurusan IPA',
                'institution' => 'SMA Negeri 1 Godean',
                'period' => '2021 - 2024',
                'description' => 'Aktif dalam kegiatan akademik sains serta mulai mempelajari dasar logika pemrograman.',
                'badges' => 'Matematika, Fisika, Biologi, Kimia',
                'sort_order' => 2,
            ],
            [
                'degree' => 'Sekolah Menengah Pertama',
                'institution' => 'SMPN 1 Moyudan',
                'period' => '2018 - 2021',
                'description' => 'Lulus sebagai siswa dengan prestasi akademik yang baik.',
                'badges' => 'Akademik, Organisasi Siswa',
                'sort_order' => 3,
            ],
        ];

        foreach ($educations as $edu) {
            Education::updateOrCreate(
                ['degree' => $edu['degree'], 'institution' => $edu['institution']],
                $edu
            );
        }

        $skills = [
            ['name' => 'PHP Backend', 'level' => 90],
            ['name' => 'Laravel Framework', 'level' => 88],
            ['name' => 'Blade Templating', 'level' => 95],
            ['name' => 'REST API & Rate Limiting', 'level' => 85],
            ['name' => 'Cache & Queue Optimization', 'level' => 84],
        ];

        foreach ($skills as $skill) {
            Skill::updateOrCreate(
                ['name' => $skill['name']],
                ['level' => $skill['level']]
            );
        }
    }
}

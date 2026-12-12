<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'title' => 'Website Portfolio PPWL Pertemuan 4',
                'category' => 'Praktikum Web',
                'description' => 'Aplikasi portofolio berbasis Laravel yang mengimplementasikan routing, named routes, layout master Blade, Controller Resource, Eloquent ORM, serta styling CSS minimalis.',
                'tech_stack' => 'Laravel 12, Blade, Vite, CSS3',
                'status' => 'Selesai',
                'project_url' => 'https://github.com/example/portfolio-ppwl',
                'github_url' => 'https://github.com/example/portfolio-ppwl',
                'icon' => 'WEB',
            ],
            [
                'title' => 'Sistem Informasi Akademik Mini',
                'category' => 'Basis Data & Web',
                'description' => 'Platform pencatatan data mahasiswa, pengelolaan nilai kuis, dan visualisasi transkrip akademik semesteran dengan validasi input formulir dan database migrations.',
                'tech_stack' => 'PHP 8, Eloquent ORM, SQLite, Bootstrap',
                'status' => 'Selesai',
                'project_url' => 'https://github.com/example/siakad-mini',
                'github_url' => 'https://github.com/example/siakad-mini',
                'icon' => 'SIAKAD',
            ],
            [
                'title' => 'Task & Activity Tracker',
                'category' => 'Aplikasi Produktivitas',
                'description' => 'Aplikasi manajemen tugas harian dan jadwal kuliah dengan filter kategori tugas, deadline reminder, serta antarmuka clean dan responsif di berbagai ukuran layar.',
                'tech_stack' => 'JavaScript, Laravel, CSS3, SQLite',
                'status' => 'Dalam Pengerjaan',
                'project_url' => 'https://github.com/example/task-tracker',
                'github_url' => 'https://github.com/example/task-tracker',
                'icon' => 'TASK',
            ],
            [
                'title' => 'E-Commerce Buku & Alat Tulis Kampus',
                'category' => 'Toko Online',
                'description' => 'Platform katalog belanja perlengkapan kuliah mahasiswa dengan fitur keranjang belanja, filter kategori produk, dan simulasi checkout pemesanan.',
                'tech_stack' => 'Laravel, Blade, MySQL, CSS',
                'status' => 'Selesai',
                'project_url' => 'https://github.com/example/tokobuku-campus',
                'github_url' => 'https://github.com/example/tokobuku-campus',
                'icon' => 'SHOP',
            ],
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }
    }
}

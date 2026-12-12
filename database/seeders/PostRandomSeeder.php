<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

class PostRandomSeeder extends Seeder
{
    public function run(): void
    {
        $randomTitles = [
            'Belajar Dasar Framework Laravel',
            'Konsep MVC pada Pemrograman Web Lanjut',
            'Implementasi Database Migration dan Seeder',
            'Mengenal Blade Templating Engine',
            'Manajemen Data dengan Eloquent ORM',
            'Penggunaan Pagination dan Query String',
            'Tips Optimasi Query Database MySQL dan SQLite',
            'Validasi Server Side pada Laravel Request',
            'Routing dan Named Routes di Laravel',
            'Membuat Komponen UI Responsif dan Bersih',
            'Pengelolaan Session dan Flash Data',
            'Penanganan Error dan Debugging di Laravel',
            'Mengenal Route Model Binding',
            'Penggunaan Middleware untuk Proteksi Halaman',
            'Integrasi Asset CSS dan JavaScript dengan Vite',
        ];

        for ($i = 1; $i <= 25; $i++) {
            $randomIndex = array_rand($randomTitles);
            $randomJudul = $randomTitles[$randomIndex] . ' (Seri ' . rand(10, 99) . ')';

            Post::create([
                'title' => $randomJudul,
                'description' => 'Deskripsi acak untuk postingan ke-' . $i . ' yang dibuat oleh seeder kedua untuk latihan pagination.',
            ]);
        }
    }
}

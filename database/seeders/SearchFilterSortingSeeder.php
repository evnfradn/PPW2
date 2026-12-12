<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SearchFilterSortingSeeder extends Seeder
{
    public function run(): void
    {
        // Kategori
        $categoriesData = [
            ['name' => 'Web Development', 'slug' => 'web-development'],
            ['name' => 'Mobile Application', 'slug' => 'mobile-app'],
            ['name' => 'UI/UX Design', 'slug' => 'ui-ux-design'],
            ['name' => 'Sistem Informasi', 'slug' => 'sistem-informasi'],
            ['name' => 'Data & AI', 'slug' => 'data-ai'],
        ];

        $categories = [];
        foreach ($categoriesData as $c) {
            $categories[$c['slug']] = Category::updateOrCreate(
                ['slug' => $c['slug']],
                ['name' => $c['name']]
            );
        }

        // Teknologi
        $technologiesData = [
            ['name' => 'Laravel', 'slug' => 'laravel'],
            ['name' => 'Vue.js', 'slug' => 'vuejs'],
            ['name' => 'Tailwind CSS', 'slug' => 'tailwind-css'],
            ['name' => 'React', 'slug' => 'react'],
            ['name' => 'PHP', 'slug' => 'php'],
            ['name' => 'MySQL', 'slug' => 'mysql'],
            ['name' => 'Flutter', 'slug' => 'flutter'],
            ['name' => 'Python', 'slug' => 'python'],
        ];

        $technologies = [];
        foreach ($technologiesData as $t) {
            $technologies[$t['slug']] = Technology::updateOrCreate(
                ['slug' => $t['slug']],
                ['name' => $t['name']]
            );
        }

        // Project
        $projectsData = [
            [
                'name' => 'Sistem Informasi Akademik Terpadu',
                'category_slug' => 'sistem-informasi',
                'short_description' => 'Platform pengelolaan data nilai, jadwal kuliah, dan presensi mahasiswa secara real-time.',
                'description' => 'Aplikasi web kampus berbasis Laravel yang menangani seluruh alur administrasi akademik mahasiswa dan dosen.',
                'status' => 'published',
                'project_date' => '2024-01-10',
                'is_featured' => true,
                'project_url' => 'https://siakad.example.com',
                'repository_url' => 'https://github.com/example/siakad-terpadu',
                'tech' => ['laravel', 'php', 'mysql', 'tailwind-css'],
            ],
            [
                'name' => 'E-Commerce Marketplace Kampus',
                'category_slug' => 'web-development',
                'short_description' => 'Toko online untuk jual beli produk merchandise dan buku praktikum antar mahasiswa.',
                'description' => 'Platform e-commerce dengan sistem keranjang belanja, simulasi payment gateway, dan manajemen inventaris.',
                'status' => 'published',
                'project_date' => '2024-02-15',
                'is_featured' => true,
                'project_url' => 'https://shop.example.com',
                'repository_url' => 'https://github.com/example/campus-shop',
                'tech' => ['laravel', 'vuejs', 'tailwind-css', 'mysql'],
            ],
            [
                'name' => 'Aplikasi Mobile Absensi Berbasis GPS',
                'category_slug' => 'mobile-app',
                'short_description' => 'Aplikasi mobile presensi kehadiran kuliah dengan verifikasi radius lokasi GPS dan swafoto.',
                'description' => 'Aplikasi multiplatform Flutter terintegrasi dengan REST API Laravel untuk validasi kehadiran mahasiswa di kampus.',
                'status' => 'published',
                'project_date' => '2024-03-20',
                'is_featured' => false,
                'project_url' => 'https://absensi.example.com',
                'repository_url' => 'https://github.com/example/flutter-absensi',
                'tech' => ['flutter', 'laravel'],
            ],
            [
                'name' => 'Dashboard Monitoring IoT Laboratorium',
                'category_slug' => 'sistem-informasi',
                'short_description' => 'Pemantauan suhu, kelembaban, dan konsumsi daya listrik perangkat lab komputasi.',
                'description' => 'Dashboard interaktif untuk visualisasi sensor hardware menggunakan WebSocket dan charting interaktif.',
                'status' => 'published',
                'project_date' => '2024-04-05',
                'is_featured' => false,
                'project_url' => 'https://iot.example.com',
                'repository_url' => 'https://github.com/example/iot-monitor',
                'tech' => ['vuejs', 'python', 'tailwind-css'],
            ],
            [
                'name' => 'Desain Antarmuka Portal Mahasiswa Baru',
                'category_slug' => 'ui-ux-design',
                'short_description' => 'Riset UX dan prototipe UI responsif untuk alur pendaftaran mahasiswa baru.',
                'description' => 'Desain prototipe Figma berkonsep neo-brutalisme kuning ramah pengguna dengan uji keterpakaian 95%.',
                'status' => 'published',
                'project_date' => '2024-05-12',
                'is_featured' => false,
                'project_url' => 'https://figma.com/@example/pmb-ui',
                'repository_url' => 'https://github.com/example/pmb-design',
                'tech' => ['tailwind-css'],
            ],
            [
                'name' => 'Aplikasi Analisis Sentimen Ulasan Kursus',
                'category_slug' => 'data-ai',
                'short_description' => 'Model machine learning untuk klasifikasi feedback mahasiswa terhadap mata kuliah.',
                'description' => 'Implementasi NLP dengan Python dan integrasi API ke dashboard evaluasi perkuliahan semester.',
                'status' => 'published',
                'project_date' => '2024-06-18',
                'is_featured' => false,
                'project_url' => 'https://sentiment.example.com',
                'repository_url' => 'https://github.com/example/course-sentiment',
                'tech' => ['python', 'laravel'],
            ],
            [
                'name' => 'Portal Berita & Artikel Mahasiswa',
                'category_slug' => 'web-development',
                'short_description' => 'Media publikasi tulisan, opini, dan karya ilmiah mahasiswa kampus.',
                'description' => 'CMS sederhana dengan editor markdown, fitur komentar berjenjang, dan manajemen tags artikel.',
                'status' => 'published',
                'project_date' => '2024-07-22',
                'is_featured' => false,
                'project_url' => 'https://news.example.com',
                'repository_url' => 'https://github.com/example/campus-news',
                'tech' => ['laravel', 'php', 'tailwind-css'],
            ],
            [
                'name' => 'Aplikasi Kasir Mini Point of Sale',
                'category_slug' => 'sistem-informasi',
                'short_description' => 'Sistem POS untuk pencatatan transaksi kasir kantin dan pencetakan struk termal.',
                'description' => 'Aplikasi kasir cepat berbasis web lokal dengan barcode scanner dan rekonsiliasi kas harian.',
                'status' => 'published',
                'project_date' => '2024-08-30',
                'is_featured' => false,
                'project_url' => 'https://pos.example.com',
                'repository_url' => 'https://github.com/example/kantin-pos',
                'tech' => ['react', 'laravel', 'mysql'],
            ],
            [
                'name' => 'Platform Pembelajaran Daring Mini LMS',
                'category_slug' => 'web-development',
                'short_description' => 'Sistem manajemen belajar dengan pengumpulan tugas, kuis interaktif, dan forum diskusi.',
                'description' => 'LMS ringan untuk menunjang kegiatan belajar daring perkuliahan dengan tracking progress siswa.',
                'status' => 'published',
                'project_date' => '2024-09-14',
                'is_featured' => true,
                'project_url' => 'https://lms.example.com',
                'repository_url' => 'https://github.com/example/mini-lms',
                'tech' => ['laravel', 'vuejs', 'mysql'],
            ],
            [
                'name' => 'Aplikasi Catatan Finansial Mahasiswa',
                'category_slug' => 'mobile-app',
                'short_description' => 'Pencatatan pengeluaran harian dan anggaran bulanan untuk anak kost.',
                'description' => 'Aplikasi mobile Flutter dengan grafik visualisasi pengeluaran dan ekspor laporan ke PDF.',
                'status' => 'published',
                'project_date' => '2024-10-02',
                'is_featured' => false,
                'project_url' => 'https://finance.example.com',
                'repository_url' => 'https://github.com/example/kost-finance',
                'tech' => ['flutter'],
            ],
            [
                'name' => 'Portofolio Interaktif Generasi 2',
                'category_slug' => 'web-development',
                'short_description' => 'Website portofolio pribadi dengan fitur search, filtering relasi, dan sorting dinamis.',
                'description' => 'Implementasi modul pencarian lanjutan Laravel 12 dengan query dinamis when() dan relasi many-to-many.',
                'status' => 'published',
                'project_date' => '2024-11-05',
                'is_featured' => true,
                'project_url' => 'https://portfolio.example.com',
                'repository_url' => 'https://github.com/example/portfolio-v2',
                'tech' => ['laravel', 'php', 'tailwind-css'],
            ],
            [
                'name' => 'Sistem Reservasi Ruang Kelas dan Laboratorium',
                'category_slug' => 'web-development',
                'short_description' => 'Pemesanan ruang kelas dan laboratorium secara daring dengan pengecekan jadwal bentrok.',
                'description' => 'Aplikasi web berbasis Laravel untuk mengajukan, menyetujui, dan memantau peminjaman ruang kampus.',
                'status' => 'published',
                'project_date' => '2025-01-15',
                'is_featured' => false,
                'project_url' => 'https://ruang.example.com',
                'repository_url' => 'https://github.com/example/reservasi-ruang',
                'tech' => ['laravel', 'php', 'mysql'],
            ],
            [
                'name' => 'Portal Lowongan Magang Mahasiswa',
                'category_slug' => 'web-development',
                'short_description' => 'Etalase lowongan magang dari perusahaan mitra beserta formulir lamaran.',
                'description' => 'Aplikasi web berbasis Laravel yang mempertemukan mahasiswa dengan perusahaan mitra penyedia magang.',
                'status' => 'published',
                'project_date' => '2025-02-03',
                'is_featured' => false,
                'project_url' => 'https://magang.example.com',
                'repository_url' => 'https://github.com/example/portal-magang',
                'tech' => ['laravel', 'tailwind-css', 'mysql'],
            ],
            [
                'name' => 'Sistem Peminjaman Alat Laboratorium',
                'category_slug' => 'web-development',
                'short_description' => 'Pencatatan peminjaman dan pengembalian alat praktikum beserta denda keterlambatan.',
                'description' => 'Aplikasi Laravel dengan stok alat real-time dan riwayat peminjaman per mahasiswa.',
                'status' => 'published',
                'project_date' => '2025-02-20',
                'is_featured' => false,
                'project_url' => 'https://alat.example.com',
                'repository_url' => 'https://github.com/example/peminjaman-alat',
                'tech' => ['laravel', 'php', 'mysql'],
            ],
            [
                'name' => 'Website Profil Himpunan Mahasiswa',
                'category_slug' => 'web-development',
                'short_description' => 'Situs resmi himpunan berisi profil pengurus, agenda kegiatan, dan galeri dokumentasi.',
                'description' => 'Website organisasi berbasis Laravel dengan panel admin untuk mengelola berita dan agenda.',
                'status' => 'published',
                'project_date' => '2025-03-11',
                'is_featured' => false,
                'project_url' => 'https://himpunan.example.com',
                'repository_url' => 'https://github.com/example/profil-himpunan',
                'tech' => ['laravel', 'tailwind-css'],
            ],
            [
                'name' => 'Aplikasi Manajemen Inventaris Perpustakaan',
                'category_slug' => 'web-development',
                'short_description' => 'Pendataan koleksi buku, anggota, dan sirkulasi peminjaman perpustakaan jurusan.',
                'description' => 'Aplikasi Laravel dengan pencarian katalog, pengingat jatuh tempo, dan laporan sirkulasi bulanan.',
                'status' => 'published',
                'project_date' => '2025-04-02',
                'is_featured' => false,
                'project_url' => 'https://perpus.example.com',
                'repository_url' => 'https://github.com/example/inventaris-perpustakaan',
                'tech' => ['laravel', 'vuejs', 'mysql'],
            ],
            [
                'name' => 'Portal Informasi Beasiswa Kampus',
                'category_slug' => 'web-development',
                'short_description' => 'Direktori beasiswa lengkap dengan syarat, tenggat, dan status pendaftaran.',
                'description' => 'Portal informasi berbasis Laravel dengan filter jenjang dan jenis beasiswa.',
                'status' => 'published',
                'project_date' => '2025-04-25',
                'is_featured' => false,
                'project_url' => 'https://beasiswa.example.com',
                'repository_url' => 'https://github.com/example/info-beasiswa',
                'tech' => ['laravel', 'php', 'tailwind-css'],
            ],
            [
                'name' => 'Sistem Pendaftaran Event dan Seminar',
                'category_slug' => 'web-development',
                'short_description' => 'Pendaftaran peserta seminar dengan tiket QR dan daftar hadir otomatis.',
                'description' => 'Aplikasi Laravel untuk panitia kegiatan kampus, lengkap dengan rekap peserta dan sertifikat.',
                'status' => 'published',
                'project_date' => '2025-05-18',
                'is_featured' => false,
                'project_url' => 'https://event.example.com',
                'repository_url' => 'https://github.com/example/pendaftaran-event',
                'tech' => ['laravel', 'vuejs', 'mysql'],
            ],
            [
                'name' => 'Aplikasi Penjadwalan Bimbingan Skripsi',
                'category_slug' => 'web-development',
                'short_description' => 'Pengajuan jadwal bimbingan antara mahasiswa dan dosen pembimbing.',
                'description' => 'Aplikasi web Laravel dengan kalender ketersediaan dosen dan catatan hasil bimbingan.',
                'status' => 'published',
                'project_date' => '2025-06-09',
                'is_featured' => false,
                'project_url' => 'https://bimbingan.example.com',
                'repository_url' => 'https://github.com/example/jadwal-bimbingan',
                'tech' => ['laravel', 'php', 'mysql'],
            ],
            [
                'name' => 'Forum Tanya Jawab Antar Mahasiswa',
                'category_slug' => 'web-development',
                'short_description' => 'Ruang diskusi mata kuliah dengan pertanyaan, jawaban, dan penandaan jawaban terbaik.',
                'description' => 'Forum berbasis Laravel dengan sistem voting jawaban dan notifikasi balasan.',
                'status' => 'published',
                'project_date' => '2025-07-01',
                'is_featured' => false,
                'project_url' => 'https://forum.example.com',
                'repository_url' => 'https://github.com/example/forum-tanya-jawab',
                'tech' => ['laravel', 'tailwind-css', 'mysql'],
            ],
            [
                'name' => 'Dashboard Statistik Kehadiran Praktikum',
                'category_slug' => 'web-development',
                'short_description' => 'Ringkasan kehadiran peserta praktikum per pertemuan dalam bentuk grafik.',
                'description' => 'Dashboard Laravel dengan grafik interaktif dan ekspor rekap kehadiran ke berkas CSV.',
                'status' => 'published',
                'project_date' => '2025-07-22',
                'is_featured' => false,
                'project_url' => 'https://kehadiran.example.com',
                'repository_url' => 'https://github.com/example/statistik-kehadiran',
                'tech' => ['laravel', 'vuejs', 'tailwind-css'],
            ],
            [
                'name' => 'Aplikasi Jadwal Kuliah dan Pengingat Tugas',
                'category_slug' => 'mobile-app',
                'short_description' => 'Jadwal kuliah mingguan dan pengingat tenggat tugas di ponsel.',
                'description' => 'Aplikasi Flutter dengan notifikasi lokal dan sinkronisasi jadwal dari API kampus.',
                'status' => 'published',
                'project_date' => '2025-08-14',
                'is_featured' => false,
                'project_url' => 'https://jadwal.example.com',
                'repository_url' => 'https://github.com/example/jadwal-kuliah',
                'tech' => ['flutter'],
            ],
            [
                'name' => 'Prediksi Kelulusan Tepat Waktu Mahasiswa',
                'category_slug' => 'data-ai',
                'short_description' => 'Model prediksi peluang lulus tepat waktu dari data nilai dan kehadiran.',
                'description' => 'Analisis data dengan Python untuk membantu dosen wali mengenali mahasiswa yang perlu pendampingan.',
                'status' => 'published',
                'project_date' => '2025-09-05',
                'is_featured' => false,
                'project_url' => 'https://prediksi.example.com',
                'repository_url' => 'https://github.com/example/prediksi-kelulusan',
                'tech' => ['python', 'mysql'],
            ],
            [
                'name' => 'Eksperimen Smart Contract DApp Kampus',
                'category_slug' => 'web-development',
                'short_description' => 'Verifikasi keaslian ijazah dan sertifikat berbasis blockchain ethereum testnet.',
                'description' => 'Proyek riset blockchain yang masih dalam tahap perancangan arsitektur dan belum dipublikasikan.',
                'status' => 'draft',
                'project_date' => '2024-11-12',
                'is_featured' => false,
                'project_url' => 'https://dapp.example.com',
                'repository_url' => 'https://github.com/example/campus-dapp',
                'tech' => ['react'],
            ],
        ];

        foreach ($projectsData as $item) {
            $slug = Str::slug($item['name']);
            $cat = $categories[$item['category_slug']] ?? null;

            $project = Project::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $item['name'],
                    'title' => $item['name'],
                    'category_id' => $cat ? $cat->id : null,
                    'category' => $cat ? $cat->name : 'Umum',
                    'short_description' => $item['short_description'],
                    'description' => $item['description'],
                    'status' => $item['status'],
                    'project_date' => $item['project_date'],
                    'is_featured' => $item['is_featured'],
                    'project_url' => $item['project_url'],
                    'repository_url' => $item['repository_url'],
                    'tech_stack' => implode(', ', array_map(fn($t) => $technologies[$t]->name ?? $t, $item['tech'])),
                    'icon' => 'PROJ',
                ]
            );

            // Teknologi project
            $techIds = [];
            foreach ($item['tech'] as $techSlug) {
                if (isset($technologies[$techSlug])) {
                    $techIds[] = $technologies[$techSlug]->id;
                }
            }
            $project->technologies()->sync($techIds);
        }

        $existing = Project::whereNull('slug')->orWhere('slug', '')->get();
        foreach ($existing as $p) {
            $name = $p->name ?: ($p->title ?: 'project-' . $p->id);
            $p->name = $name;
            $p->title = $p->title ?: $name;
            
            $baseSlug = Str::slug($name);
            $slug = $baseSlug;
            $counter = 1;
            while (Project::where('slug', $slug)->where('id', '!=', $p->id)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }
            $p->slug = $slug;

            if ($p->status === 'Selesai' || empty($p->status)) {
                $p->status = 'published';
            }
            if (empty($p->short_description)) {
                $p->short_description = Str::limit(strip_tags($p->description), 120);
            }
            if (empty($p->project_date)) {
                $p->project_date = now()->subDays($p->id * 5)->toDateString();
            }
            $p->save();
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Contact;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        $messages = [
            [
                'name' => 'Ahmad Fauzi',
                'email' => 'ahmad.fauzi@example.com',
                'subject' => 'Tawaran Kerja Praktik Web',
                'message' => 'Halo, kami dari PT Solusi Teknologi ingin menawarkan kesempatan kerja praktik terkait proyek pengembangan web Laravel.',
                'is_read' => false,
                'created_at' => now()->subHours(2),
            ],
            [
                'name' => 'Siti Nurhaliza',
                'email' => 'siti.nur@example.com',
                'subject' => 'Pertanyaan Integrasi REST API',
                'message' => 'Selamat siang, saya melihat portofolio Anda dan ingin berkonsultasi mengenai implementasi rate limiting pada Laravel 12.',
                'is_read' => false,
                'created_at' => now()->subDay(),
            ],
            [
                'name' => 'Rian Hidayat',
                'email' => 'rian.h@example.com',
                'subject' => 'Apresiasi Desain Portofolio',
                'message' => 'Desain portofolio neo-brutalisme kuning minimalis yang Anda buat sangat rapi dan responsif. Sukses selalu untuk perkuliahannya.',
                'is_read' => true,
                'created_at' => now()->subDays(3),
            ],
        ];

        foreach ($messages as $msg) {
            Contact::firstOrCreate(['email' => $msg['email'], 'subject' => $msg['subject']], $msg);
        }
    }
}

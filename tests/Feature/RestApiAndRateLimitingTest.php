<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Project;
use App\Models\Technology;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class RestApiAndRateLimitingTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Category $categoryWeb;
    protected Category $categoryMobile;
    protected Technology $techLaravel;

    protected function setUp(): void
    {
        parent::setUp();

        RateLimiter::clear('portfolio-api');
        RateLimiter::clear('contact');

        $this->admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $this->categoryWeb = Category::create([
            'name' => 'Web Development',
            'slug' => 'web-development',
        ]);

        $this->categoryMobile = Category::create([
            'name' => 'Mobile App',
            'slug' => 'mobile-app',
        ]);

        $this->techLaravel = Technology::create([
            'name' => 'Laravel',
            'slug' => 'laravel',
        ]);
    }

    public function test_api_projects_returns_paginated_json_resource_with_rate_limit_headers(): void
    {
        $project = Project::create([
            'name' => 'Proyek API Pertama',
            'slug' => 'proyek-api-pertama',
            'category_id' => $this->categoryWeb->id,
            'short_description' => 'Ringkasan singkat API',
            'description' => 'Deskripsi lengkap proyek API',
            'status' => 'published',
        ]);
        $project->technologies()->attach($this->techLaravel->id);

        $response = $this->getJson('/api/projects');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => [
                '*' => [
                    'title',
                    'slug',
                    'summary',
                    'thumbnail',
                    'category',
                    'technologies',
                ],
            ],
            'links',
            'meta',
        ]);

        $response->assertHeader('X-RateLimit-Limit', '60');
        $this->assertEquals('Proyek API Pertama', $response->json('data.0.title'));
        $this->assertEquals('Web Development', $response->json('data.0.category'));
        $this->assertContains('Laravel', $response->json('data.0.technologies'));
    }

    public function test_api_projects_search_and_category_filter(): void
    {
        Project::create([
            'name' => 'Aplikasi Pembayaran Kampus',
            'slug' => 'aplikasi-pembayaran-kampus',
            'category_id' => $this->categoryWeb->id,
            'short_description' => 'Sistem billing',
            'description' => 'Aplikasi keuangan',
            'status' => 'published',
        ]);

        Project::create([
            'name' => 'Aplikasi Absensi Mahasiswa',
            'slug' => 'aplikasi-absensi-mahasiswa',
            'category_id' => $this->categoryMobile->id,
            'short_description' => 'Presensi GPS',
            'description' => 'Mobile absensi',
            'status' => 'published',
        ]);

        $resSearch = $this->getJson('/api/projects?search=Pembayaran');
        $resSearch->assertStatus(200);
        $this->assertCount(1, $resSearch->json('data'));
        $this->assertEquals('Aplikasi Pembayaran Kampus', $resSearch->json('data.0.title'));

        $resCat = $this->getJson('/api/projects?category=mobile-app');
        $resCat->assertStatus(200);
        $this->assertCount(1, $resCat->json('data'));
        $this->assertEquals('Aplikasi Absensi Mahasiswa', $resCat->json('data.0.title'));
    }

    public function test_api_project_detail_via_slug(): void
    {
        $project = Project::create([
            'name' => 'Sistem Informasi Inventaris',
            'slug' => 'sistem-informasi-inventaris',
            'category_id' => $this->categoryWeb->id,
            'short_description' => 'Manajemen barang',
            'description' => 'Aplikasi inventaris barang',
            'status' => 'published',
        ]);

        $response = $this->getJson('/api/projects/sistem-informasi-inventaris');

        $response->assertStatus(200);
        $response->assertJson([
            'data' => [
                'title' => 'Sistem Informasi Inventaris',
                'slug' => 'sistem-informasi-inventaris',
                'summary' => 'Manajemen barang',
            ],
        ]);
    }

    public function test_api_draft_project_returns_404_json(): void
    {
        Project::create([
            'name' => 'Draft Project API',
            'slug' => 'draft-project-api',
            'category_id' => $this->categoryWeb->id,
            'short_description' => 'Draft proyek',
            'description' => 'Belum siap rilis',
            'status' => 'draft',
        ]);

        $response = $this->getJson('/api/projects/draft-project-api');

        $response->assertStatus(404);
        $response->assertHeader('Content-Type', 'application/json');
    }

    public function test_api_categories_returns_projects_count(): void
    {
        Project::create([
            'name' => 'Project Web 1',
            'slug' => 'project-web-1',
            'category_id' => $this->categoryWeb->id,
            'short_description' => 'Deskripsi singkat',
            'description' => 'Deskripsi panjang',
            'status' => 'published',
        ]);

        $response = $this->getJson('/api/categories');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => [
                '*' => ['id', 'name', 'slug', 'projects_count'],
            ],
        ]);

        $categories = collect($response->json('data'));
        $webCat = $categories->firstWhere('slug', 'web-development');
        $this->assertEquals(1, $webCat['projects_count']);
    }

    public function test_contact_form_stores_message_successfully(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'subject' => 'Tawaran Magang',
            'message' => 'Halo, saya tertarik dengan portofolio web yang Anda kembangkan.',
        ]);

        $response->assertSessionHas('success', 'Pesan berhasil dikirim. Terima kasih!');
        $this->assertDatabaseHas('contacts', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'subject' => 'Tawaran Magang',
            'is_read' => false,
        ]);
    }

    public function test_contact_form_rate_limiting_throttles_on_fourth_request(): void
    {
        for ($i = 1; $i <= 3; $i++) {
            $resp = $this->post('/contact', [
                'name' => "User {$i}",
                'email' => "user{$i}@example.com",
                'message' => "Pesan testing rate limiting {$i}",
            ]);
            $resp->assertStatus(302);
        }

        $throttledResp = $this->post('/contact', [
            'name' => 'User Spam',
            'email' => 'spam@example.com',
            'message' => 'Pesan spam ke-4 dalam satu menit.',
        ]);

        $throttledResp->assertStatus(429);
    }

    public function test_admin_contacts_access_and_mark_as_read(): void
    {
        $this->get('/post/contacts')->assertRedirect('/login');

        $contact = Contact::create([
            'name' => 'Rina Wijaya',
            'email' => 'rina@example.com',
            'subject' => 'Undangan Seminar',
            'message' => 'Kami mengundang Anda menjadi pembicara pada seminar web kampus.',
            'is_read' => false,
        ]);

        $response = $this->actingAs($this->admin)->get('/post/contacts');
        $response->assertStatus(200);
        $response->assertSee('Rina Wijaya');
        $response->assertSee('Belum Dibaca');

        $detailResponse = $this->actingAs($this->admin)->get("/post/contacts/{$contact->id}");
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee('Undangan Seminar');

        $this->assertDatabaseHas('contacts', [
            'id' => $contact->id,
            'is_read' => true,
        ]);
    }

    public function test_dashboard_displays_message_counters(): void
    {
        Contact::create([
            'name' => 'Pesan 1',
            'email' => 'p1@example.com',
            'message' => 'Pesan pertama unread',
            'is_read' => false,
        ]);

        Contact::create([
            'name' => 'Pesan 2',
            'email' => 'p2@example.com',
            'message' => 'Pesan kedua sudah dibaca',
            'is_read' => true,
        ]);

        $response = $this->actingAs($this->admin)->get('/post/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Total Messages');
        $response->assertSee('Unread Messages');
        $this->assertEquals(2, $response->viewData('totalContacts'));
        $this->assertEquals(1, $response->viewData('unreadContacts'));
    }
}

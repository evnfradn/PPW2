<?php

namespace Tests\Feature;

use App\Jobs\SendContactNotification;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Tests\TestCase;

class CacheAndQueueTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();
        RateLimiter::clear('contact');

        $this->admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $this->category = Category::create([
            'name' => 'Web Development',
            'slug' => 'web-development',
        ]);
    }

    public function test_home_caches_featured_projects_and_skills_and_reduces_queries(): void
    {
        Project::create([
            'name' => 'Featured App',
            'slug' => 'featured-app',
            'category_id' => $this->category->id,
            'short_description' => 'Ringkasan unggulan',
            'description' => 'Deskripsi lengkap project unggulan',
            'status' => 'published',
            'is_featured' => true,
        ]);

        Skill::create([
            'name' => 'Laravel Cache',
            'level' => 90,
        ]);

        DB::flushQueryLog();
        DB::enableQueryLog();

        $firstResponse = $this->get('/');
        $firstResponse->assertOk();
        $firstResponse->assertSee('Featured App');
        $firstResponse->assertSee('Laravel Cache');

        $firstQueries = collect(DB::getQueryLog())->pluck('query')->implode("\n");
        $this->assertStringContainsString('projects', $firstQueries);
        $this->assertStringContainsString('skills', $firstQueries);
        $this->assertTrue(Cache::has('portfolio.featured'));
        $this->assertTrue(Cache::has('portfolio.skills'));

        DB::flushQueryLog();

        $secondResponse = $this->get('/');
        $secondResponse->assertOk();
        $secondResponse->assertSee('Featured App');
        $secondResponse->assertSee('Laravel Cache');

        $secondQueries = collect(DB::getQueryLog())->pluck('query')->implode("\n");
        $this->assertStringNotContainsString('from "projects"', $secondQueries);
        $this->assertStringNotContainsString('from "skills"', $secondQueries);

        DB::disableQueryLog();
    }

    public function test_projects_caches_categories_only_and_keeps_project_query_dynamic(): void
    {
        Project::create([
            'name' => 'Dynamic Search Project',
            'slug' => 'dynamic-search-project',
            'category_id' => $this->category->id,
            'short_description' => 'Testing dynamic query',
            'description' => 'Project untuk tes query dinamis',
            'status' => 'published',
        ]);

        DB::flushQueryLog();
        DB::enableQueryLog();

        $this->get('/projects')->assertOk();
        $this->assertTrue(Cache::has('portfolio.categories'));

        DB::flushQueryLog();
        $res = $this->get('/projects?search=Dynamic');
        $res->assertOk();
        $res->assertSee('Dynamic Search Project');

        $queries = collect(DB::getQueryLog())->pluck('query')->implode("\n");
        $this->assertStringNotContainsString('from "categories" order by "name" asc', $queries);
        $this->assertStringContainsString('from "projects"', $queries);

        DB::disableQueryLog();
    }

    public function test_project_category_and_skill_mutations_invalidate_corresponding_caches(): void
    {
        $this->get('/')->assertOk();
        $this->get('/projects')->assertOk();
        $this->assertTrue(Cache::has('portfolio.featured'));
        $this->assertTrue(Cache::has('portfolio.skills'));
        $this->assertTrue(Cache::has('portfolio.categories'));

        $this->actingAs($this->admin)->post('/post/projects', [
            'name' => 'Project Baru Cache',
            'category_id' => $this->category->id,
            'description' => 'Deskripsi minimal sepuluh karakter.',
            'status' => 'published',
            'is_featured' => 1,
        ])->assertRedirect('/projects');

        $this->assertFalse(Cache::has('portfolio.featured'));

        $this->get('/')->assertOk();
        $this->assertTrue(Cache::has('portfolio.featured'));

        $this->actingAs($this->admin)->put("/post/categories/{$this->category->id}", [
            'name' => 'Web Engineering',
        ])->assertRedirect('/post/categories');

        $this->assertFalse(Cache::has('portfolio.categories'));
        $this->assertFalse(Cache::has('portfolio.featured'));

        $this->actingAs($this->admin)->post('/post/skills', [
            'name' => 'Redis Queue',
            'level' => 88,
        ])->assertRedirect('/post/skills');

        $this->assertFalse(Cache::has('portfolio.skills'));
    }

    public function test_experiences_and_educations_are_cached_and_invalidated(): void
    {
        Experience::create([
            'position' => 'Backend Intern',
            'company' => 'Lab Software',
            'period' => '2026',
            'description' => 'Mengelola API dan Queue',
        ]);

        Education::create([
            'degree' => 'D4 TRPL',
            'institution' => 'UGM',
            'period' => '2025 - Sekarang',
            'description' => 'Fokus web lanjut',
            'badges' => 'Laravel, PHP',
        ]);

        DB::flushQueryLog();
        DB::enableQueryLog();

        $this->get('/about')->assertOk()->assertSee('Backend Intern');
        $this->get('/education')->assertOk()->assertSee('D4 TRPL');

        $this->assertTrue(Cache::has('portfolio.experiences'));
        $this->assertTrue(Cache::has('portfolio.educations'));

        DB::flushQueryLog();

        $this->get('/about')->assertOk()->assertSee('Backend Intern');
        $this->get('/education')->assertOk()->assertSee('D4 TRPL');

        $secondQueries = collect(DB::getQueryLog())->pluck('query')->implode("\n");
        $this->assertStringNotContainsString('from "experiences"', $secondQueries);
        $this->assertStringNotContainsString('from "educations"', $secondQueries);
        DB::disableQueryLog();

        $this->actingAs($this->admin)->post('/post/experiences', [
            'position' => 'Fullstack Dev',
            'company' => 'Kampus Studio',
            'period' => '2026',
        ])->assertRedirect('/post/experiences');
        $this->assertFalse(Cache::has('portfolio.experiences'));

        $this->actingAs($this->admin)->post('/post/educations', [
            'degree' => 'Bootcamp Laravel',
            'institution' => 'Dicoding',
            'period' => '2025',
        ])->assertRedirect('/post/educations');
        $this->assertFalse(Cache::has('portfolio.educations'));
    }

    public function test_dashboard_cache_widget_displays_status_and_clears_cache(): void
    {
        $this->get('/')->assertOk();
        $this->assertTrue(Cache::has('portfolio.featured'));

        $dashResponse = $this->actingAs($this->admin)->get('/post/dashboard');
        $dashResponse->assertOk();
        $dashResponse->assertSee('Monitor Status Cache');
        $dashResponse->assertSee('portfolio.featured');
        $dashResponse->assertSee('HIT (Cached)');

        $this->actingAs($this->admin)
            ->post('/post/cache/clear', ['key' => 'portfolio.featured'])
            ->assertRedirect();

        $this->assertFalse(Cache::has('portfolio.featured'));

        $this->get('/')->assertOk();
        $this->get('/about')->assertOk();
        $this->get('/education')->assertOk();
        $this->get('/projects')->assertOk();

        $this->actingAs($this->admin)
            ->post('/post/cache/clear')
            ->assertRedirect();

        $this->assertFalse(Cache::has('portfolio.featured'));
        $this->assertFalse(Cache::has('portfolio.skills'));
        $this->assertFalse(Cache::has('portfolio.categories'));
        $this->assertFalse(Cache::has('portfolio.experiences'));
        $this->assertFalse(Cache::has('portfolio.educations'));
    }

    public function test_contact_form_dispatches_notification_job_to_database_queue(): void
    {
        config(['queue.default' => 'database']);

        $response = $this->post('/contact', [
            'name' => 'Andi Pratama',
            'email' => 'andi@example.com',
            'subject' => 'Kolaborasi Proyek',
            'message' => 'Halo, saya ingin mendiskusikan kolaborasi proyek Laravel.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Pesan berhasil dikirim. Terima kasih!');

        $this->assertDatabaseHas('contacts', [
            'name' => 'Andi Pratama',
            'email' => 'andi@example.com',
        ]);

        $this->assertEquals(1, DB::table('jobs')->count());
        $payload = DB::table('jobs')->first()->payload;
        $this->assertStringContainsString('SendContactNotification', $payload);
    }

    public function test_send_contact_notification_failed_method_logs_error_with_contact_id(): void
    {
        $contact = Contact::create([
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'message' => 'Pesan uji coba gagal job queue.',
        ]);

        Log::shouldReceive('error')
            ->once()
            ->withArgs(function (string $message, array $context) use ($contact) {
                return str_contains($message, (string) $contact->id)
                    && str_contains($message, 'Simulasi gagal')
                    && ($context['contact_id'] ?? null) === $contact->id;
            });

        $job = new SendContactNotification($contact);
        $job->failed(new \Exception('Simulasi gagal'));
    }

    public function test_dashboard_queue_widget_displays_pending_and_failed_counts_and_flushes(): void
    {
        config(['queue.default' => 'database']);

        $this->post('/contact', [
            'name' => 'Dewi Lestari',
            'email' => 'dewi@example.com',
            'message' => 'Pesan untuk pengujian widget queue dashboard.',
        ]);

        DB::table('failed_jobs')->insert([
            'uuid' => (string) Str::uuid(),
            'connection' => 'database',
            'queue' => 'default',
            'payload' => json_encode(['displayName' => SendContactNotification::class]),
            'exception' => 'Exception: Simulasi gagal',
            'failed_at' => now(),
        ]);

        $response = $this->actingAs($this->admin)->get('/post/dashboard');
        $response->assertOk();
        $response->assertSee('Pending Jobs');
        $response->assertSee('Failed Jobs');
        $this->assertEquals(1, $response->viewData('pendingJobs'));
        $this->assertEquals(1, $response->viewData('failedJobs'));

        $this->actingAs($this->admin)->post('/post/queue/flush')->assertRedirect();
        $this->assertEquals(0, DB::table('failed_jobs')->count());
    }
}

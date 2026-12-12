<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchFilterSortingTest extends TestCase
{
    use RefreshDatabase;

    protected Category $categoryWeb;
    protected Category $categoryMobile;
    protected Technology $techLaravel;
    protected Technology $techVue;

    protected function setUp(): void
    {
        parent::setUp();

        $this->categoryWeb = Category::create([
            'name' => 'Web Development',
            'slug' => 'web-development',
        ]);

        $this->categoryMobile = Category::create([
            'name' => 'Mobile Application',
            'slug' => 'mobile-app',
        ]);

        $this->techLaravel = Technology::create([
            'name' => 'Laravel',
            'slug' => 'laravel',
        ]);

        $this->techVue = Technology::create([
            'name' => 'Vue.js',
            'slug' => 'vuejs',
        ]);
    }

    public function test_public_projects_index_shows_only_published_with_nine_per_page(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            Project::create([
                'name' => "Project Published {$i}",
                'slug' => "project-published-{$i}",
                'category_id' => $this->categoryWeb->id,
                'short_description' => "Ringkasan proyek {$i}",
                'description' => "Deskripsi lengkap untuk project published {$i}",
                'status' => 'published',
                'project_date' => now()->subDays($i)->toDateString(),
            ]);
        }

        Project::create([
            'name' => "Project Draft Secret",
            'slug' => "project-draft-secret",
            'category_id' => $this->categoryWeb->id,
            'short_description' => "Ringkasan draft",
            'description' => "Deskripsi lengkap draft",
            'status' => 'draft',
            'project_date' => now()->toDateString(),
        ]);

        $response = $this->get('/projects');

        $response->assertStatus(200);
        $response->assertSee('Katalog Proyek');
        $response->assertSee('10 hasil ditemukan');
        $response->assertDontSee('Project Draft Secret');

        $projectsOnPage = $response->viewData('projects');
        $this->assertCount(9, $projectsOnPage);
        $this->assertEquals(10, $projectsOnPage->total());
        $this->assertEquals(2, $projectsOnPage->lastPage());
    }

    public function test_can_search_projects_by_keyword(): void
    {
        Project::create([
            'name' => 'Aplikasi Kasir Toko',
            'slug' => 'aplikasi-kasir-toko',
            'category_id' => $this->categoryWeb->id,
            'short_description' => 'Sistem POS modern',
            'description' => 'Aplikasi kasir web base',
            'status' => 'published',
        ]);

        Project::create([
            'name' => 'Portal Berita Kampus',
            'slug' => 'portal-berita-kampus',
            'category_id' => $this->categoryWeb->id,
            'short_description' => 'Media informasi mahasiswa',
            'description' => 'Portal berita online',
            'status' => 'published',
        ]);

        $response = $this->get('/projects?search=Kasir');

        $response->assertStatus(200);
        $response->assertSee('Aplikasi Kasir Toko');
        $response->assertDontSee('Portal Berita Kampus');
        $response->assertSee('1 hasil ditemukan');
    }

    public function test_can_filter_projects_by_category_slug(): void
    {
        Project::create([
            'name' => 'Web Portfolio Pro',
            'slug' => 'web-portfolio-pro',
            'category_id' => $this->categoryWeb->id,
            'short_description' => 'Portofolio web',
            'description' => 'Testing web dev',
            'status' => 'published',
        ]);

        Project::create([
            'name' => 'Mobile Tracker GPS',
            'slug' => 'mobile-tracker-gps',
            'category_id' => $this->categoryMobile->id,
            'short_description' => 'Aplikasi mobile',
            'description' => 'Testing mobile dev',
            'status' => 'published',
        ]);

        $response = $this->get('/projects?category=mobile-app');

        $response->assertStatus(200);
        $response->assertSee('Mobile Tracker GPS');
        $response->assertDontSee('Web Portfolio Pro');
    }

    public function test_can_filter_projects_by_technology_slug(): void
    {
        $project1 = Project::create([
            'name' => 'Laravel Backend Engine',
            'slug' => 'laravel-backend-engine',
            'category_id' => $this->categoryWeb->id,
            'short_description' => 'Engine API',
            'description' => 'Backend Laravel testing',
            'status' => 'published',
        ]);
        $project1->technologies()->attach($this->techLaravel->id);

        $project2 = Project::create([
            'name' => 'Vue Frontend SPA',
            'slug' => 'vue-frontend-spa',
            'category_id' => $this->categoryWeb->id,
            'short_description' => 'Frontend SPA',
            'description' => 'Frontend Vue testing',
            'status' => 'published',
        ]);
        $project2->technologies()->attach($this->techVue->id);

        $response = $this->get('/projects?technology=laravel');

        $response->assertStatus(200);
        $response->assertSee('Laravel Backend Engine');
        $response->assertDontSee('Vue Frontend SPA');
    }

    public function test_can_sort_projects(): void
    {
        $p1 = Project::create([
            'name' => 'Alpha Project',
            'slug' => 'alpha-project',
            'category_id' => $this->categoryWeb->id,
            'short_description' => 'Deskripsi A',
            'description' => 'Deskripsi A lengkap',
            'status' => 'published',
            'project_date' => '2023-01-01',
            'created_at' => now()->subDays(10),
        ]);

        $p2 = Project::create([
            'name' => 'Beta Project',
            'slug' => 'beta-project',
            'category_id' => $this->categoryWeb->id,
            'short_description' => 'Deskripsi B',
            'description' => 'Deskripsi B lengkap',
            'status' => 'published',
            'project_date' => '2024-05-01',
            'created_at' => now()->subDays(5),
        ]);

        $p3 = Project::create([
            'name' => 'Gamma Project',
            'slug' => 'gamma-project',
            'category_id' => $this->categoryWeb->id,
            'short_description' => 'Deskripsi C',
            'description' => 'Deskripsi C lengkap',
            'status' => 'published',
            'project_date' => '2024-11-01',
            'created_at' => now(),
        ]);

        $respAz = $this->get('/projects?sort=az');
        $projectsAz = $respAz->viewData('projects');
        $this->assertEquals('Alpha Project', $projectsAz->first()->name);

        $respTerlama = $this->get('/projects?sort=terlama');
        $projectsTerlama = $respTerlama->viewData('projects');
        $this->assertEquals('Alpha Project', $projectsTerlama->first()->name);

        $respDate = $this->get('/projects?sort=project_date');
        $projectsDate = $respDate->viewData('projects');
        $this->assertEquals('Gamma Project', $projectsDate->first()->name);
    }

    public function test_pagination_preserves_query_string(): void
    {
        for ($i = 1; $i <= 11; $i++) {
            Project::create([
                'name' => "Katalog Toko {$i}",
                'slug' => "katalog-toko-{$i}",
                'category_id' => $this->categoryWeb->id,
                'short_description' => "Ringkasan toko {$i}",
                'description' => "Deskripsi toko {$i}",
                'status' => 'published',
            ]);
        }

        $response = $this->get('/projects?search=Katalog&category=web-development');

        $response->assertStatus(200);
        $response->assertSee('search=Katalog');
        $response->assertSee('category=web-development');
        $response->assertSee('page=2');
    }

    public function test_can_view_project_detail_via_slug(): void
    {
        $project = Project::create([
            'name' => 'Laravel Master Portfolio',
            'slug' => 'laravel-master-portfolio',
            'category_id' => $this->categoryWeb->id,
            'short_description' => 'Ringkasan portfolio',
            'description' => 'Deskripsi lengkap portfolio detail',
            'status' => 'published',
            'project_date' => '2024-06-15',
        ]);
        $project->technologies()->attach($this->techLaravel->id);

        $response = $this->get('/projects/laravel-master-portfolio');

        $response->assertStatus(200);
        $response->assertSee('Laravel Master Portfolio');
        $response->assertSee('Laravel');
        $response->assertSee('Kembali ke Katalog');
    }

    public function test_draft_project_detail_returns_404(): void
    {
        Project::create([
            'name' => 'Rahasia Draft Project',
            'slug' => 'rahasia-draft-project',
            'category_id' => $this->categoryWeb->id,
            'short_description' => 'Draft project',
            'description' => 'Deskripsi draft',
            'status' => 'draft',
        ]);

        $response = $this->get('/projects/rahasia-draft-project');

        $response->assertStatus(404);
    }
}


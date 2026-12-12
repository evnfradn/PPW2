<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\Project;
use App\Models\Skill;
use App\Models\User;
use Database\Seeders\PostRandomSeeder;
use Database\Seeders\PostTableSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ModuleCompletenessTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        Cache::flush();

        $this->admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $this->category = Category::create([
            'name' => 'Web Development',
            'slug' => 'web-development',
        ]);
    }

    public function test_project_soft_delete_moves_to_trash_and_can_be_restored_or_force_deleted(): void
    {
        $thumbPath = UploadedFile::fake()->image('thumb.jpg', 800, 600)->store('projects/thumbnails', 'public');
        $galleryPath = UploadedFile::fake()->image('gal.jpg', 1000, 800)->store('projects/gallery', 'public');

        $project = Project::create([
            'name' => 'Project Soft Delete',
            'slug' => 'project-soft-delete',
            'category_id' => $this->category->id,
            'description' => 'Deskripsi lengkap project soft delete.',
            'status' => 'published',
            'thumbnail' => $thumbPath,
        ]);

        $image = $project->images()->create([
            'image' => $galleryPath,
            'caption' => 'Screenshot',
        ]);

        $this->actingAs($this->admin)
            ->delete("/post/projects/{$project->id}")
            ->assertRedirect('/post/projects');

        $this->assertSoftDeleted('projects', ['id' => $project->id]);
        Storage::disk('public')->assertExists($thumbPath);
        Storage::disk('public')->assertExists($galleryPath);

        $this->actingAs($this->admin)
            ->get('/post/projects/trash')
            ->assertOk()
            ->assertSee('Project Soft Delete');

        $this->actingAs($this->admin)
            ->post("/post/projects/{$project->id}/restore")
            ->assertRedirect('/post/projects/trash');

        $this->assertNotSoftDeleted('projects', ['id' => $project->id]);

        $this->actingAs($this->admin)->delete("/post/projects/{$project->id}");
        $this->actingAs($this->admin)
            ->delete("/post/projects/{$project->id}/force-delete")
            ->assertRedirect('/post/projects/trash');

        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
        $this->assertDatabaseMissing('project_images', ['id' => $image->id]);
        Storage::disk('public')->assertMissing($thumbPath);
        Storage::disk('public')->assertMissing($galleryPath);
    }

    public function test_project_and_post_eloquent_query_scopes_work(): void
    {
        Project::create([
            'name' => 'Scope Published App',
            'slug' => 'scope-published-app',
            'category_id' => $this->category->id,
            'description' => 'Aplikasi scope published.',
            'status' => 'published',
        ]);
        Project::create([
            'name' => 'Scope Draft App',
            'slug' => 'scope-draft-app',
            'category_id' => $this->category->id,
            'description' => 'Aplikasi scope draft.',
            'status' => 'draft',
        ]);

        $this->assertCount(1, Project::published()->get());
        $this->assertCount(1, Project::published()->search('Published')->get());

        Post::create([
            'title' => 'Postingan Terbit Hari Ini',
            'description' => 'Konten terbit hari ini.',
            'status' => 'published',
        ]);
        Post::create([
            'title' => 'Postingan Draft Tersembunyi',
            'description' => 'Konten draft.',
            'status' => 'draft',
        ]);

        $this->assertCount(1, Post::published()->get());
        $this->assertCount(1, Post::published()->today()->search('Terbit')->get());
    }

    public function test_project_observer_populates_defaults_and_clears_featured_cache(): void
    {
        Cache::put('portfolio.featured', collect(['cached']), 1800);

        $project = Project::create([
            'name' => 'Observer Auto Slug Project',
            'category_id' => $this->category->id,
            'description' => 'Testing observer lifecycle.',
            'status' => 'published',
            'is_featured' => true,
        ]);

        $this->assertSame('observer-auto-slug-project', $project->slug);
        $this->assertSame('Observer Auto Slug Project', $project->title);
        $this->assertSame('WEB', $project->icon);
        $this->assertFalse(Cache::has('portfolio.featured'));
    }

    public function test_project_name_min_5_and_thumbnail_dimensions_validation(): void
    {
        $tooSmallThumb = UploadedFile::fake()->image('small.jpg', 200, 150);

        $response = $this->actingAs($this->admin)->post('/post/projects', [
            'name' => 'abc',
            'category_id' => $this->category->id,
            'description' => 'Deskripsi valid lebih dari sepuluh karakter.',
            'status' => 'published',
            'thumbnail' => $tooSmallThumb,
        ]);

        $response->assertSessionHasErrors(['name', 'thumbnail']);
    }

    public function test_dashboard_displays_top_skills_ordered_by_level(): void
    {
        Skill::create(['name' => 'Basic CSS', 'level' => 60]);
        Skill::create(['name' => 'Laravel Master', 'level' => 98]);

        $response = $this->actingAs($this->admin)->get('/post/dashboard');

        $response->assertOk();
        $response->assertSee('Skill Teratas');
        $response->assertSee('Laravel Master');
        $topSkills = $response->viewData('topSkills');
        $this->assertEquals('Laravel Master', $topSkills->first()->name);
    }

    public function test_post_seeders_produce_exact_35_posts_without_duplicating(): void
    {
        $this->seed(PostTableSeeder::class);
        $this->seed(PostRandomSeeder::class);
        $this->assertEquals(35, Post::count());

        $this->seed(PostTableSeeder::class);
        $this->seed(PostRandomSeeder::class);
        $this->assertEquals(35, Post::count());
    }

    public function test_project_detail_renders_gallery_lightbox_viewer(): void
    {
        $galleryPath = UploadedFile::fake()->image('gal.jpg', 1000, 800)->store('projects/gallery', 'public');

        $project = Project::create([
            'name' => 'Project Lightbox Test',
            'slug' => 'project-lightbox-test',
            'category_id' => $this->category->id,
            'description' => 'Testing lightbox galeri.',
            'status' => 'published',
        ]);

        $project->images()->create([
            'image' => $galleryPath,
            'caption' => 'Tampilan Modal',
        ]);

        $response = $this->get('/projects/' . $project->slug);
        $response->assertOk();
        $response->assertSee('galleryLightbox');
        $response->assertSee('Tampilan Modal');
    }

    public function test_profile_photo_upload_creates_resized_variants_and_cleans_up_old(): void
    {
        $photo1 = UploadedFile::fake()->image('avatar1.jpg', 800, 600);

        $response = $this->actingAs($this->admin)->patch('/profile', [
            'name' => 'Admin Updated',
            'email' => $this->admin->email,
            'photo' => $photo1,
        ]);

        $response->assertSessionHasNoErrors()->assertRedirect('/profile');

        $this->admin->refresh();
        $this->assertNotNull($this->admin->photo);
        $this->assertNotNull($this->admin->photo_thumbnail);
        $this->assertNotNull($this->admin->photo_square);

        Storage::disk('public')->assertExists($this->admin->photo);
        Storage::disk('public')->assertExists($this->admin->photo_thumbnail);
        Storage::disk('public')->assertExists($this->admin->photo_square);

        $squareSize = getimagesizefromstring(Storage::disk('public')->get($this->admin->photo_square));
        $thumbSize = getimagesizefromstring(Storage::disk('public')->get($this->admin->photo_thumbnail));
        $this->assertSame(200, $squareSize[0]);
        $this->assertSame(200, $squareSize[1]);
        $this->assertSame(300, $thumbSize[0]);

        $oldPhoto = $this->admin->photo;
        $oldThumb = $this->admin->photo_thumbnail;
        $oldSquare = $this->admin->photo_square;

        $photo2 = UploadedFile::fake()->image('avatar2.png', 600, 600);
        $this->actingAs($this->admin)->patch('/profile', [
            'name' => 'Admin Updated',
            'email' => $this->admin->email,
            'photo' => $photo2,
        ])->assertSessionHasNoErrors();

        $this->admin->refresh();
        Storage::disk('public')->assertMissing($oldPhoto);
        Storage::disk('public')->assertMissing($oldThumb);
        Storage::disk('public')->assertMissing($oldSquare);
        Storage::disk('public')->assertExists($this->admin->photo_square);
    }
}

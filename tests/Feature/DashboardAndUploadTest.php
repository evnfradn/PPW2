<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DashboardAndUploadTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $this->category = Category::create(['name' => 'Web']);
    }

    public function test_guest_cannot_access_dashboard_and_admin_can_see_aggregate_stats(): void
    {
        $this->get('/post/dashboard')->assertRedirect('/login');

        Project::create([
            'title' => 'Project Alpha',
            'category_id' => $this->category->id,
            'description' => 'Deskripsi testing project alpha',
            'tech_stack' => 'Laravel, PHP',
            'status' => 'Selesai',
        ]);

        $response = $this->actingAs($this->admin)->get('/post/dashboard');
        $response->assertOk();
        $response->assertSee('Total Projects');
        $response->assertSee('Project Alpha');
    }

    public function test_upload_thumbnail_and_delete_old_file_on_update(): void
    {
        $thumbnail1 = UploadedFile::fake()->image('thumb1.jpg', 600, 400);

        $response = $this->actingAs($this->admin)->post('/post/projects', [
            'title' => 'Project Upload Testing',
            'category_id' => $this->category->id,
            'description' => 'Testing upload thumbnail project',
            'tech_stack' => 'Laravel, Tailwind',
            'status' => 'Selesai',
            'thumbnail' => $thumbnail1,
        ]);

        $response->assertRedirect('/projects');

        $project = Project::where('title', 'Project Upload Testing')->first();
        $this->assertNotNull($project->thumbnail);
        Storage::disk('public')->assertExists($project->thumbnail);
        $oldPath = $project->thumbnail;

        $thumbnail2 = UploadedFile::fake()->image('thumb2.jpg', 800, 600);
        $this->actingAs($this->admin)->put("/post/projects/{$project->id}", [
            'title' => 'Project Upload Testing (Updated)',
            'category_id' => $this->category->id,
            'description' => 'Testing update thumbnail project',
            'tech_stack' => 'Laravel, Tailwind',
            'status' => 'Selesai',
            'thumbnail' => $thumbnail2,
        ]);

        $project->refresh();
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($project->thumbnail);
    }

    public function test_multiple_gallery_upload_and_dimension_validation(): void
    {
        $project = Project::create([
            'title' => 'Project Gallery',
            'category_id' => $this->category->id,
            'description' => 'Testing multiple gallery upload',
            'tech_stack' => 'Laravel',
            'status' => 'Selesai',
        ]);

        $invalidImage = UploadedFile::fake()->image('small.jpg', 500, 500);
        $responseInvalid = $this->actingAs($this->admin)->post("/post/projects/{$project->id}/gallery", [
            'images' => [$invalidImage],
        ]);
        $responseInvalid->assertSessionHasErrors('images.0');

        $validImage1 = UploadedFile::fake()->image('gallery1.jpg', 1000, 800);
        $validImage2 = UploadedFile::fake()->image('gallery2.jpg', 1200, 900);

        $responseValid = $this->actingAs($this->admin)->post("/post/projects/{$project->id}/gallery", [
            'images' => [$validImage1, $validImage2],
            'caption' => 'Screenshot Modul',
        ]);

        $responseValid->assertSessionHasNoErrors();
        $this->assertEquals(2, $project->images()->count());
    }

    public function test_destroy_project_removes_thumbnail_and_gallery_files_from_storage(): void
    {
        $thumb = UploadedFile::fake()->image('thumb.jpg', 800, 600);
        $gallery = UploadedFile::fake()->image('gallery.jpg', 1000, 800);

        $thumbPath = $thumb->store('projects/thumbnails', 'public');
        $galleryPath = $gallery->store('projects/gallery', 'public');

        $project = Project::create([
            'title' => 'Project To Delete',
            'category_id' => $this->category->id,
            'description' => 'Testing cascade delete files',
            'tech_stack' => 'Laravel',
            'status' => 'Selesai',
            'thumbnail' => $thumbPath,
        ]);

        $image = $project->images()->create([
            'image' => $galleryPath,
            'caption' => 'To be deleted',
        ]);

        Storage::disk('public')->assertExists($thumbPath);
        Storage::disk('public')->assertExists($galleryPath);

        $this->actingAs($this->admin)->delete("/post/projects/{$project->id}");
        $this->assertSoftDeleted('projects', ['id' => $project->id]);
        Storage::disk('public')->assertExists($thumbPath);
        Storage::disk('public')->assertExists($galleryPath);

        $this->actingAs($this->admin)->delete("/post/projects/{$project->id}/force-delete");

        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
        $this->assertDatabaseMissing('project_images', ['id' => $image->id]);
        Storage::disk('public')->assertMissing($thumbPath);
        Storage::disk('public')->assertMissing($galleryPath);
    }
}

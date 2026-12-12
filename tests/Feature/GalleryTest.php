<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GalleryTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function galleryPost(array $overrides = []): Post
    {
        return Post::create(array_merge([
            'title' => 'Foto Uji',
            'description' => 'Deskripsi foto uji.',
            'status' => 'published',
            'picture' => 'uji.jpg',
        ], $overrides));
    }

    public function test_guest_can_view_gallery_and_sees_only_posts_with_picture(): void
    {
        $this->galleryPost(['title' => 'Foto Bergambar']);
        Post::create(['title' => 'Post Teks Saja', 'description' => 'Tanpa foto.', 'status' => 'published']);

        $this->get('/gallery')
            ->assertOk()
            ->assertSee('Foto Bergambar')
            ->assertDontSee('Post Teks Saja')
            ->assertSee('galleryLightbox')
            ->assertDontSee('Tambah Foto');
    }

    public function test_gallery_image_url_points_to_public_storage_folder(): void
    {
        $this->galleryPost(['picture' => 'abc123.jpg']);

        $this->get('/gallery')->assertSee('/storage/posts_image/abc123.jpg', false);
    }

    public function test_empty_gallery_shows_empty_state(): void
    {
        $this->get('/gallery')
            ->assertOk()
            ->assertSee('Belum ada foto di gallery.');
    }

    public function test_gallery_shows_30_items_per_page(): void
    {
        foreach (range(1, 31) as $i) {
            $this->galleryPost(['title' => "Foto nomor {$i}", 'picture' => "f{$i}.jpg"]);
        }

        $this->get('/gallery')->assertOk()->assertViewHas('galleries', fn ($g) => $g->count() === 30 && $g->total() === 31);
    }

    public function test_gallery_menu_item_is_in_navbar(): void
    {
        $this->get('/')->assertSee(route('gallery.index'), false);
    }

    public function test_guest_cannot_open_manage_pages_or_post_or_delete(): void
    {
        $post = $this->galleryPost();

        $this->get('/gallery/create')->assertRedirect('/login');
        $this->post('/gallery', [])->assertRedirect('/login');
        $this->get("/gallery/{$post->id}/edit")->assertRedirect('/login');
        $this->put("/gallery/{$post->id}", [])->assertRedirect('/login');
        $this->delete("/gallery/{$post->id}")->assertRedirect('/login');

        $this->assertDatabaseHas('posts', ['id' => $post->id]);
    }

    public function test_regular_user_is_forbidden_from_managing_gallery(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $post = $this->galleryPost();

        $this->actingAs($user)->get('/gallery/create')->assertForbidden();
        $this->actingAs($user)->delete("/gallery/{$post->id}")->assertForbidden();

        $this->assertDatabaseHas('posts', ['id' => $post->id]);
    }

    public function test_admin_sees_add_edit_and_delete_controls(): void
    {
        $this->galleryPost();

        $this->actingAs($this->admin())->get('/gallery')
            ->assertOk()
            ->assertSee('Tambah Foto')
            ->assertSee('Edit')
            ->assertSee('Hapus');
    }

    public function test_admin_can_upload_photo_and_it_lands_on_public_disk(): void
    {
        Storage::fake('public');

        $response = $this->actingAs($this->admin())->post('/gallery', [
            'title' => 'Foto Baru',
            'description' => 'Deskripsi foto baru.',
            'picture' => UploadedFile::fake()->image('asli.jpg', 800, 600),
        ]);

        $response->assertRedirect(route('gallery.index'))->assertSessionHas('success');

        $post = Post::where('title', 'Foto Baru')->firstOrFail();
        $this->assertNotEmpty($post->picture);
        $this->assertSame('published', $post->status);
        Storage::disk('public')->assertExists('posts_image/' . $post->picture);
    }

    public function test_store_requires_title_description_and_a_real_image(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)->post('/gallery', [])
            ->assertSessionHasErrors(['title', 'description', 'picture']);

        $this->actingAs($admin)->post('/gallery', [
            'title' => 'Bukan Gambar',
            'description' => 'Berkas teks.',
            'picture' => UploadedFile::fake()->create('catatan.pdf', 50, 'application/pdf'),
        ])->assertSessionHasErrors('picture');

        $this->assertDatabaseCount('posts', 0);
    }

    public function test_store_rejects_picture_over_2mb(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())->post('/gallery', [
            'title' => 'Terlalu Besar',
            'description' => 'Foto besar.',
            'picture' => UploadedFile::fake()->image('besar.jpg', 800, 600)->size(2500),
        ])->assertSessionHasErrors('picture');
    }

    public function test_admin_can_edit_text_and_keep_the_old_photo(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('posts_image/lama.jpg', 'isi-lama');
        $post = $this->galleryPost(['picture' => 'lama.jpg']);

        $this->actingAs($this->admin())->put("/gallery/{$post->id}", [
            'title' => 'Judul Diubah',
            'description' => 'Deskripsi diubah.',
        ])->assertRedirect(route('gallery.index'));

        $post->refresh();
        $this->assertSame('Judul Diubah', $post->title);
        $this->assertSame('lama.jpg', $post->picture);
        Storage::disk('public')->assertExists('posts_image/lama.jpg');
    }

    public function test_replacing_photo_stores_the_new_file_and_deletes_the_old_one(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('posts_image/lama.jpg', 'isi-lama');
        $post = $this->galleryPost(['picture' => 'lama.jpg']);

        $this->actingAs($this->admin())->put("/gallery/{$post->id}", [
            'title' => $post->title,
            'description' => $post->description,
            'picture' => UploadedFile::fake()->image('baru.jpg', 800, 600),
        ])->assertRedirect(route('gallery.index'));

        $post->refresh();
        $this->assertNotSame('lama.jpg', $post->picture);
        Storage::disk('public')->assertExists('posts_image/' . $post->picture);
        Storage::disk('public')->assertMissing('posts_image/lama.jpg');
    }

    public function test_edit_form_shows_current_photo(): void
    {
        $post = $this->galleryPost(['picture' => 'sekarang.jpg']);

        $this->actingAs($this->admin())->get("/gallery/{$post->id}/edit")
            ->assertOk()
            ->assertSee('/storage/posts_image/sekarang.jpg', false);
    }

    public function test_admin_can_delete_photo_row_and_file(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('posts_image/hapus.jpg', 'isi');
        $post = $this->galleryPost(['picture' => 'hapus.jpg']);

        $this->actingAs($this->admin())->delete("/gallery/{$post->id}")
            ->assertRedirect(route('gallery.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
        Storage::disk('public')->assertMissing('posts_image/hapus.jpg');
    }

    public function test_text_only_posts_cannot_be_edited_or_deleted_through_gallery_urls(): void
    {
        $text = Post::create(['title' => 'Post Teks', 'description' => 'Tanpa foto.', 'status' => 'published']);
        $admin = $this->admin();

        $this->actingAs($admin)->get("/gallery/{$text->id}/edit")->assertNotFound();
        $this->actingAs($admin)->put("/gallery/{$text->id}", ['title' => 'x', 'description' => 'y'])->assertNotFound();
        $this->actingAs($admin)->delete("/gallery/{$text->id}")->assertNotFound();

        $this->assertDatabaseHas('posts', ['id' => $text->id, 'title' => 'Post Teks']);
    }

    public function test_gallery_photo_also_appears_in_post_listing_page(): void
    {
        $this->galleryPost(['title' => 'Foto Muncul Di Post']);

        $this->get('/post')->assertOk()->assertSee('Foto Muncul Di Post');
    }
}

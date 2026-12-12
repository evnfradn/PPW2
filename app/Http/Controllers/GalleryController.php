<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GalleryController extends Controller
{
    private const DIRECTORY = 'posts_image';

    public function index(): View
    {
        $galleries = Post::published()
            ->withPicture()
            ->orderBy('created_at', 'desc')
            ->orderByDesc('id')
            ->paginate(30);

        return view('gallery.index', compact('galleries'));
    }

    public function create(): View
    {
        return view('gallery.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules(pictureRequired: true), $this->messages());

        Post::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'status' => 'published',
            'picture' => $this->storePicture($request->file('picture')),
        ]);

        return redirect()->route('gallery.index')->with('success', 'Foto berhasil ditambahkan ke gallery.');
    }

    public function edit(Post $gallery): View
    {
        $this->ensureGalleryItem($gallery);

        return view('gallery.edit', compact('gallery'));
    }

    public function update(Request $request, Post $gallery): RedirectResponse
    {
        $this->ensureGalleryItem($gallery);

        $validated = $request->validate($this->rules(pictureRequired: false), $this->messages());

        $gallery->title = $validated['title'];
        $gallery->description = $validated['description'];

        if ($request->hasFile('picture')) {
            $oldPicture = $gallery->picture;
            $gallery->picture = $this->storePicture($request->file('picture'));
            $this->deletePicture($oldPicture);
        }

        $gallery->save();

        return redirect()->route('gallery.index')->with('success', 'Foto berhasil diperbarui.');
    }

    public function destroy(Post $gallery): RedirectResponse
    {
        $this->ensureGalleryItem($gallery);

        $this->deletePicture($gallery->picture);
        $gallery->forceDelete();

        return redirect()->route('gallery.index')->with('success', 'Foto berhasil dihapus dari gallery.');
    }

    private function ensureGalleryItem(Post $post): void
    {
        abort_if(blank($post->picture), 404);
    }

    private function rules(bool $pictureRequired): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'picture' => ($pictureRequired ? 'required' : 'nullable') . '|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    private function messages(): array
    {
        return [
            'title.required' => 'Judul foto wajib diisi.',
            'description.required' => 'Deskripsi foto wajib diisi.',
            'picture.required' => 'Pilih foto yang akan diunggah.',
            'picture.image' => 'Berkas harus berupa gambar.',
            'picture.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
            'picture.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }

    private function storePicture(UploadedFile $file): string
    {
        $filename = uniqid() . time() . '.' . $file->extension();
        $file->storeAs(self::DIRECTORY, $filename, 'public');

        return $filename;
    }

    private function deletePicture(?string $filename): void
    {
        if (blank($filename)) {
            return;
        }

        $path = self::DIRECTORY . '/' . $filename;

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectGalleryController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $request->validate([
            'images' => 'required|array|max:10',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:4096|dimensions:min_width=800',
        ], [
            'images.required' => 'Pilih minimal satu gambar untuk diunggah.',
            'images.max' => 'Maksimal 10 gambar sekaligus dalam satu kali unggah.',
            'images.*.dimensions' => 'Gambar gallery harus memiliki lebar minimal 800 pixel.',
        ]);

        $currentCount = $project->images()->count();
        $incomingCount = count($request->file('images'));
        if ($currentCount + $incomingCount > 10) {
            return back()->withErrors(['images' => "Project ini sudah memiliki {$currentCount} gambar. Maksimal total gallery adalah 10 gambar per project."]);
        }

        foreach ($request->file('images') as $index => $file) {
            $path = $file->store('projects/gallery', 'public');
            $project->images()->create([
                'image' => $path,
                'caption' => $request->input('caption'),
                'sort_order' => $currentCount + $index + 1,
            ]);
        }

        return back()->with('success', 'Gambar gallery berhasil diunggah.');
    }

    public function update(Request $request, Project $project, ProjectImage $image)
    {
        abort_if($image->project_id !== $project->id, 404);

        $request->validate([
            'caption' => 'nullable|string|max:255',
        ]);

        $image->update([
            'caption' => $request->input('caption'),
        ]);

        return back()->with('success', 'Caption gambar berhasil diperbarui.');
    }

    public function destroy(Project $project, ProjectImage $image)
    {
        abort_if($image->project_id !== $project->id, 404);

        if ($image->image && Storage::disk('public')->exists($image->image)) {
            Storage::disk('public')->delete($image->image);
        }

        $image->delete();

        return back()->with('success', 'Gambar gallery berhasil dihapus.');
    }
}

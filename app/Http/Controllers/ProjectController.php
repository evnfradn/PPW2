<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Project::with(['category', 'technologies', 'images'])
            ->when($request->search, fn ($q, $s) => $q->search($s))
            ->when($request->status, fn ($q, $st) =>
                $q->where('status', $st)
            );

        $projects = $query->latest()->paginate(10)->withQueryString();
        $trashedCount = Project::onlyTrashed()->count();

        return view('projects.index', compact('projects', 'trashedCount'));
    }

    public function create()
    {
        return view('projects.create', [
            'categories' => Category::orderBy('name')->get(),
            'technologies' => Technology::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required_without:title|nullable|string|min:5|max:255|unique:projects,name',
            'title' => 'required_without:name|nullable|string|min:5|max:255',
            'category_id' => 'required|exists:categories,id',
            'short_description' => 'nullable|string|max:255',
            'description' => 'required|string|min:10',
            'status' => 'required|in:draft,published,Selesai,Dalam Pengembangan',
            'project_date' => 'nullable|date',
            'is_featured' => 'nullable|boolean',
            'project_url' => 'nullable|url|max:255',
            'repository_url' => 'nullable|url|max:255',
            'github_url' => 'nullable|string|max:255',
            'icon' => 'nullable|string|max:20',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048|dimensions:min_width=400,min_height=300',
            'technologies' => 'nullable|array',
            'technologies.*' => 'exists:technologies,id',
            'tech_stack' => 'nullable|string|max:255',
        ], [
            'name.min' => 'Nama project minimal 5 karakter.',
            'title.min' => 'Judul project minimal 5 karakter.',
            'category_id.required' => 'Pilih kategori project.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'description.required' => 'Deskripsi project wajib diisi.',
            'thumbnail.image' => 'File thumbnail harus berupa file gambar.',
            'thumbnail.max' => 'Ukuran thumbnail maksimal 2048 KB (2 MB).',
            'thumbnail.dimensions' => 'Dimensi thumbnail minimal lebar 400px dan tinggi 300px.',
        ]);

        $name = $validated['name'] ?? $validated['title'] ?? 'Proyek Tanpa Judul';
        $validated['name'] = $name;
        $validated['title'] = $validated['title'] ?? $name;
        $validated['slug'] = Str::slug($name);

        $originalSlug = $validated['slug'];
        $count = 1;
        while (Project::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = "{$originalSlug}-{$count}";
            $count++;
        }

        if (empty($validated['icon'])) {
            $validated['icon'] = 'WEB';
        }

        if (empty($validated['short_description'])) {
            $validated['short_description'] = Str::limit(strip_tags($validated['description']), 120);
        }

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('projects/thumbnails', 'public');
        }

        $cat = Category::find($validated['category_id']);
        if ($cat) {
            $validated['category'] = $cat->name;
        }

        $technologyIds = $validated['technologies'] ?? [];
        unset($validated['technologies']);
        $validated['is_featured'] = $request->boolean('is_featured');

        $project = Project::create($validated);

        if (!empty($technologyIds)) {
            $project->technologies()->attach($technologyIds);
        }

        Cache::forget('portfolio.featured');

        return redirect()->route('projects')->with('success', 'Project baru berhasil ditambahkan.');
    }

    public function show(Project $project)
    {
        $project->load(['category', 'technologies', 'images']);
        return view('projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        $project->load(['images', 'technologies']);
        $categories = Category::orderBy('name')->get();
        $technologies = Technology::orderBy('name')->get();
        return view('projects.edit', compact('project', 'categories', 'technologies'));
    }

    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'name' => 'required_without:title|nullable|string|min:5|max:255|unique:projects,name,' . $project->id,
            'title' => 'required_without:name|nullable|string|min:5|max:255',
            'category_id' => 'required|exists:categories,id',
            'short_description' => 'nullable|string|max:255',
            'description' => 'required|string|min:10',
            'status' => 'required|in:draft,published,Selesai,Dalam Pengembangan',
            'project_date' => 'nullable|date',
            'is_featured' => 'nullable|boolean',
            'project_url' => 'nullable|url|max:255',
            'repository_url' => 'nullable|url|max:255',
            'github_url' => 'nullable|string|max:255',
            'icon' => 'nullable|string|max:20',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048|dimensions:min_width=400,min_height=300',
            'technologies' => 'nullable|array',
            'technologies.*' => 'exists:technologies,id',
            'tech_stack' => 'nullable|string|max:255',
        ]);

        $name = $validated['name'] ?? $validated['title'] ?? $project->name ?? $project->title;
        $validated['name'] = $name;
        $validated['title'] = $validated['title'] ?? $name;

        if (empty($project->slug) || ($project->name !== $name)) {
            $newSlug = Str::slug($name);
            $slugBase = $newSlug;
            $count = 1;
            while (Project::where('slug', $newSlug)->where('id', '!=', $project->id)->exists()) {
                $newSlug = "{$slugBase}-{$count}";
                $count++;
            }
            $validated['slug'] = $newSlug;
        }

        if (empty($validated['short_description'])) {
            $validated['short_description'] = Str::limit(strip_tags($validated['description']), 120);
        }

        if ($request->hasFile('thumbnail')) {
            if ($project->thumbnail && Storage::disk('public')->exists($project->thumbnail)) {
                Storage::disk('public')->delete($project->thumbnail);
            }
            $validated['thumbnail'] = $request->file('thumbnail')->store('projects/thumbnails', 'public');
        }

        $cat = Category::find($validated['category_id']);
        if ($cat) {
            $validated['category'] = $cat->name;
        }

        $technologyIds = $validated['technologies'] ?? [];
        unset($validated['technologies']);
        $validated['is_featured'] = $request->boolean('is_featured');

        $project->update($validated);
        $project->technologies()->sync($technologyIds);

        Cache::forget('portfolio.featured');

        return redirect()->route('projects.admin.show', $project->id)->with('success', 'Project berhasil diperbarui.');
    }

    public function destroy(Project $project)
    {
        $project->delete();

        Cache::forget('portfolio.featured');

        return redirect()->route('projects.admin.index')->with('success', 'Project dipindahkan ke Trash.');
    }

    public function trash()
    {
        $projects = Project::onlyTrashed()->with('category')->latest('deleted_at')->paginate(10);

        return view('projects.trash', compact('projects'));
    }

    public function restore(string $id)
    {
        $project = Project::onlyTrashed()->findOrFail($id);
        $project->restore();

        Cache::forget('portfolio.featured');

        return redirect()->route('projects.trash')->with('success', 'Project berhasil dipulihkan dari Trash.');
    }

    public function forceDelete(string $id)
    {
        $project = Project::withTrashed()->with('images')->findOrFail($id);

        if ($project->thumbnail && Storage::disk('public')->exists($project->thumbnail)) {
            Storage::disk('public')->delete($project->thumbnail);
        }

        foreach ($project->images as $image) {
            if ($image->image && Storage::disk('public')->exists($image->image)) {
                Storage::disk('public')->delete($image->image);
            }
        }

        $project->technologies()->detach();
        $project->forceDelete();

        Cache::forget('portfolio.featured');

        return redirect()->route('projects.trash')->with('success', 'Project dan seluruh berkas berhasil dihapus permanen.');
    }
}

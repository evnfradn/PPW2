<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('projects')->orderBy('name')->get();

        return view('post.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        Category::create($validated);

        Cache::forget('portfolio.categories');
        Cache::forget('portfolio.featured');

        return redirect()->route('post.categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name,' . $category->id,
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $category->update($validated);

        Cache::forget('portfolio.categories');
        Cache::forget('portfolio.featured');

        return redirect()->route('post.categories.index')->with('success', 'Kategori diperbarui.');
    }

    public function destroy(Category $category)
    {
        $category->delete();

        Cache::forget('portfolio.categories');
        Cache::forget('portfolio.featured');

        return redirect()->route('post.categories.index')->with('success', 'Kategori berhasil dihapus.');
    }
}

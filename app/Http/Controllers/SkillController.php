<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SkillController extends Controller
{
    public function index()
    {
        $skills = Skill::orderBy('name')->get();

        return view('post.skills.index', compact('skills'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:skills,name',
            'level' => 'required|integer|min:1|max:100',
        ]);

        Skill::create($validated);

        Cache::forget('portfolio.skills');

        return redirect()->route('post.skills.index')->with('success', 'Skill berhasil ditambahkan.');
    }

    public function update(Request $request, Skill $skill)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:skills,name,' . $skill->id,
            'level' => 'required|integer|min:1|max:100',
        ]);

        $skill->update($validated);

        Cache::forget('portfolio.skills');

        return redirect()->route('post.skills.index')->with('success', 'Skill berhasil diperbarui.');
    }

    public function destroy(Skill $skill)
    {
        $skill->delete();

        Cache::forget('portfolio.skills');

        return redirect()->route('post.skills.index')->with('success', 'Skill berhasil dihapus.');
    }
}

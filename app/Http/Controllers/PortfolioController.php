<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PortfolioController extends Controller
{
    public function home()
    {
        $featured = Cache::remember('portfolio.featured', 1800, fn () =>
            Project::with('category')
                ->published()
                ->where('is_featured', true)
                ->latest()
                ->take(6)
                ->get()
        );

        $skills = Cache::remember('portfolio.skills', 3600, fn () =>
            Skill::orderBy('name')->get()
        );

        return view('home', compact('featured', 'skills'));
    }

    public function about()
    {
        $experiences = Cache::remember('portfolio.experiences', 3600, fn () =>
            Experience::orderBy('sort_order')->orderByDesc('id')->get()
        );

        $skills = Cache::remember('portfolio.skills', 3600, fn () =>
            Skill::orderBy('name')->get()
        );

        return view('about', compact('experiences', 'skills'));
    }

    public function education()
    {
        $educations = Cache::remember('portfolio.educations', 3600, fn () =>
            Education::orderBy('sort_order')->orderByDesc('id')->get()
        );

        return view('education', compact('educations'));
    }

    public function projects(Request $request)
    {
        $query = Project::with(['category', 'technologies', 'images'])
            ->published()
            ->when($request->search, fn ($q, $s) => $q->search($s))
            ->when($request->category, fn ($q, $c) =>
                $q->whereHas('category', fn ($w) => $w->where('slug', $c))
            )
            ->when($request->technology, fn ($q, $t) =>
                $q->whereHas('technologies', fn ($w) => $w->where('slug', $t))
            );

        switch ($request->query('sort')) {
            case 'terlama':
                $query->oldest();
                break;
            case 'az':
                $query->orderBy('name');
                break;
            case 'project_date':
                $query->orderBy('project_date', 'desc');
                break;
            default:
                $query->latest();
        }

        $projects = $query->paginate(9)->withQueryString();
        $categories = Cache::remember('portfolio.categories', 3600, fn () =>
            Category::orderBy('name')->get()
        );
        $technologies = Technology::orderBy('name')->get();

        return view('projects', compact('projects', 'categories', 'technologies'));
    }

    public function show(Project $project)
    {
        abort_if($project->status !== 'published', 404);
        $project->load(['category', 'technologies', 'images']);
        return view('portofolio.project', compact('project'));
    }
}

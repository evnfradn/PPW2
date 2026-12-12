<?php

namespace App\Observers;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class ProjectObserver
{
    public function saving(Project $project): void
    {
        if (empty($project->title) && ! empty($project->name)) {
            $project->title = $project->name;
        }
        if (empty($project->name) && ! empty($project->title)) {
            $project->name = $project->title;
        }
        if (empty($project->slug) && ! empty($project->name)) {
            $baseSlug = Str::slug($project->name);
            $slug = $baseSlug;
            $counter = 1;
            while (Project::withTrashed()->where('slug', $slug)->where('id', '!=', $project->id ?? 0)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }
            $project->slug = $slug;
        }
        if (empty($project->category) && ! empty($project->category_id)) {
            $cat = Category::find($project->category_id);
            if ($cat) {
                $project->category = $cat->name;
            }
        }
        if (empty($project->tech_stack)) {
            $project->tech_stack = 'Laravel';
        }
        if (empty($project->icon)) {
            $project->icon = 'WEB';
        }
    }

    public function created(Project $project): void
    {
        Cache::forget('portfolio.featured');
    }

    public function updated(Project $project): void
    {
        Cache::forget('portfolio.featured');
    }

    public function deleted(Project $project): void
    {
        Cache::forget('portfolio.featured');
    }

    public function restored(Project $project): void
    {
        Cache::forget('portfolio.featured');
    }

    public function forceDeleted(Project $project): void
    {
        Cache::forget('portfolio.featured');
    }
}

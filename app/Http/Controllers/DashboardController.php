<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public static function cacheKeys(): array
    {
        return [
            'portfolio.featured' => 'Project Unggulan (Home)',
            'portfolio.skills' => 'Daftar Skills (Home & About)',
            'portfolio.categories' => 'Kategori Dropdown (Projects)',
            'portfolio.experiences' => 'Experiences (About)',
            'portfolio.educations' => 'Educations (Education)',
        ];
    }

    public function index()
    {
        $cacheStatuses = collect(self::cacheKeys())->map(fn ($label, $key) => [
            'key' => $key,
            'label' => $label,
            'cached' => Cache::has($key),
        ])->values();

        return view('posts.dashboard', [
            'totalProjects' => Project::count(),
            'totalCategories' => Category::count(),
            'totalTechnologies' => Technology::count(),
            'totalSkills' => Skill::count(),
            'totalExperiences' => Experience::count(),
            'totalEducations' => Education::count(),
            'totalPublished' => Project::whereIn('status', ['published', 'Selesai'])->count(),
            'totalDraft' => Project::whereNotIn('status', ['published', 'Selesai'])->count(),
            'totalContacts' => Contact::count(),
            'unreadContacts' => Contact::where('is_read', false)->count(),
            'categoriesWithCount' => Category::withCount('projects')->get(),
            'topSkills' => Skill::orderByDesc('level')->orderBy('name')->take(5)->get(),
            'latestProjects' => Project::with('category')->latest()->take(5)->get(),
            'cacheStatuses' => $cacheStatuses,
            'pendingJobs' => DB::table('jobs')->count(),
            'failedJobs' => DB::table('failed_jobs')->count(),
            'failedJobsList' => DB::table('failed_jobs')->orderByDesc('failed_at')->take(5)->get(),
        ]);
    }

    public function clearCache(Request $request)
    {
        $keys = array_keys(self::cacheKeys());
        $requestedKey = $request->input('key');

        if ($requestedKey && in_array($requestedKey, $keys, true)) {
            Cache::forget($requestedKey);

            return back()->with('success', "Cache '{$requestedKey}' berhasil dibersihkan.");
        }

        foreach ($keys as $key) {
            Cache::forget($key);
        }

        return back()->with('success', 'Seluruh cache portofolio berhasil dibersihkan.');
    }

    public function retryFailedJobs()
    {
        Artisan::call('queue:retry', ['id' => ['all']]);

        return back()->with('success', 'Seluruh failed job dikembalikan ke antrean.');
    }

    public function flushFailedJobs()
    {
        Artisan::call('queue:flush');

        return back()->with('success', 'Seluruh catatan failed job berhasil dihapus.');
    }
}

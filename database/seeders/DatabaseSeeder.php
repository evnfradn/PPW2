<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // User
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'User Biasa',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ]
        );

        // Kategori
        $web = Category::updateOrCreate(['slug' => 'web'], ['name' => 'Web']);
        $mobile = Category::updateOrCreate(['slug' => 'mobile'], ['name' => 'Mobile']);
        $uiux = Category::updateOrCreate(['slug' => 'ui-ux'], ['name' => 'UI/UX']);

        // Teknologi
        Technology::updateOrCreate(['slug' => 'laravel-12'], ['name' => 'Laravel 12']);
        Technology::updateOrCreate(['slug' => 'tailwind-css'], ['name' => 'Tailwind CSS']);
        Technology::updateOrCreate(['slug' => 'php-8-2'], ['name' => 'PHP 8.2']);
        Technology::updateOrCreate(['slug' => 'mysql'], ['name' => 'MySQL']);

        // Skill
        Skill::firstOrCreate(['name' => 'PHP Backend', 'level' => 90]);
        Skill::firstOrCreate(['name' => 'Laravel Framework', 'level' => 85]);
        Skill::firstOrCreate(['name' => 'Blade Templating', 'level' => 95]);

        // Seeder lain
        $this->call([
            ProjectSeeder::class,
            SearchFilterSortingSeeder::class,
            PostTableSeeder::class,
            PostRandomSeeder::class,
            CacheAndQueueSeeder::class,
        ]);

        Project::whereNull('category_id')->update(['category_id' => $web->id]);
    }
}

<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProjectFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->sentence(3);

        return [
            'category_id' => Category::factory(),
            'name' => $name,
            'title' => fn (array $attributes): string => $attributes['name'],
            'slug' => fn (array $attributes): string => Str::slug($attributes['name']),
            'short_description' => fake()->sentence(),
            'description' => fake()->paragraphs(3, true),
            'tech_stack' => 'Laravel',
            'status' => 'published',
            'is_featured' => false,
        ];
    }
}

<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FactoryContractTest extends TestCase
{
    use RefreshDatabase;

    public function test_project_factory_populates_required_columns_and_derives_slug_from_overridden_name(): void
    {
        $draft = Project::factory()->make(['name' => 'Project Detail Uji']);

        $this->assertSame('Project Detail Uji', $draft->title);
        $this->assertSame('project-detail-uji', $draft->slug);
        $this->assertNotEmpty($draft->tech_stack);

        $savedWithoutEvents = Project::withoutEvents(function (): Project {
            return Project::factory()->create(['name' => 'Tanpa Event Uji']);
        });

        $this->assertSame('Tanpa Event Uji', $savedWithoutEvents->title);
        $this->assertSame('tanpa-event-uji', $savedWithoutEvents->slug);
        $this->assertNotEmpty($savedWithoutEvents->tech_stack);
    }

    public function test_category_factory_derives_slug_from_overridden_name(): void
    {
        $category = Category::factory()->make(['name' => 'Web Lanjutan']);

        $this->assertSame('web-lanjutan', $category->slug);
    }
}

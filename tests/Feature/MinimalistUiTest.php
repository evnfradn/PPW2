<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MinimalistUiTest extends TestCase
{
    use RefreshDatabase;

    public function test_app_css_uses_warm_editorial_tokens_without_gradients_or_hard_shadows(): void
    {
        $css = file_get_contents(resource_path('css/app.css'));

        $this->assertStringContainsString('--bg-primary: #F9F9F9;', $css);
        $this->assertStringContainsString('--bg-card: #F3F3F1;', $css);
        $this->assertStringContainsString('--text-primary: #18181B;', $css);
        $this->assertStringContainsString('--accent-primary: #1D4ED8;', $css);
        $this->assertStringContainsString(':focus-visible', $css);

        $this->assertDoesNotMatchRegularExpression('/#FFFFCC|#F7F7B8|#F0F0AA|#1A1A00/i', $css);
        $this->assertDoesNotMatchRegularExpression('/linear-gradient|radial-gradient/i', $css);
        $this->assertDoesNotMatchRegularExpression('/box-shadow:\s*[468]px\s+[468]px\s+0px/i', $css);
    }

    public function test_public_and_admin_views_do_not_leak_neobrutalist_colors_shadows_or_gradients(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $publicRoutes = ['/', '/about', '/education', '/projects', '/gallery', '/contact', '/post', '/login'];
        foreach ($publicRoutes as $uri) {
            $response = $this->get($uri);
            $response->assertOk();
            $this->assertCleanEditorialMarkup($response->getContent(), $uri);
        }

        $authRoutes = [
            '/post/dashboard',
            '/post/projects',
            '/post/projects/create',
            '/post/projects/trash',
            '/post/contacts',
            '/gallery/create',
            '/post/profile-saya',
            '/profile',
            '/post/categories',
            '/post/skills',
            '/post/experiences',
            '/post/educations',
        ];

        foreach ($authRoutes as $uri) {
            $response = $this->actingAs($admin)->get($uri);
            $response->assertOk();
            $this->assertCleanEditorialMarkup($response->getContent(), $uri);
        }
    }

    private function assertCleanEditorialMarkup(string $html, string $uri): void
    {
        $this->assertDoesNotMatchRegularExpression(
            '/#FFFFCC|#F7F7B8|#F0F0AA|#1A1A00|#818cf8|#38bdf8|#34d399/i',
            $html,
            "Found legacy color on {$uri}"
        );
        $this->assertDoesNotMatchRegularExpression(
            '/box-shadow:\s*[23468]px\s+[23468]px\s+0px/i',
            $html,
            "Found legacy hard offset box-shadow on {$uri}"
        );
        $this->assertDoesNotMatchRegularExpression(
            '/linear-gradient|radial-gradient/i',
            $html,
            "Found CSS gradient on {$uri}"
        );
        $this->assertStringNotContainsString(
            'outline: none',
            $html,
            "Found outline: none inline style on {$uri}"
        );
    }
}

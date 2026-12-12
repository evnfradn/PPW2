<?php

namespace Tests\Feature;

use App\Jobs\SendContactNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->clearContactLimiter();
    }

    protected function clearContactLimiter(): void
    {
        RateLimiter::clear(md5('contact127.0.0.1'));
    }

    public function test_valid_contact_is_saved_and_job_is_dispatched(): void
    {
        Queue::fake();

        $this->post('/contact', [
            'name' => 'Pengunjung Uji',
            'email' => 'uji@example.com',
            'message' => 'Halo, ini pesan uji dari Feature Test.',
        ])->assertRedirect();

        $this->assertDatabaseHas('contacts', [
            'name' => 'Pengunjung Uji',
            'email' => 'uji@example.com',
        ]);

        Queue::assertPushed(SendContactNotification::class, function (SendContactNotification $job): bool {
            return $job->contact->email === 'uji@example.com';
        });
    }

    public function test_invalid_contact_is_rejected(): void
    {
        $this->post('/contact', [
            'name' => '',
            'email' => 'bukan-email',
        ])->assertSessionHasErrors(['name', 'email', 'message']);

        $this->assertDatabaseCount('contacts', 0);
    }

    public function test_contact_rate_limiter_reset_clears_ip_throttle(): void
    {
        Queue::fake();

        $payload = [
            'name' => 'Pengunjung Uji',
            'email' => 'uji@example.com',
            'message' => 'Halo, ini pesan uji throttle.',
        ];

        for ($i = 0; $i < 3; $i++) {
            $this->post('/contact', $payload)->assertRedirect();
        }

        $this->post('/contact', $payload)->assertStatus(429);

        $this->clearContactLimiter();

        $this->post('/contact', $payload)->assertRedirect();
    }
}

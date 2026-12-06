<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.admin.username' => 'boss', 'services.admin.password' => Hash::make('correct-horse-battery')]);
    }

    public function test_hashed_password_logs_in_and_admin_pages_are_not_indexable(): void
    {
        $this->post('/admin/login', ['username' => 'boss', 'password' => 'correct-horse-battery'])
            ->assertRedirect(route('admin.dashboard'));

        $this->get('/admin')->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertHeader('X-Frame-Options', 'DENY');
    }

    public function test_locks_out_after_five_failed_attempts(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', ['username' => 'boss', 'password' => 'wrong']);
        }

        // Even the correct password is refused while locked out.
        $this->post('/admin/login', ['username' => 'boss', 'password' => 'correct-horse-battery'])
            ->assertSessionHasErrors('login');
        $this->get('/admin')->assertRedirect(route('admin.login'));
    }

    public function test_external_intended_url_is_ignored(): void
    {
        $this->withSession(['admin.intended_url' => 'https://evil.example/admin'])
            ->post('/admin/login', ['username' => 'boss', 'password' => 'correct-horse-battery'])
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_idle_session_expires(): void
    {
        $this->withSession(['admin_authed' => true, 'admin.last_seen' => time() - 3 * 3600, 'admin.started_at' => time() - 3 * 3600])
            ->get('/admin')
            ->assertRedirect(route('admin.login'));
    }
}

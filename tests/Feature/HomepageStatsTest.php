<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomepageStatsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_homepage_stats(): void
    {
        $this->seed();
        $admin = User::where('role', 'admin')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.settings.index'))
            ->assertOk()
            ->assertSee('Homepage Statistics');

        $this->actingAs($admin)
            ->put(route('admin.settings.update'), [
                'stat_projects' => '275+',
                'stat_clients' => '120',
            ])
            ->assertRedirect();

        $this->get('/')->assertOk()->assertSee('275+')->assertSee('120+');
    }
}

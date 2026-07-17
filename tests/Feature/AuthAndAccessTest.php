<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/')->assertRedirect('/login');
    }

    public function test_owner_can_view_dashboard(): void
    {
        $user = User::create([
            'name' => 'Owner',
            'email' => 'owner@test.local',
            'password' => 'password',
            'role' => 'owner',
            'status' => 'active',
        ]);

        $this->actingAs($user)->get('/')->assertOk();
    }

    public function test_owner_can_access_all_modules(): void
    {
        $user = User::create([
            'name' => 'Owner',
            'email' => 'owner-all@test.local',
            'password' => 'password',
            'role' => 'owner',
            'status' => 'active',
        ]);

        $this->actingAs($user)->get('/members')->assertOk();
        $this->actingAs($user)->get('/plans')->assertOk();
        $this->actingAs($user)->get('/classes')->assertOk();
        $this->actingAs($user)->get('/memberships')->assertOk();
        $this->actingAs($user)->get('/payments')->assertOk();
        $this->actingAs($user)->get('/users')->assertOk();
        $this->actingAs($user)->get('/activity-logs')->assertOk();
    }

    public function test_receptionist_can_manage_members_but_not_users(): void
    {
        $user = User::create([
            'name' => 'Receptionist',
            'email' => 'receptionist@test.local',
            'password' => 'password',
            'role' => 'receptionist',
            'status' => 'active',
        ]);

        $this->actingAs($user)->get('/members')->assertOk();
        $this->actingAs($user)->get('/memberships')->assertOk();
        $this->actingAs($user)->get('/payments')->assertOk();
        $this->actingAs($user)->get('/users')->assertForbidden();
        $this->actingAs($user)->get('/plans')->assertForbidden();
    }

    public function test_trainer_can_manage_classes_but_not_members(): void
    {
        $user = User::create([
            'name' => 'Trainer',
            'email' => 'trainer@test.local',
            'password' => 'password',
            'role' => 'trainer',
            'status' => 'active',
        ]);

        $this->actingAs($user)->get('/classes')->assertOk();
        $this->actingAs($user)->get('/plans')->assertOk();
        $this->actingAs($user)->get('/members')->assertForbidden();
        $this->actingAs($user)->get('/users')->assertForbidden();
    }

    public function test_viewer_cannot_manage_anything(): void
    {
        $user = User::create([
            'name' => 'Viewer',
            'email' => 'viewer@test.local',
            'password' => 'password',
            'role' => 'viewer',
            'status' => 'active',
        ]);

        $this->actingAs($user)->get('/members')->assertForbidden();
        $this->actingAs($user)->get('/plans')->assertForbidden();
        $this->actingAs($user)->get('/users')->assertForbidden();
    }

    public function test_inactive_user_is_logged_out(): void
    {
        $user = User::create([
            'name' => 'Blocked',
            'email' => 'blocked@test.local',
            'password' => 'password',
            'role' => 'owner',
            'status' => 'inactive',
        ]);

        $this->actingAs($user)->get('/')->assertRedirect('/login');
    }
}

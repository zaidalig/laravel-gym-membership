<?php

namespace Tests\Feature;

use App\Models\GymClass;
use App\Models\Member;
use App\Models\Membership;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MembershipAndAttendanceTest extends TestCase
{
    use RefreshDatabase;

    protected function makeMember(): Member
    {
        return Member::create([
            'member_code' => 'MBR-900',
            'name' => 'Test Member',
            'joined_at' => today(),
            'status' => 'active',
        ]);
    }

    public function test_receptionist_can_assign_membership_to_member(): void
    {
        $user = User::create([
            'name' => 'Receptionist',
            'email' => 'recep@test.local',
            'password' => 'password',
            'role' => 'receptionist',
            'status' => 'active',
        ]);

        $member = $this->makeMember();
        $plan = Plan::create([
            'name' => 'Monthly',
            'duration_days' => 30,
            'price' => 39.99,
            'status' => 'active',
        ]);

        $this->actingAs($user)->post('/memberships', [
            'member_id' => $member->id,
            'plan_id' => $plan->id,
            'start_date' => today()->format('Y-m-d'),
            'end_date' => today()->addDays(30)->format('Y-m-d'),
            'status' => 'active',
        ])->assertRedirect(route('memberships.index'));

        $this->assertDatabaseHas('memberships', [
            'member_id' => $member->id,
            'plan_id' => $plan->id,
        ]);
    }

    public function test_trainer_can_check_in_member_for_class(): void
    {
        $user = User::create([
            'name' => 'Trainer',
            'email' => 'trainer2@test.local',
            'password' => 'password',
            'role' => 'trainer',
            'status' => 'active',
        ]);

        $member = $this->makeMember();
        $class = GymClass::create([
            'title' => 'Test Class',
            'schedule_at' => now(),
            'capacity' => 5,
            'status' => 'scheduled',
        ]);

        $this->actingAs($user)
            ->post("/classes/{$class->id}/attendance", ['member_id' => $member->id])
            ->assertRedirect(route('classes.show', $class));

        $this->assertDatabaseHas('class_attendances', [
            'class_id' => $class->id,
            'member_id' => $member->id,
        ]);
    }

    public function test_viewer_cannot_check_in_member(): void
    {
        $user = User::create([
            'name' => 'Viewer',
            'email' => 'viewer2@test.local',
            'password' => 'password',
            'role' => 'viewer',
            'status' => 'active',
        ]);

        $member = $this->makeMember();
        $class = GymClass::create([
            'title' => 'Test Class',
            'schedule_at' => now(),
            'capacity' => 5,
            'status' => 'scheduled',
        ]);

        $this->actingAs($user)
            ->post("/classes/{$class->id}/attendance", ['member_id' => $member->id])
            ->assertForbidden();
    }

    public function test_membership_reports_expired_correctly(): void
    {
        $member = $this->makeMember();
        $plan = Plan::create([
            'name' => 'Monthly',
            'duration_days' => 30,
            'price' => 39.99,
            'status' => 'active',
        ]);

        $membership = Membership::create([
            'member_id' => $member->id,
            'plan_id' => $plan->id,
            'start_date' => today()->subDays(40),
            'end_date' => today()->subDays(10),
            'status' => 'active',
        ]);

        $this->assertTrue($membership->isExpired());
    }
}

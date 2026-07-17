<?php

namespace Database\Seeders;

use App\Models\ClassAttendance;
use App\Models\GymClass;
use App\Models\Member;
use App\Models\Membership;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Gym Owner', 'email' => 'owner@example.com', 'password' => 'password', 'role' => 'owner', 'status' => 'active'],
            ['name' => 'Head Trainer', 'email' => 'trainer@example.com', 'password' => 'password', 'role' => 'trainer', 'status' => 'active'],
            ['name' => 'Front Desk', 'email' => 'receptionist@example.com', 'password' => 'password', 'role' => 'receptionist', 'status' => 'active'],
            ['name' => 'Read Only', 'email' => 'viewer@example.com', 'password' => 'password', 'role' => 'viewer', 'status' => 'inactive'],
            ['name' => 'Amir Yousaf', 'email' => 'amir.trainer@example.com', 'password' => 'password', 'role' => 'trainer', 'status' => 'active'],
            ['name' => 'Fatima Noor', 'email' => 'fatima.desk@example.com', 'password' => 'password', 'role' => 'receptionist', 'status' => 'active'],
        ];

        foreach ($users as $user) {
            User::create($user);
        }

        $owner = User::where('email', 'owner@example.com')->first();
        $headTrainer = User::where('email', 'trainer@example.com')->first();
        $amir = User::where('email', 'amir.trainer@example.com')->first();
        $fatima = User::where('email', 'fatima.desk@example.com')->first();

        $plans = [
            ['name' => 'Day Pass', 'description' => 'Single-day access to the gym floor.', 'duration_days' => 1, 'price' => 9.99, 'status' => 'active'],
            ['name' => 'Monthly Basic', 'description' => 'Full gym access, no classes included.', 'duration_days' => 30, 'price' => 39.99, 'status' => 'active'],
            ['name' => 'Quarterly Standard', 'description' => 'Gym access plus unlimited fitness classes.', 'duration_days' => 90, 'price' => 99.99, 'status' => 'active'],
            ['name' => 'Annual Premium', 'description' => 'Best value: full year, all classes, guest passes.', 'duration_days' => 365, 'price' => 349.99, 'status' => 'active'],
            ['name' => 'Student Monthly', 'description' => 'Discounted monthly plan for students.', 'duration_days' => 30, 'price' => 24.99, 'status' => 'inactive'],
        ];

        foreach ($plans as $plan) {
            Plan::create($plan);
        }

        $dayPass = Plan::where('name', 'Day Pass')->first();
        $monthly = Plan::where('name', 'Monthly Basic')->first();
        $quarterly = Plan::where('name', 'Quarterly Standard')->first();
        $annual = Plan::where('name', 'Annual Premium')->first();

        $members = [
            ['member_code' => 'MBR-001', 'name' => 'Ali Hassan', 'email' => 'ali@mail.test', 'phone' => '+92 300 1111111', 'joined_at' => '2024-02-10'],
            ['member_code' => 'MBR-002', 'name' => 'Sara Khan', 'email' => 'sara@mail.test', 'phone' => '+92 300 2222222', 'joined_at' => '2024-05-18'],
            ['member_code' => 'MBR-003', 'name' => 'Bilal Ahmed', 'email' => 'bilal@mail.test', 'phone' => '+92 300 3333333', 'joined_at' => '2025-01-05'],
            ['member_code' => 'MBR-004', 'name' => 'Nadia Iqbal', 'email' => 'nadia@mail.test', 'phone' => '+92 300 4444444', 'joined_at' => '2025-08-22'],
            ['member_code' => 'MBR-005', 'name' => 'Omar Farooq', 'email' => 'omar@mail.test', 'phone' => '+92 300 5555555', 'joined_at' => '2025-11-14'],
            ['member_code' => 'MBR-006', 'name' => 'Hina Malik', 'email' => 'hina@mail.test', 'phone' => '+92 300 6666666', 'joined_at' => '2025-12-01'],
            ['member_code' => 'MBR-007', 'name' => 'Usman Tariq', 'email' => 'usman@mail.test', 'phone' => '+92 300 7777777', 'joined_at' => '2026-02-10'],
            ['member_code' => 'MBR-008', 'name' => 'Zara Sheikh', 'email' => 'zara@mail.test', 'phone' => '+92 300 8888888', 'joined_at' => '2026-04-03'],
            ['member_code' => 'MBR-009', 'name' => 'Kamran Aziz', 'email' => 'kamran@mail.test', 'phone' => '+92 300 9999999', 'joined_at' => '2026-05-20', 'status' => 'inactive'],
        ];

        foreach ($members as $member) {
            Member::create($member + ['status' => $member['status'] ?? 'active']);
        }

        $memberships = [
            // Active memberships within validity
            ['member_id' => 1, 'plan_id' => $annual->id, 'start_date' => today()->subDays(60), 'end_date' => today()->addDays(305), 'status' => 'active'],
            ['member_id' => 2, 'plan_id' => $quarterly->id, 'start_date' => today()->subDays(20), 'end_date' => today()->addDays(70), 'status' => 'active'],
            ['member_id' => 3, 'plan_id' => $monthly->id, 'start_date' => today()->subDays(25), 'end_date' => today()->addDays(5), 'status' => 'active'],
            // Expiring soon
            ['member_id' => 4, 'plan_id' => $monthly->id, 'start_date' => today()->subDays(27), 'end_date' => today()->addDays(3), 'status' => 'active'],
            ['member_id' => 5, 'plan_id' => $dayPass->id, 'start_date' => today()->subDays(1), 'end_date' => today()->addDays(0), 'status' => 'active'],
            // Expired (still marked active to demonstrate isExpired())
            ['member_id' => 6, 'plan_id' => $monthly->id, 'start_date' => today()->subDays(45), 'end_date' => today()->subDays(15), 'status' => 'active'],
            // Cancelled
            ['member_id' => 7, 'plan_id' => $quarterly->id, 'start_date' => today()->subDays(50), 'end_date' => today()->addDays(40), 'status' => 'cancelled'],
            // Past, correctly marked expired
            ['member_id' => 8, 'plan_id' => $monthly->id, 'start_date' => today()->subDays(70), 'end_date' => today()->subDays(40), 'status' => 'expired'],
        ];

        foreach ($memberships as $membership) {
            Membership::create($membership);
        }

        $payments = [
            ['membership_id' => 1, 'amount' => 349.99, 'method' => 'card', 'paid_at' => today()->subDays(60), 'user_id' => $owner->id],
            ['membership_id' => 2, 'amount' => 99.99, 'method' => 'cash', 'paid_at' => today()->subDays(20), 'user_id' => $fatima->id],
            ['membership_id' => 3, 'amount' => 39.99, 'method' => 'card', 'paid_at' => today()->subDays(25), 'user_id' => $fatima->id],
            ['membership_id' => 4, 'amount' => 39.99, 'method' => 'cash', 'paid_at' => today()->subDays(27), 'user_id' => $fatima->id],
            ['membership_id' => 5, 'amount' => 9.99, 'method' => 'cash', 'paid_at' => today()->subDays(1), 'user_id' => $fatima->id],
            ['membership_id' => 6, 'amount' => 39.99, 'method' => 'card', 'paid_at' => today()->subDays(45), 'user_id' => $owner->id],
            ['membership_id' => 7, 'amount' => 99.99, 'method' => 'cash', 'paid_at' => today()->subDays(50), 'user_id' => $fatima->id],
            ['membership_id' => 8, 'amount' => 39.99, 'method' => 'card', 'paid_at' => today()->subDays(70), 'user_id' => $owner->id],
        ];

        foreach ($payments as $payment) {
            Payment::create($payment);
        }

        $classes = [
            ['title' => 'Morning Yoga', 'trainer_id' => $headTrainer->id, 'schedule_at' => today()->subDays(3)->setTime(7, 0), 'capacity' => 15, 'status' => 'completed'],
            ['title' => 'HIIT Blast', 'trainer_id' => $amir->id, 'schedule_at' => today()->subDays(1)->setTime(18, 0), 'capacity' => 12, 'status' => 'completed'],
            ['title' => 'Strength Fundamentals', 'trainer_id' => $headTrainer->id, 'schedule_at' => today()->setTime(17, 30), 'capacity' => 10, 'status' => 'scheduled'],
            ['title' => 'Evening Spin', 'trainer_id' => $amir->id, 'schedule_at' => today()->setTime(19, 0), 'capacity' => 8, 'status' => 'scheduled'],
            ['title' => 'Weekend Bootcamp', 'trainer_id' => $headTrainer->id, 'schedule_at' => today()->addDays(2)->setTime(9, 0), 'capacity' => 20, 'status' => 'scheduled'],
            ['title' => 'Rained-Out Outdoor Run', 'trainer_id' => $amir->id, 'schedule_at' => today()->subDays(5)->setTime(6, 30), 'capacity' => 15, 'status' => 'cancelled'],
        ];

        foreach ($classes as $class) {
            GymClass::create($class);
        }

        $morningYoga = GymClass::where('title', 'Morning Yoga')->first();
        $hiit = GymClass::where('title', 'HIIT Blast')->first();
        $strength = GymClass::where('title', 'Strength Fundamentals')->first();

        $attendances = [
            ['class_id' => $morningYoga->id, 'member_id' => 1, 'checked_in_at' => $morningYoga->schedule_at, 'user_id' => $headTrainer->id],
            ['class_id' => $morningYoga->id, 'member_id' => 2, 'checked_in_at' => $morningYoga->schedule_at, 'user_id' => $headTrainer->id],
            ['class_id' => $morningYoga->id, 'member_id' => 4, 'checked_in_at' => $morningYoga->schedule_at, 'user_id' => $fatima->id],
            ['class_id' => $hiit->id, 'member_id' => 2, 'checked_in_at' => $hiit->schedule_at, 'user_id' => $amir->id],
            ['class_id' => $hiit->id, 'member_id' => 3, 'checked_in_at' => $hiit->schedule_at, 'user_id' => $amir->id],
            ['class_id' => $strength->id, 'member_id' => 1, 'checked_in_at' => today()->setTime(17, 35), 'user_id' => $headTrainer->id],
        ];

        foreach ($attendances as $attendance) {
            ClassAttendance::create($attendance);
        }
    }
}

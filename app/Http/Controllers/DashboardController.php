<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\GymClass;
use App\Models\Member;
use App\Models\Membership;
use App\Models\Payment;
use App\Models\Plan;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'members' => Member::count(),
            'active_memberships' => Membership::where('status', 'active')->count(),
            'plans' => Plan::where('status', 'active')->count(),
            'classes_today' => GymClass::whereDate('schedule_at', today())->count(),
            'expiring_soon' => Membership::where('status', 'active')->whereBetween('end_date', [today(), today()->addDays(7)])->count(),
            'revenue_this_month' => Payment::whereBetween('paid_at', [now()->startOfMonth(), now()->endOfMonth()])->sum('amount'),
        ];

        $upcomingClasses = GymClass::with('trainer')
            ->where('status', 'scheduled')
            ->where('schedule_at', '>=', now())
            ->orderBy('schedule_at')
            ->limit(5)
            ->get();

        $expiringMemberships = Membership::with(['member', 'plan'])
            ->where('status', 'active')
            ->whereBetween('end_date', [today(), today()->addDays(7)])
            ->orderBy('end_date')
            ->limit(5)
            ->get();

        $recentPayments = Payment::with(['membership.member'])->latest('paid_at')->limit(5)->get();
        $recentLogs = ActivityLog::with('user')->latest()->limit(8)->get();

        return view('dashboard', compact('stats', 'upcomingClasses', 'expiringMemberships', 'recentPayments', 'recentLogs'));
    }
}

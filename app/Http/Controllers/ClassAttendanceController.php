<?php

namespace App\Http\Controllers;

use App\Models\ClassAttendance;
use App\Models\GymClass;
use Illuminate\Http\Request;

class ClassAttendanceController extends Controller
{
    public function index(Request $request)
    {
        $query = ClassAttendance::with(['gymClass', 'member', 'user']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('member', fn ($q) => $q->where('name', 'like', "%{$search}%")
                ->orWhere('member_code', 'like', "%{$search}%"));
        }

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->input('class_id'));
        }

        $attendances = apply_safe_sort($query, ['checked_in_at', 'created_at'], 'checked_in_at')
            ->paginate(list_per_page($request))
            ->withQueryString();

        $classes = GymClass::orderBy('schedule_at', 'desc')->limit(50)->get();

        return view('attendance.index', compact('attendances', 'classes'));
    }

    public function store(Request $request, GymClass $class)
    {
        if ($class->isFull()) {
            return back()->with('error', 'This class is already at full capacity.');
        }

        $data = $request->validate([
            'member_id' => 'required|exists:members,id',
        ]);

        $exists = ClassAttendance::where('class_id', $class->id)
            ->where('member_id', $data['member_id'])
            ->exists();

        if ($exists) {
            return back()->with('error', 'Member is already checked in for this class.');
        }

        ClassAttendance::create([
            'class_id' => $class->id,
            'member_id' => $data['member_id'],
            'checked_in_at' => now(),
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('classes.show', $class)
            ->with('success', 'Member checked in.');
    }

    public function destroy(ClassAttendance $attendance)
    {
        $class = $attendance->gymClass;
        $attendance->delete();

        return redirect()->route('classes.show', $class)
            ->with('success', 'Check-in removed.');
    }
}

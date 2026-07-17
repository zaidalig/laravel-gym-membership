<?php

namespace App\Http\Controllers;

use App\Models\GymClass;
use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;

class GymClassController extends Controller
{
    public function index(Request $request)
    {
        $query = GymClass::with('trainer')->withCount('attendances');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%'.$request->input('search').'%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $classes = apply_safe_sort($query, ['title', 'schedule_at', 'capacity', 'status', 'created_at'], 'schedule_at')
            ->paginate(list_per_page($request))
            ->withQueryString();

        return view('classes.index', compact('classes'));
    }

    public function create()
    {
        $trainers = User::whereIn('role', ['owner', 'trainer'])->where('status', 'active')->orderBy('name')->get();

        return view('classes.create', compact('trainers'));
    }

    public function store(Request $request)
    {
        $class = GymClass::create($this->validated($request));

        return redirect()->route('classes.index')
            ->with('success', "Class \"{$class->title}\" created.");
    }

    public function show(GymClass $class)
    {
        $class->load(['trainer', 'attendances.member']);
        $checkedInIds = $class->attendances->pluck('member_id');
        $availableMembers = Member::where('status', 'active')
            ->whereNotIn('id', $checkedInIds)
            ->orderBy('name')
            ->get();

        return view('classes.show', compact('class', 'availableMembers'));
    }

    public function edit(GymClass $class)
    {
        $trainers = User::whereIn('role', ['owner', 'trainer'])->where('status', 'active')->orderBy('name')->get();

        return view('classes.edit', compact('class', 'trainers'));
    }

    public function update(Request $request, GymClass $class)
    {
        $class->update($this->validated($request));

        return redirect()->route('classes.index')
            ->with('success', "Class \"{$class->title}\" updated.");
    }

    public function destroy(GymClass $class)
    {
        $title = $class->title;
        $class->delete();

        return redirect()->route('classes.index')
            ->with('success', "Class \"{$title}\" deleted.");
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'trainer_id' => 'nullable|exists:users,id',
            'schedule_at' => 'required|date',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|in:scheduled,cancelled,completed',
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Services\MediaStorage;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = Member::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('member_code', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $members = apply_safe_sort($query, ['name', 'member_code', 'joined_at', 'status', 'created_at'], 'created_at')
            ->paginate(list_per_page($request))
            ->withQueryString();

        return view('members.index', compact('members'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('photo')) {
            $data['photo_path'] = MediaStorage::store($request->file('photo'), 'photos');
        }

        $member = Member::create($data);

        return redirect()->route('members.index')
            ->with('success', "Member \"{$member->name}\" created.");
    }

    public function show(Member $member)
    {
        $memberships = $member->memberships()->with('plan')->latest('start_date')->get();
        $attendances = $member->attendances()->with('gymClass')->latest('checked_in_at')->limit(15)->get();

        return view('members.show', compact('member', 'memberships', 'attendances'));
    }

    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $data = $this->validated($request, $member->id);

        if ($request->hasFile('photo')) {
            if ($member->photo_path) {
                MediaStorage::delete($member->photo_path);
            }
            $data['photo_path'] = MediaStorage::store($request->file('photo'), 'photos');
        }

        $member->update($data);

        return redirect()->route('members.show', $member)
            ->with('success', "Member \"{$member->name}\" updated.");
    }

    public function destroy(Member $member)
    {
        $name = $member->name;

        if ($member->photo_path) {
            MediaStorage::delete($member->photo_path);
        }

        $member->delete();

        return redirect()->route('members.index')
            ->with('success', "Member \"{$name}\" deleted.");
    }

    private function validated(Request $request, ?int $memberId = null): array
    {
        $data = $request->validate([
            'member_code' => 'required|string|max:32|unique:members,member_code,'.($memberId ?? 'NULL'),
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:32',
            'joined_at' => 'required|date',
            'photo' => 'nullable|image|max:2048',
            'status' => 'required|in:active,inactive',
        ]);

        unset($data['photo']);

        return $data;
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Membership;
use App\Models\Plan;
use Illuminate\Http\Request;

class MembershipController extends Controller
{
    public function index(Request $request)
    {
        $query = Membership::with(['member', 'plan']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('member', fn ($q) => $q->where('name', 'like', "%{$search}%")
                ->orWhere('member_code', 'like', "%{$search}%"));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $memberships = apply_safe_sort($query, ['start_date', 'end_date', 'status', 'created_at'], 'start_date')
            ->paginate(list_per_page($request))
            ->withQueryString();

        return view('memberships.index', compact('memberships'));
    }

    public function create()
    {
        $members = Member::where('status', 'active')->orderBy('name')->get();
        $plans = Plan::where('status', 'active')->orderBy('price')->get();

        return view('memberships.create', compact('members', 'plans'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $membership = Membership::create($data);

        return redirect()->route('memberships.index')
            ->with('success', "Membership for \"{$membership->member->name}\" created.");
    }

    public function edit(Membership $membership)
    {
        $members = Member::where('status', 'active')->orWhere('id', $membership->member_id)->orderBy('name')->get();
        $plans = Plan::where('status', 'active')->orWhere('id', $membership->plan_id)->orderBy('price')->get();

        return view('memberships.edit', compact('membership', 'members', 'plans'));
    }

    public function update(Request $request, Membership $membership)
    {
        $membership->update($this->validated($request));

        return redirect()->route('memberships.index')
            ->with('success', 'Membership updated.');
    }

    public function destroy(Membership $membership)
    {
        $membership->delete();

        return redirect()->route('memberships.index')
            ->with('success', 'Membership deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'member_id' => 'required|exists:members,id',
            'plan_id' => 'required|exists:plans,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:active,expired,cancelled',
        ]);
    }
}

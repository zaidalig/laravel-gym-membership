<?php

namespace App\Http\Controllers;

use App\Models\Membership;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['membership.member', 'membership.plan', 'user']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('membership.member', fn ($q) => $q->where('name', 'like', "%{$search}%")
                ->orWhere('member_code', 'like', "%{$search}%"));
        }

        if ($request->filled('method')) {
            $query->where('method', $request->input('method'));
        }

        $payments = apply_safe_sort($query, ['amount', 'paid_at', 'method', 'created_at'], 'paid_at')
            ->paginate(list_per_page($request))
            ->withQueryString();

        return view('payments.index', compact('payments'));
    }

    public function create()
    {
        $memberships = Membership::with(['member', 'plan'])
            ->where('status', 'active')
            ->latest('start_date')
            ->get();

        return view('payments.create', compact('memberships'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;

        $payment = Payment::create($data);

        return redirect()->route('payments.index')
            ->with('success', 'Payment of $'.number_format((float) $payment->amount, 2).' recorded.');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();

        return redirect()->route('payments.index')
            ->with('success', 'Payment deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'membership_id' => 'required|exists:memberships,id',
            'amount' => 'required|numeric|min:0',
            'method' => 'required|in:cash,card',
            'paid_at' => 'required|date',
        ]);
    }
}

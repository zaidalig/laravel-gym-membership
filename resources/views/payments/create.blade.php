@extends('layouts.app')@section('title','Record Payment')@section('page_title','Record Payment')
@section('content')<div class="card p-4 border-0 shadow-sm"><form method="POST" action="{{ route('payments.store') }}">@csrf
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Membership</label><select name="membership_id" class="form-select" required><option value="">Select membership</option>@foreach($memberships as $m)<option value="{{ $m->id }}" @selected(old('membership_id')==$m->id)>{{ $m->member->name }} - {{ $m->plan?->name ?? 'No plan' }} (ends {{ $m->end_date->format('M d, Y') }})</option>@endforeach</select></div>
<div class="col-md-3"><label class="form-label">Amount</label><input type="number" step="0.01" min="0" name="amount" class="form-control" value="{{ old('amount') }}" required></div>
<div class="col-md-3"><label class="form-label">Method</label><select name="method" class="form-select"><option value="cash" @selected(old('method')==='cash')>Cash</option><option value="card" @selected(old('method')==='card')>Card</option></select></div>
<div class="col-md-4"><label class="form-label">Paid On</label><input type="date" name="paid_at" class="form-control" value="{{ old('paid_at', date('Y-m-d')) }}" required></div>
</div>
<div class="mt-4"><button class="btn btn-primary">Save Payment</button> <a href="{{ route('payments.index') }}" class="btn btn-light">Cancel</a></div></form></div>@endsection

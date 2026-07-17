@extends('layouts.app')
@section('title', $plan->name)
@section('page_title', $plan->name)
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <a href="{{ route('plans.index') }}" class="btn btn-light btn-sm"><i class="fa-solid fa-arrow-left me-1"></i> Back</a>
    <div class="d-flex gap-2">
        <a href="{{ route('plans.edit',$plan) }}" class="btn btn-outline-primary btn-sm"><i class="fa-solid fa-pen me-1"></i> Edit</a>
        <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal" data-url="{{ route('plans.destroy',$plan) }}" data-name="{{ $plan->name }}"><i class="fa-solid fa-trash me-1"></i> Delete</button>
    </div>
</div>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm p-4">
            <h4 class="fw-bold mb-2">{{ $plan->name }}</h4>
            <p class="text-muted">{{ $plan->description ?: 'No description.' }}</p>
            <p class="mb-1"><i class="fa-solid fa-calendar-day me-2 text-muted"></i>{{ $plan->duration_days }} days</p>
            <p class="mb-1"><i class="fa-solid fa-dollar-sign me-2 text-muted"></i>${{ number_format($plan->price, 2) }}</p>
            <p class="mb-1"><i class="fa-solid fa-users me-2 text-muted"></i>{{ $plan->memberships_count }} memberships</p>
            <span class="badge {{ $plan->status==='active'?'bg-success-subtle text-success':'bg-danger-subtle text-danger' }}">{{ ucfirst($plan->status) }}</span>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card card-table border-0">
            <div class="card-header bg-white fw-bold">Recent Memberships</div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead class="table-light"><tr><th>Member</th><th>Start</th><th>End</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse($memberships as $m)
                        <tr>
                            <td>{{ $m->member->name }}</td>
                            <td>{{ $m->start_date->format('M d, Y') }}</td>
                            <td>{{ $m->end_date->format('M d, Y') }}</td>
                            <td><span class="badge bg-light text-dark border">{{ ucfirst($m->status) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center py-3 text-muted">No memberships on this plan yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

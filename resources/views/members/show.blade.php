@extends('layouts.app')@section('title',$member->name)@section('page_title',$member->name)
@section('content')
<div class="row g-4">
<div class="col-lg-4"><div class="card p-4 border-0 shadow-sm text-center">
@if($member->photoUrl())<img src="{{ $member->photoUrl() }}" class="rounded-circle mb-3" width="96" height="96" style="object-fit:cover">@else<div class="rounded-circle bg-light mb-3 mx-auto d-flex align-items-center justify-content-center" style="width:96px;height:96px"><i class="fa-solid fa-user fa-2x text-muted"></i></div>@endif
<h4 class="fw-bold mb-1">{{ $member->name }}</h4><p class="text-muted mb-2">{{ $member->member_code }}</p>
<p class="mb-1 text-start"><i class="fa-regular fa-envelope me-2 text-muted"></i>{{ $member->email ?? '-' }}</p>
<p class="mb-1 text-start"><i class="fa-solid fa-phone me-2 text-muted"></i>{{ $member->phone ?? '-' }}</p>
<p class="mb-3 text-start"><i class="fa-solid fa-calendar me-2 text-muted"></i>Joined {{ $member->joined_at->format('M d, Y') }}</p>
<a href="{{ route('members.edit',$member) }}" class="btn btn-sm btn-outline-primary">Edit Member</a></div></div>
<div class="col-lg-8">
<div class="card card-table border-0 mb-4"><div class="card-header bg-white fw-bold">Memberships</div><div class="table-responsive"><table class="table mb-0"><thead class="table-light"><tr><th>Plan</th><th>Start</th><th>End</th><th>Status</th></tr></thead><tbody>@forelse($memberships as $m)<tr><td>{{ $m->plan?->name ?? '-' }}</td><td>{{ $m->start_date->format('M d, Y') }}</td><td>{{ $m->end_date->format('M d, Y') }}</td><td><span class="badge {{ $m->isExpired()?'bg-danger-subtle text-danger':($m->status==='active'?'bg-success-subtle text-success':'bg-secondary-subtle text-secondary') }}">{{ $m->isExpired() ? 'Expired' : ucfirst($m->status) }}</span></td></tr>@empty<tr><td colspan="4" class="text-center py-3 text-muted">No memberships yet.</td></tr>@endforelse</tbody></table></div></div>
<div class="card card-table border-0"><div class="card-header bg-white fw-bold">Recent Attendance</div><div class="table-responsive"><table class="table mb-0"><thead class="table-light"><tr><th>Class</th><th>Checked In</th></tr></thead><tbody>@forelse($attendances as $a)<tr><td>{{ $a->gymClass->title }}</td><td>{{ $a->checked_in_at->format('M d, Y H:i') }}</td></tr>@empty<tr><td colspan="2" class="text-center py-3 text-muted">No attendance yet.</td></tr>@endforelse</tbody></table></div></div>
</div>
</div>
@endsection

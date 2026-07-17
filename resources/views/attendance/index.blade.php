@extends('layouts.app')
@section('title','Attendance')
@section('page_title','Class Attendance')
@section('content')
<div class="d-flex align-items-center gap-2 mb-4"><i class="fa-solid fa-clipboard-check text-primary"></i><p class="text-muted mb-0">Member check-ins across fitness classes.</p></div>
<div class="card filter-card border-0"><div class="card-body p-3"><form method="GET" class="row g-2 align-items-end">
<div class="col-lg-3"><label class="form-label small fw-semibold">Search</label><div class="input-group"><span class="input-group-text"><i class="fa-solid fa-magnifying-glass"></i></span><input name="search" class="form-control" placeholder="Member name or code" value="{{ request('search') }}"></div></div>
<div class="col-lg-3"><label class="form-label small fw-semibold">Class</label><select name="class_id" class="form-select form-select-compact"><option value="">All classes</option>@foreach($classes as $c)<option value="{{ $c->id }}" @selected(request('class_id')==$c->id)>{{ $c->title }} · {{ $c->schedule_at->format('M d, H:i') }}</option>@endforeach</select></div>
<div class="col-sm-4 col-lg-2"><label class="form-label small fw-semibold">Sort</label><select name="sort" class="form-select form-select-compact"><option value="checked_in_at" @selected(request('sort','checked_in_at')==='checked_in_at')>Check-in time</option><option value="created_at" @selected(request('sort')==='created_at')>Created</option></select></div>
<div class="col-sm-4 col-lg-1"><label class="form-label small fw-semibold">Order</label><select name="direction" class="form-select form-select-compact"><option value="desc" @selected(request('direction','desc')==='desc')>Desc</option><option value="asc" @selected(request('direction')==='asc')>Asc</option></select></div>
<div class="col-sm-4 col-lg-1"><label class="form-label small fw-semibold">Per page</label><select name="per_page" class="form-select form-select-compact">@foreach([10,25,50] as $n)<option value="{{ $n }}" @selected((int)request('per_page',10)===$n)>{{ $n }}</option>@endforeach</select></div>
<div class="col-lg-2 d-flex gap-2"><button class="btn btn-dark flex-grow-1"><i class="fa-solid fa-filter me-1"></i>Apply</button><a href="{{ route('attendance.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="fa-solid fa-rotate-left"></i></a></div>
</form></div></div>
<div class="card card-table border-0"><div class="table-responsive"><table class="table mb-0"><thead class="table-light"><tr><th>Class</th><th>Member</th><th>Checked In</th><th>Recorded By</th><th class="text-end">Actions</th></tr></thead><tbody>
@forelse($attendances as $a)<tr><td class="fw-bold"><i class="fa-solid fa-person-running text-muted me-1"></i>{{ $a->gymClass->title }}</td><td>{{ $a->member->name }}</td><td>{{ $a->checked_in_at->format('M d, Y H:i') }}</td><td>{{ $a->user?->name ?? 'System' }}</td><td class="text-end"><div class="table-actions"><a href="{{ route('classes.show',$a->gymClass) }}" class="btn btn-sm btn-outline-secondary" title="View"><i class="fa-solid fa-eye"></i></a><button class="btn btn-sm btn-outline-danger" title="Delete" data-bs-toggle="modal" data-bs-target="#deleteModal" data-url="{{ route('attendance.destroy',$a) }}" data-name="check-in for {{ $a->member->name }}"><i class="fa-solid fa-trash"></i></button></div></td></tr>
@empty<tr><td colspan="5" class="text-center py-5 text-muted"><i class="fa-solid fa-inbox fa-2x d-block mb-2"></i>No check-ins recorded.</td></tr>@endforelse
</tbody></table></div>@include('partials.table-footer',['paginator'=>$attendances])</div>
@endsection

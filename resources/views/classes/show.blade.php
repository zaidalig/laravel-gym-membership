@extends('layouts.app')@section('title',$class->title)@section('page_title',$class->title)
@section('content')
<div class="row g-4">
<div class="col-lg-4"><div class="card p-4 border-0 shadow-sm">
<h4 class="fw-bold mb-1">{{ $class->title }}</h4>
<p class="mb-1"><i class="fa-solid fa-chalkboard-user me-2 text-muted"></i>{{ $class->trainer?->name ?? 'Unassigned' }}</p>
<p class="mb-1"><i class="fa-solid fa-clock me-2 text-muted"></i>{{ $class->schedule_at->format('M d, Y H:i') }}</p>
<p class="mb-1"><i class="fa-solid fa-users me-2 text-muted"></i>{{ $class->attendances->count() }} / {{ $class->capacity }} checked in</p>
<p class="mb-3"><span class="badge {{ $class->status==='scheduled'?'bg-success-subtle text-success':($class->status==='completed'?'bg-info-subtle text-info':'bg-danger-subtle text-danger') }}">{{ ucfirst($class->status) }}</span></p>
@can('manage-gym')<a href="{{ route('classes.edit',$class) }}" class="btn btn-sm btn-outline-primary">Edit Class</a>@endcan
</div></div>
<div class="col-lg-8">
@can('manage-attendance')
<div class="card p-3 border-0 shadow-sm mb-4"><form method="POST" action="{{ route('attendance.store',$class) }}" class="row g-2 align-items-end">@csrf
<div class="col-md-8"><label class="form-label">Check in member</label><select name="member_id" class="form-select" required><option value="">Select member</option>@foreach($availableMembers as $mem)<option value="{{ $mem->id }}">{{ $mem->name }} ({{ $mem->member_code }})</option>@endforeach</select></div>
<div class="col-md-4"><button class="btn btn-primary w-100" @disabled($class->isFull())>{{ $class->isFull() ? 'Class Full' : 'Check In' }}</button></div>
</form></div>
@endcan
<div class="card card-table border-0"><div class="card-header bg-white fw-bold">Checked-in Members</div><div class="table-responsive"><table class="table mb-0"><thead class="table-light"><tr><th>Member</th><th>Checked In</th><th class="text-end">Actions</th></tr></thead><tbody>
@forelse($class->attendances as $a)
<tr><td>{{ $a->member->name }}</td><td>{{ $a->checked_in_at->format('M d, Y H:i') }}</td><td class="text-end">@can('manage-attendance')<form method="POST" action="{{ route('attendance.destroy',$a) }}" onsubmit="return confirm('Remove this check-in?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-xmark"></i></button></form>@endcan</td></tr>
@empty<tr><td colspan="3" class="text-center py-3 text-muted">No check-ins yet.</td></tr>@endforelse
</tbody></table></div></div>
</div>
</div>
@endsection

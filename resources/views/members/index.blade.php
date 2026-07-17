@extends('layouts.app')
@section('title','Members')
@section('page_title','Members')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <p class="text-muted mb-0"><i class="fa-solid fa-address-card me-1"></i>Registered gym members.</p>
    <a href="{{ route('members.create') }}" class="btn btn-primary rounded-pill"><i class="fa-solid fa-plus me-1"></i>Add Member</a>
</div>
<div class="card filter-card border-0"><div class="card-body p-3"><form method="GET" class="row g-2 align-items-end">
    <div class="col-lg-3"><label class="form-label small fw-semibold">Search</label><div class="input-group"><span class="input-group-text"><i class="fa-solid fa-magnifying-glass"></i></span><input name="search" class="form-control" placeholder="Name, code, email, phone" value="{{ request('search') }}"></div></div>
    <div class="col-sm-4 col-lg-2"><label class="form-label small fw-semibold">Status</label><select name="status" class="form-select form-select-compact"><option value="">All statuses</option>@foreach(['active','inactive'] as $s)<option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst($s) }}</option>@endforeach</select></div>
    <div class="col-sm-4 col-lg-2"><label class="form-label small fw-semibold">Sort</label><select name="sort" class="form-select form-select-compact">@foreach(['created_at'=>'Newest','name'=>'Name','member_code'=>'Code','joined_at'=>'Join date','status'=>'Status'] as $value=>$label)<option value="{{ $value }}" @selected(request('sort','created_at')===$value)>{{ $label }}</option>@endforeach</select></div>
    <div class="col-sm-4 col-lg-2"><label class="form-label small fw-semibold">Order</label><select name="direction" class="form-select form-select-compact"><option value="desc" @selected(request('direction','desc')==='desc')>Descending</option><option value="asc" @selected(request('direction')==='asc')>Ascending</option></select></div>
    <div class="col-6 col-lg-1"><label class="form-label small fw-semibold">Per page</label><select name="per_page" class="form-select form-select-compact">@foreach([10,25,50] as $size)<option value="{{ $size }}" @selected((int)request('per_page',10)===$size)>{{ $size }}</option>@endforeach</select></div>
    <div class="col-6 col-lg-2 d-flex gap-2"><button class="btn btn-dark flex-grow-1"><i class="fa-solid fa-filter me-1"></i>Apply</button><a href="{{ route('members.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="fa-solid fa-rotate-left"></i></a></div>
</form></div></div>
<div class="card card-table border-0"><div class="table-responsive"><table class="table mb-0"><thead class="table-light"><tr><th>Code</th><th>Member</th><th>Contact</th><th>Joined</th><th>Status</th><th class="text-end">Actions</th></tr></thead><tbody>
@forelse($members as $m)
<tr><td><i class="fa-solid fa-id-badge text-muted me-1"></i>{{ $m->member_code }}</td><td class="fw-bold">{{ $m->name }}</td><td><div>{{ $m->email ?? '—' }}</div><small class="text-muted">{{ $m->phone ?? '—' }}</small></td><td>{{ $m->joined_at->format('M d, Y') }}</td><td><span class="badge {{ $m->status==='active'?'bg-success-subtle text-success':'bg-danger-subtle text-danger' }}">{{ ucfirst($m->status) }}</span></td>
<td class="text-end"><div class="table-actions"><a href="{{ route('members.show',$m) }}" class="btn btn-sm btn-outline-secondary" title="View"><i class="fa-solid fa-eye"></i></a><a href="{{ route('members.edit',$m) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="fa-solid fa-pen"></i></a><button class="btn btn-sm btn-outline-danger" title="Delete" data-bs-toggle="modal" data-bs-target="#deleteModal" data-url="{{ route('members.destroy',$m) }}" data-name="{{ $m->name }}"><i class="fa-solid fa-trash"></i></button></div></td></tr>
@empty<tr><td colspan="6" class="text-center py-5 text-muted"><i class="fa-solid fa-inbox fa-2x d-block mb-2"></i>No members found.</td></tr>@endforelse
</tbody></table></div>@include('partials.table-footer',['paginator'=>$members])</div>
@endsection

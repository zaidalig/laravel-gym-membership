@extends('layouts.app')@section('title','Assign Membership')@section('page_title','Assign Membership')
@section('content')<div class="card p-4 border-0 shadow-sm"><form method="POST" action="{{ route('memberships.store') }}">@csrf
@include('memberships._form')
<div class="mt-4"><button class="btn btn-primary">Save Membership</button> <a href="{{ route('memberships.index') }}" class="btn btn-light">Cancel</a></div></form></div>@endsection

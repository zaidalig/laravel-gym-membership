@extends('layouts.app')@section('title','Edit Membership')@section('page_title','Edit Membership')
@section('content')<div class="card p-4 border-0 shadow-sm"><form method="POST" action="{{ route('memberships.update',$membership) }}">@csrf @method('PUT')
@include('memberships._form')
<div class="mt-4"><button class="btn btn-primary">Update Membership</button> <a href="{{ route('memberships.index') }}" class="btn btn-light">Cancel</a></div></form></div>@endsection

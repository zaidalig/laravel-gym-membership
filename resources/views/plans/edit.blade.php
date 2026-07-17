@extends('layouts.app')@section('title','Edit Plan')@section('page_title','Edit Plan')
@section('content')<div class="card p-4 border-0 shadow-sm"><form method="POST" action="{{ route('plans.update',$plan) }}">@csrf @method('PUT')
@include('plans._form')
<div class="mt-4"><button class="btn btn-primary">Update Plan</button> <a href="{{ route('plans.index') }}" class="btn btn-light">Cancel</a></div></form></div>@endsection

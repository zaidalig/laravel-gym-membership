@extends('layouts.app')@section('title','Add Plan')@section('page_title','Add Plan')
@section('content')<div class="card p-4 border-0 shadow-sm"><form method="POST" action="{{ route('plans.store') }}">@csrf
@include('plans._form')
<div class="mt-4"><button class="btn btn-primary">Save Plan</button> <a href="{{ route('plans.index') }}" class="btn btn-light">Cancel</a></div></form></div>@endsection

@extends('layouts.app')@section('title','Add Class')@section('page_title','Add Class')
@section('content')<div class="card p-4 border-0 shadow-sm"><form method="POST" action="{{ route('classes.store') }}">@csrf
@include('classes._form')
<div class="mt-4"><button class="btn btn-primary">Save Class</button> <a href="{{ route('classes.index') }}" class="btn btn-light">Cancel</a></div></form></div>@endsection

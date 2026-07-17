@extends('layouts.app')@section('title','Edit Class')@section('page_title','Edit Class')
@section('content')<div class="card p-4 border-0 shadow-sm"><form method="POST" action="{{ route('classes.update',$class) }}">@csrf @method('PUT')
@include('classes._form')
<div class="mt-4"><button class="btn btn-primary">Update Class</button> <a href="{{ route('classes.index') }}" class="btn btn-light">Cancel</a></div></form></div>@endsection

@extends('layouts.app')
@section('title', 'Add course')
@section('content')
<div class="page-heading"><div><div class="eyebrow">Course catalogue</div><h1>Add a course</h1><p>Describe the program and set its availability.</p></div></div>
<section class="panel form-panel">
    <form method="POST" action="{{ route('courses.store') }}">
        @csrf
        @include('courses._form')
        <div class="form-actions"><a class="btn btn-light" href="{{ route('courses.index') }}">Cancel</a><button class="btn btn-primary" type="submit">Create course &nbsp;→</button></div>
    </form>
</section>
@endsection

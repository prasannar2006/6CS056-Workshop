@extends('layouts.app')
@section('title', 'Edit course')
@section('content')
<div class="page-heading"><div><div class="eyebrow">Course catalogue / {{ $course->name }}</div><h1>Edit course</h1><p>Update the program’s information.</p></div></div>
<section class="panel form-panel">
    <form method="POST" action="{{ route('courses.update', $course) }}">
        @csrf
        @method('PUT')
        @include('courses._form')
        <div class="form-actions"><a class="btn btn-light" href="{{ route('courses.show', $course) }}">Cancel</a><button class="btn btn-primary" type="submit">Save changes &nbsp;→</button></div>
    </form>
</section>
@endsection

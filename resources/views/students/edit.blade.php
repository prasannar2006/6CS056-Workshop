@extends('layouts.app')
@section('title', 'Edit student')
@section('content')
<div class="page-heading"><div><div class="eyebrow">Student directory / {{ $student->name }}</div><h1>Edit student</h1><p>Make changes to this student’s record.</p></div></div>
<section class="panel form-panel">
    <form method="POST" action="{{ route('students.update', $student) }}">
        @csrf
        @method('PUT')
        @include('students._form')
        <div class="form-actions"><a class="btn btn-light" href="{{ route('students.show', $student) }}">Cancel</a><button class="btn btn-primary" type="submit">Save changes &nbsp;→</button></div>
    </form>
</section>
@endsection

@extends('layouts.app')
@section('title', 'Add student')
@section('content')
<div class="page-heading"><div><div class="eyebrow">Student directory</div><h1>Add a student</h1><p>Enter contact details to create a new student record.</p></div></div>
<section class="panel form-panel">
    <form method="POST" action="{{ route('students.store') }}">
        @csrf
        @include('students._form')
        <div class="form-actions"><a class="btn btn-light" href="{{ route('students.index') }}">Cancel</a><button class="btn btn-primary" type="submit">Create student &nbsp;→</button></div>
    </form>
</section>
@endsection

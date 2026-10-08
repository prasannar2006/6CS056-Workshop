@extends('layouts.management')
@section('title', 'Edit student')
@section('content')
<div class="page-heading"><div><div class="eyebrow">Student directory / {{ $student->name }}</div><h1>Edit student</h1><p>Make changes to this student’s record.</p></div></div>
<section class="panel form-panel">@include('students.form')</section>
@endsection

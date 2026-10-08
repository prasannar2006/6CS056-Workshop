@extends('layouts.management')
@section('title', 'Add student')
@section('content')
<div class="page-heading"><div><div class="eyebrow">Student directory</div><h1>Add a student</h1><p>Enter contact details to create a new student record.</p></div></div>
<section class="panel form-panel">@include('students.form')</section>
@endsection

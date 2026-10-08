@extends('layouts.management')
@section('title', 'Edit course')
@section('content')
<div class="page-heading"><div><div class="eyebrow">Course catalogue / {{ $course->name }}</div><h1>Edit course</h1><p>Update the program’s information.</p></div></div>
<section class="panel form-panel">@include('courses.form')</section>
@endsection

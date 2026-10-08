@extends('layouts.management')
@section('title', 'Add course')
@section('content')
<div class="page-heading"><div><div class="eyebrow">Course catalogue</div><h1>Add a course</h1><p>Describe the program and set its availability.</p></div></div>
<section class="panel form-panel">@include('courses.form')</section>
@endsection

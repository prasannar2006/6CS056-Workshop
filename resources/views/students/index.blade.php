@extends('layouts.app')
@section('title', 'Students')
@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">People & learning</div>
        <h1>Student directory</h1>
        <p>Keep student information organized and up to date.</p>
    </div>
    <a class="btn btn-primary" href="{{ route('students.create') }}">＋ &nbsp;Add student</a>
</div>

<section class="panel">
    <div class="toolbar">
        <div class="search">
            <span>⌕</span>
            <input type="search" id="student-search" placeholder="Search name, email or phone…" aria-label="Search students" autocomplete="off">
        </div>
        <div class="result-count" id="student-count" aria-live="polite">Loading students…</div>
    </div>
    <p id="student-search-status" class="form-hint" role="status" aria-live="polite"></p>

    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Student</th><th>Phone</th><th>Courses</th><th>Date of birth</th><th>Added</th><th>Actions</th></tr>
            </thead>
            <tbody id="student-table-body" data-data-url="{{ route('students.data') }}">
                <tr><td colspan="6">Loading students…</td></tr>
            </tbody>
        </table>
    </div>
    <div id="student-pagination" class="pagination" aria-label="Student pages">
        <button type="button" id="student-previous" class="btn btn-light btn-small" disabled>Previous</button>
        <span id="student-page">Page 1</span>
        <button type="button" id="student-next" class="btn btn-light btn-small" disabled>Next</button>
    </div>
</section>
@endsection

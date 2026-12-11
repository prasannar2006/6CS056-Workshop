@extends('layouts.app')
@section('title', 'Courses')
@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">Learning catalogue</div>
        <h1>Course catalogue</h1>
        <p>Manage the programs offered by your institute.</p>
    </div>
    <a class="btn btn-primary" href="{{ route('courses.create') }}">＋ &nbsp;Add course</a>
</div>

<section class="panel">
    <form class="toolbar" method="GET" action="{{ route('courses.index') }}" id="course-filters">
        <div class="search">
            <span>⌕</span>
            <input type="search" id="course-search" placeholder="Search course names…" aria-label="Search courses" autocomplete="off">
        </div>
        <select class="filter-select" name="difficulty" aria-label="Filter by difficulty" onchange="this.form.requestSubmit()">
            <option value="">All levels</option>
            @foreach(['Easy', 'Medium', 'Hard'] as $level)
                <option value="{{ $level }}" @selected(request('difficulty') === $level)>{{ $level }}</option>
            @endforeach
        </select>
        <select class="filter-select" name="status" aria-label="Filter by status" onchange="this.form.requestSubmit()">
            <option value="">All statuses</option>
            <option value="active" @selected(request('status') === 'active')>Active</option>
            <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
        </select>
        <button class="btn btn-light btn-small" type="submit">Apply filters</button>
        <div class="result-count" id="course-count" aria-live="polite">{{ $courses->total() }} {{ Str::plural('course', $courses->total()) }}</div>
    </form>
    <p id="course-search-status" class="form-hint" role="status" aria-live="polite"></p>

    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Course</th><th>Duration</th><th>Fee</th><th>Level</th><th>Students</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody id="course-results" data-search-url="{{ route('courses.search') }}">
                @forelse($courses as $course)
                    <tr>
                        <td><div class="person"><div class="avatar">{{ Str::upper(Str::substr($course->name, 0, 1)) }}</div><div><div class="person-name">{{ $course->name }}</div><div class="person-sub">{{ Str::limit($course->description ?: 'No description', 54) }}</div></div></div></td>
                        <td>{{ $course->duration }} {{ Str::plural('week', $course->duration) }}</td>
                        <td>Rs. {{ number_format((float) $course->fee, 2) }}</td>
                        <td><span class="tag">{{ $course->difficulty }}</span></td>
                        <td><span class="tag">{{ $course->students_count }}</span></td>
                        <td><span class="tag {{ $course->is_active ? 'active' : 'inactive' }}">{{ $course->is_active ? '● Active' : '○ Inactive' }}</span></td>
                        <td><div class="actions"><a class="icon-link" href="{{ route('courses.show', $course) }}">View</a><a class="icon-link" href="{{ route('courses.edit', $course) }}">Edit</a><x-delete-form :action="route('courses.destroy', $course)" /></div></td>
                    </tr>
                @empty
                    <tr><td colspan="7">No courses found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination" id="course-pagination">{{ $courses->links() }}</div>
</section>
@endsection

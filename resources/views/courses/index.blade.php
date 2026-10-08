@extends('layouts.management')
@section('title', 'Courses')
@section('content')
<div class="page-heading"><div><div class="eyebrow">Learning catalogue</div><h1>Course catalogue</h1><p>Manage the programs offered by your institute.</p></div><a class="btn btn-primary" href="{{ route('courses.create') }}">＋ &nbsp;Add course</a></div>
<section class="panel">
    <form class="toolbar" method="GET" action="{{ route('courses.index') }}">
        <div class="search"><span>⌕</span><input type="search" name="search" value="{{ request('search') }}" placeholder="Search courses…" aria-label="Search courses"></div>
        <select class="filter-select" name="difficulty" aria-label="Filter by difficulty" onchange="this.form.submit()"><option value="">All levels</option>@foreach(['Easy', 'Medium', 'Hard'] as $level)<option value="{{ $level }}" @selected(request('difficulty') === $level)>{{ $level }}</option>@endforeach</select>
        <select class="filter-select" name="status" aria-label="Filter by status" onchange="this.form.submit()"><option value="">All statuses</option><option value="active" @selected(request('status') === 'active')>Active</option><option value="inactive" @selected(request('status') === 'inactive')>Inactive</option></select>
        <button class="btn btn-light btn-small" type="submit">Apply</button>
        <div class="result-count">{{ $courses->total() }} {{ Str::plural('course', $courses->total()) }}</div>
    </form>
    @if($courses->count())<div class="table-wrap"><table><thead><tr><th>Course</th><th>Duration</th><th>Fee</th><th>Level</th><th>Students</th><th>Status</th><th>Actions</th></tr></thead><tbody>
        @foreach($courses as $course)<tr><td><div class="person"><div class="avatar">{{ Str::upper(Str::substr($course->name, 0, 1)) }}</div><div><div class="person-name">{{ $course->name }}</div><div class="person-sub">{{ Str::limit($course->description ?: 'No description', 54) }}</div></div></div></td><td>{{ $course->duration }} {{ Str::plural('week', $course->duration) }}</td><td>Rs. {{ number_format((float) $course->fee, 2) }}</td><td><span class="tag">{{ $course->difficulty }}</span></td><td><span class="tag">{{ $course->students_count }}</span></td><td><span class="tag {{ $course->is_active ? 'active' : 'inactive' }}">{{ $course->is_active ? '● Active' : '○ Inactive' }}</span></td><td><div class="actions"><a class="icon-link" href="{{ route('courses.show', $course) }}">View</a><a class="icon-link" href="{{ route('courses.edit', $course) }}">Edit</a><form method="POST" action="{{ route('courses.destroy', $course) }}" onsubmit="return confirm('Remove {{ addslashes($course->name) }} from the catalogue?')">@csrf @method('DELETE')<button class="icon-link" style="border:0;background:none;cursor:pointer" type="submit">Delete</button></form></div></td></tr>@endforeach
    </tbody></table></div><div class="pagination">{{ $courses->links() }}</div>
    @else<div class="empty"><div class="empty-icon">◇</div><h3>{{ request('search') || request('difficulty') || request('status') ? 'No courses match these filters' : 'Your catalogue is ready' }}</h3><p>{{ request('search') || request('difficulty') || request('status') ? 'Adjust your search or filters and try again.' : 'Add the first course offered by your institute.' }}</p>@unless(request('search') || request('difficulty') || request('status'))<a class="btn btn-primary" href="{{ route('courses.create') }}">＋ &nbsp;Add first course</a>@endunless</div>@endif
</section>
@endsection

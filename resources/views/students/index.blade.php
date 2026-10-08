@extends('layouts.management')
@section('title', 'Students')
@section('content')
<div class="page-heading"><div><div class="eyebrow">People & learning</div><h1>Student directory</h1><p>Keep student information organized and up to date.</p></div><a class="btn btn-primary" href="{{ route('students.create') }}">＋ &nbsp;Add student</a></div>
<section class="panel">
    <form class="toolbar" method="GET" action="{{ route('students.index') }}">
        <div class="search"><span>⌕</span><input type="search" name="search" value="{{ request('search') }}" placeholder="Search name, email or phone…" aria-label="Search students"></div>
        <div class="result-count">{{ $students->total() }} {{ Str::plural('student', $students->total()) }}</div>
    </form>
    @if($students->count())
    <div class="table-wrap"><table><thead><tr><th>Student</th><th>Phone</th><th>Courses</th><th>Date of birth</th><th>Added</th><th>Actions</th></tr></thead><tbody>
        @foreach($students as $student)<tr>
            <td><div class="person"><div class="avatar">{{ Str::upper(Str::substr($student->name, 0, 1)) }}</div><div><div class="person-name">{{ $student->name }}</div><div class="person-sub">{{ $student->email }}</div></div></div></td>
            <td>{{ $student->phone }}</td><td><span class="tag">{{ $student->courses_count }}</span></td><td>{{ $student->date_of_birth?->format('M j, Y') ?? '—' }}</td><td>{{ $student->created_at->format('M j, Y') }}</td>
            <td><div class="actions"><a class="icon-link" href="{{ route('students.show', $student) }}">View</a><a class="icon-link" href="{{ route('students.edit', $student) }}">Edit</a><form method="POST" action="{{ route('students.destroy', $student) }}" onsubmit="return confirm('Remove {{ addslashes($student->name) }} from the directory?')">@csrf @method('DELETE')<button class="icon-link" style="border:0;background:none;cursor:pointer" type="submit">Delete</button></form></div></td>
        </tr>@endforeach
    </tbody></table></div>
    <div class="pagination">{{ $students->links() }}</div>
    @else
    <div class="empty"><div class="empty-icon">♧</div><h3>{{ request('search') ? 'No students found' : 'Your directory is ready' }}</h3><p>{{ request('search') ? 'Try a different name, email or phone number.' : 'Add your first student to start building the directory.' }}</p>@unless(request('search'))<a class="btn btn-primary" href="{{ route('students.create') }}">＋ &nbsp;Add first student</a>@endunless</div>
    @endif
</section>
@endsection

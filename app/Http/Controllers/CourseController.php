<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $courses = Course::query()
            ->when($user->role !== 'admin', fn ($query) => $query->where('user_id', $user->id))
            ->withCount('students')
            ->when($request->string('search')->trim()->value(), function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('difficulty'), fn ($query) => $query->where('difficulty', $request->input('difficulty')))
            ->when($request->filled('status'), fn ($query) => $query->where('is_active', $request->input('status') === 'active'))
            ->latest()->paginate(10)->withQueryString();

        return view('courses.index', compact('courses'));
    }

    public function search(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'difficulty' => ['nullable', 'in:Easy,Medium,Hard'],
            'status' => ['nullable', 'in:active,inactive'],
        ]);
        $user = $request->user();
        $search = trim($filters['search'] ?? '');

        $courses = Course::query()
            ->when($user->role !== 'admin', fn ($query) => $query->where('user_id', $user->id))
            ->when($search !== '', fn ($query) => $query->where('name', 'like', "%{$search}%"))
            ->when(isset($filters['difficulty']), fn ($query) => $query->where('difficulty', $filters['difficulty']))
            ->when(isset($filters['status']), fn ($query) => $query->where('is_active', $filters['status'] === 'active'))
            ->withCount('students')
            ->orderBy('name')
            ->get(['id', 'name', 'duration', 'fee', 'difficulty', 'is_active']);

        return response()->json(['courses' => $courses]);
    }

    public function create()
    {
        return view('courses.create', ['course' => new Course]);
    }

    public function store(Request $request)
    {
        $course = $request->user()->courses()->create($request->validate($this->rules()));

        return redirect()->route('courses.index')->with('success', "{$course->name} was added to the course catalogue.");
    }

    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);
        $course->load('students');
        $availableStudents = $course->is_active
            ? Student::query()->whereDoesntHave('courses', fn ($query) => $query->whereKey($course->id))->orderBy('name')->get()
            : collect();

        return view('courses.show', compact('course', 'availableStudents'));
    }

    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);
        $course->update($request->validate($this->rules()));

        return redirect()->route('courses.show', $course)->with('success', 'Course details were updated.');
    }

    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);
        $course->delete();

        return redirect()->route('courses.index')->with('success', 'Course was removed.');
    }

    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'duration' => ['required', 'integer', 'min:1', 'max:520'],
            'fee' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'difficulty' => ['required', 'in:Easy,Medium,Hard'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}

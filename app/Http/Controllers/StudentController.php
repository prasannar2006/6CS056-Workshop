<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $students = Student::query()->withCount(['courses' => function ($query) use ($request) {
            if ($request->user()->role !== 'admin') {
                $query->where('courses.user_id', $request->user()->id);
            }
        }])
            ->when($request->string('search')->trim()->value(), function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest()->paginate(10)->withQueryString();

        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create', ['student' => new Student]);
    }

    public function store(Request $request)
    {
        $student = Student::create($request->validate($this->rules()));

        return redirect()->route('students.index')->with('success', "{$student->name} was added to the student directory.");
    }

    public function show(Student $student)
    {
        $user = request()->user();
        $visibleCourses = fn ($query) => $query
            ->when($user->role !== 'admin', fn ($query) => $query->where('courses.user_id', $user->id))
            ->orderBy('name');
        $student->load(['courses' => $visibleCourses]);
        $availableCourses = Course::query()
            ->where('is_active', true)
            ->when($user->role !== 'admin', fn ($query) => $query->where('user_id', $user->id))
            ->whereDoesntHave('students', fn ($query) => $query->whereKey($student->id))
            ->orderBy('name')->get();

        return view('students.show', compact('student', 'availableCourses'));
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $student->update($request->validate($this->rules($student)));

        return redirect()->route('students.show', $student)->with('success', 'Student details were updated.');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student was removed.');
    }

    private function rules(?Student $student = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('students')->ignore($student?->id)],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
        ];
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $students = Student::query()
            ->with('courses:id,name')
            ->when($request->filled('search'), fn ($query) => $query->where(function ($query) use ($request) {
                $term = $request->string('search')->trim()->value();
                $query->where('name', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%");
            }))
            ->latest()->paginate(min(max($request->integer('per_page', 15), 1), 100));

        return response()->json($students);
    }

    public function store(Request $request)
    {
        $student = Student::create($this->validated($request));

        return response()->json($student->load('courses'), 201);
    }

    public function show(Student $student)
    {
        return response()->json($student->load('courses'));
    }

    public function update(Request $request, Student $student)
    {
        $student->update($this->validated($request, $student));

        return response()->json($student->fresh()->load('courses'));
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return response()->json(['message' => 'Student deleted.']);
    }

    private function validated(Request $request, ?Student $student = null): array
    {
        $required = $student ? 'sometimes' : 'required';

        return $request->validate([
            'name' => [$required, 'string', 'max:255'],
            'email' => [$required, 'email', 'max:255', Rule::unique('students')->ignore($student)],
            'phone' => [$required, 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
        ]);
    }
}

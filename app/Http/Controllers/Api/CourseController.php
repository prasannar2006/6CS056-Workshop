<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $courses = Course::query()
            ->withCount('students')
            ->when($request->filled('search'), fn ($query) => $query->where('name', 'like', '%'.$request->string('search')->trim()->value().'%'))
            ->when($request->filled('difficulty'), fn ($query) => $query->where('difficulty', $request->input('difficulty')))
            ->when($request->has('is_active'), fn ($query) => $query->where('is_active', $request->boolean('is_active')))
            ->latest()->paginate(min(max($request->integer('per_page', 15), 1), 100));

        return response()->json($courses);
    }

    public function store(Request $request)
    {
        $course = Course::create($this->validated($request));

        return response()->json($course, 201);
    }

    public function show(Course $course)
    {
        return response()->json($course->load('students:id,name,email'));
    }

    public function update(Request $request, Course $course)
    {
        $course->update($this->validated($request, true));

        return response()->json($course->fresh()->loadCount('students'));
    }

    public function destroy(Course $course)
    {
        $course->delete();

        return response()->json(['message' => 'Course deleted.']);
    }

    private function validated(Request $request, bool $partial = false): array
    {
        $required = $partial ? 'sometimes' : 'required';

        return $request->validate([
            'name' => [$required, 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'duration' => [$required, 'integer', 'min:1', 'max:520'],
            'fee' => [$required, 'numeric', 'min:0', 'max:99999999.99'],
            'difficulty' => [$required, 'in:Easy,Medium,Hard'],
            'is_active' => [$required, 'boolean'],
        ]);
    }
}

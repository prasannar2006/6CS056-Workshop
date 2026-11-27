<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\StoreStudentRequest;
use App\Http\Requests\Student\UpdateStudentRequest;
use App\Http\Resources\StudentResource;
use App\Models\Student;
use Illuminate\Http\Request;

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

        return StudentResource::collection($students);
    }

    public function store(StoreStudentRequest $request)
    {
        $student = Student::create($request->validated());

        return (new StudentResource($student->load('courses:id,name')))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Student $student)
    {
        return new StudentResource($student->load('courses:id,name'));
    }

    public function update(UpdateStudentRequest $request, Student $student)
    {
        $student->update($request->validated());

        return new StudentResource($student->fresh()->load('courses:id,name'));
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return response()->noContent();
    }
}

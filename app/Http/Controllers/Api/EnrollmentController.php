<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Student;

class EnrollmentController extends Controller
{
    public function index(Student $student)
    {
        return response()->json($student->courses()->orderBy('name')->get());
    }

    public function store(Student $student, Course $course)
    {
        if (! $course->is_active) {
            return response()->json(['message' => 'This course is not accepting enrollments.'], 422);
        }

        $student->courses()->syncWithoutDetaching([$course->id]);

        return response()->json(['message' => 'Student enrolled.', 'student_id' => $student->id, 'course_id' => $course->id], 201);
    }

    public function destroy(Student $student, Course $course)
    {
        $student->courses()->detach($course->id);

        return response()->json(['message' => 'Student unenrolled.']);
    }
}

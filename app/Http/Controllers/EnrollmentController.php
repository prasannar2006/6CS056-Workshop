<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class EnrollmentController extends Controller
{
    public function enrollStudent(Request $request, Student $student)
    {
        $validated = $request->validate([
            'course_id' => [
                'required',
                'integer',
                Rule::exists('courses', 'id')->where('is_active', true),
                Rule::unique('course_student', 'course_id')->where('student_id', $student->id),
            ],
        ]);

        $course = Course::findOrFail($validated['course_id']);
        Gate::authorize('manage-course', $course);

        $student->courses()->attach($course->id);

        return back()->with('success', 'Student enrolled in the course.');
    }

    public function unenrollStudent(Student $student, Course $course)
    {
        Gate::authorize('manage-course', $course);
        $student->courses()->detach($course->id);

        return back()->with('success', 'Student was removed from the course.');
    }

    public function enrollCourse(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);
        abort_unless($course->is_active, 422, 'This course is not accepting enrollments.');

        $validated = $request->validate([
            'student_id' => [
                'required',
                'integer',
                Rule::exists('students', 'id'),
                Rule::unique('course_student', 'student_id')->where('course_id', $course->id),
            ],
        ]);

        $course->students()->attach($validated['student_id']);

        return back()->with('success', 'Student enrolled in the course.');
    }

    public function unenrollCourse(Course $course, Student $student)
    {
        Gate::authorize('manage-course', $course);
        $course->students()->detach($student->id);

        return back()->with('success', 'Student was removed from the course.');
    }
}

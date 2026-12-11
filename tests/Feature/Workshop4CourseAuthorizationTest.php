<?php

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Database\Seeders\AdminSeeder;

function workshop4CourseData(array $overrides = []): array
{
    return array_merge([
        'name' => 'Laravel Essentials',
        'description' => 'Learn Laravel MVC',
        'duration' => 6,
        'fee' => 12000,
        'difficulty' => 'Easy',
        'is_active' => true,
    ], $overrides);
}

it('shows only a regular users own courses and records the signed-in owner on create', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $ownCourse = $owner->courses()->create(workshop4CourseData(['name' => 'My Course']));
    $otherCourse = $other->courses()->create(workshop4CourseData(['name' => 'Other Course']));

    $this->actingAs($owner)->get('/courses')->assertOk()->assertSee('My Course')->assertDontSee('Other Course');

    $this->actingAs($owner)->post('/courses', workshop4CourseData([
        'name' => 'Created by me',
        'user_id' => $other->id,
    ]))->assertRedirect(route('courses.index'));

    $created = Course::where('name', 'Created by me')->firstOrFail();
    expect($created->user_id)->toBe($owner->id)
        ->and($ownCourse->fresh()->user_id)->toBe($owner->id)
        ->and($otherCourse->fresh()->user_id)->toBe($other->id);
});

it('blocks another regular user from showing editing updating or deleting a course', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $course = $owner->courses()->create(workshop4CourseData());

    $this->actingAs($other)->get("/courses/{$course->id}")->assertForbidden();
    $this->get("/courses/{$course->id}/edit")->assertForbidden();
    $this->put("/courses/{$course->id}", workshop4CourseData(['name' => 'Tampered']))->assertForbidden();
    $this->delete("/courses/{$course->id}")->assertForbidden();

    expect($course->fresh())->not->toBeNull()
        ->and($course->fresh()->name)->toBe('Laravel Essentials');
});

it('allows a course owner to view edit and delete their course', function () {
    $owner = User::factory()->create();
    $course = $owner->courses()->create(workshop4CourseData());

    $this->actingAs($owner)->get("/courses/{$course->id}")->assertOk();
    $this->get("/courses/{$course->id}/edit")->assertOk();
    $this->put("/courses/{$course->id}", workshop4CourseData(['name' => 'Updated course']))
        ->assertRedirect(route('courses.show', $course));
    $this->delete("/courses/{$course->id}")->assertRedirect(route('courses.index'));

    $this->assertDatabaseMissing('courses', ['id' => $course->id]);
});

it('allows an administrator to see and manage every course and student', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $owner = User::factory()->create();
    $course = $owner->courses()->create(workshop4CourseData());
    $student = Student::create([
        'name' => 'Shared Student',
        'email' => 'shared@example.test',
        'phone' => '9800000000',
        'address' => null,
        'date_of_birth' => null,
    ]);

    $this->actingAs($admin)->get('/courses')->assertOk()->assertSee('Laravel Essentials');
    $this->get("/courses/{$course->id}")->assertOk();
    $this->put("/courses/{$course->id}", workshop4CourseData(['name' => 'Admin updated']))
        ->assertRedirect(route('courses.show', $course));
    $this->get('/students')->assertOk()->assertSee('student-table-body')->assertDontSee('Shared Student');
    $this->get("/students/{$student->id}")->assertOk();
});

it('shows shared students to every user but only shows that users courses on the student page', function () {
    $first = User::factory()->create();
    $second = User::factory()->create();
    $student = Student::create([
        'name' => 'Institute Student',
        'email' => 'institute@example.test',
        'phone' => '9800000001',
        'address' => null,
        'date_of_birth' => null,
    ]);
    $firstCourse = $first->courses()->create(workshop4CourseData(['name' => 'First private course']));
    $secondCourse = $second->courses()->create(workshop4CourseData(['name' => 'Second private course']));
    $student->courses()->attach([$firstCourse->id, $secondCourse->id]);

    $this->actingAs($first)->get("/students/{$student->id}")
        ->assertOk()->assertSee('Institute Student')->assertSee('First private course')->assertDontSee('Second private course');
    $this->actingAs($second)->get("/students/{$student->id}")
        ->assertOk()->assertSee('Institute Student')->assertSee('Second private course')->assertDontSee('First private course');
});

it('denies course enrollment changes when the user does not own the course', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $course = $owner->courses()->create(workshop4CourseData());
    $student = Student::create([
        'name' => 'Shared Student',
        'email' => 'enrollment@example.test',
        'phone' => '9800000002',
        'address' => null,
        'date_of_birth' => null,
    ]);

    $this->actingAs($other)->post("/students/{$student->id}/courses", ['course_id' => $course->id])->assertForbidden();
    $this->post("/courses/{$course->id}/students", ['student_id' => $student->id])->assertForbidden();
    $this->delete("/students/{$student->id}/courses/{$course->id}")->assertForbidden();
    $this->delete("/courses/{$course->id}/students/{$student->id}")->assertForbidden();

    $this->assertDatabaseMissing('course_student', ['student_id' => $student->id, 'course_id' => $course->id]);
});

it('seeds an administrator and assigns legacy ownerless courses to that account', function () {
    $legacyCourse = Course::create(workshop4CourseData(['name' => 'Legacy course']));

    $this->seed(AdminSeeder::class);

    $admin = User::where('email', 'admin@example.com')->firstOrFail();
    expect($admin->role)->toBe('admin')
        ->and(password_verify('Admin@123', $admin->password))->toBeTrue()
        ->and($legacyCourse->fresh()->user_id)->toBe($admin->id);
});

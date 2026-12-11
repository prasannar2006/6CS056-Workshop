<?php

use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Support\Facades\DB;

function workshop5CourseData(array $overrides = []): array
{
    return array_merge([
        'name' => 'Laravel Foundations',
        'description' => 'Course description',
        'duration' => 6,
        'fee' => 12000,
        'difficulty' => 'Easy',
        'is_active' => true,
    ], $overrides);
}

function workshop5StudentData(array $overrides = []): array
{
    return array_merge([
        'name' => 'Workshop Student',
        'email' => 'workshop-student@example.test',
        'phone' => '9800000000',
        'address' => null,
        'date_of_birth' => null,
    ], $overrides);
}

it('searches only the signed-in regular users courses by name', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $ownMatch = $owner->courses()->create(workshop5CourseData(['name' => 'Laravel for Staff']));
    $owner->courses()->create(workshop5CourseData(['name' => 'PHP Basics']));
    $other->courses()->create(workshop5CourseData(['name' => 'Laravel for Admin']));

    $response = $this->actingAs($owner)->getJson('/courses/search?search=laravel');

    $response->assertOk()->assertJsonCount(1, 'courses')->assertJsonPath('courses.0.id', $ownMatch->id);
});

it('allows an administrator to search courses owned by different users', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $owner = User::factory()->create();
    $course = $owner->courses()->create(workshop5CourseData(['name' => 'Laravel for Admin']));

    $this->actingAs($admin)->getJson('/courses/search?search=Laravel')
        ->assertOk()->assertJsonPath('courses.0.id', $course->id);
});

it('returns a useful empty course search result', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->getJson('/courses/search?search=missing')
        ->assertOk()->assertExactJson(['courses' => []]);
});

it('returns the student page without querying student records', function () {
    $user = User::factory()->create();
    $studentQueries = 0;
    DB::listen(function (QueryExecuted $query) use (&$studentQueries) {
        if (str_contains(strtolower($query->sql), ' from "students"') || str_contains(strtolower($query->sql), ' from `students`')) {
            $studentQueries++;
        }
    });

    $this->actingAs($user)->get('/students')->assertOk()->assertSee('student-table-body');

    expect($studentQueries)->toBe(0);
});

it('loads student records as JSON in pages of ten and clamps an oversized page', function () {
    $user = User::factory()->create();
    foreach (range(1, 23) as $number) {
        Student::create(workshop5StudentData([
            'name' => "Student {$number}",
            'email' => "student{$number}@example.test",
        ]));
    }

    $firstPage = $this->actingAs($user)->getJson('/students/data?page=1');
    $firstPage->assertOk()->assertJsonCount(10, 'students')
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 3)
        ->assertJsonPath('total', 23);

    $thirdPage = $this->getJson('/students/data?page=99');
    $thirdPage->assertOk()->assertJsonCount(3, 'students')
        ->assertJsonPath('current_page', 3)
        ->assertJsonPath('last_page', 3);
});

it('searches shared students by name email or phone and reports a single result', function () {
    $user = User::factory()->create();
    Student::create(workshop5StudentData([
        'name' => 'Jordan Example',
        'email' => 'jordan@example.test',
        'phone' => '9801234567',
    ]));
    Student::create(workshop5StudentData([
        'name' => 'Taylor Example',
        'email' => 'taylor@example.test',
        'phone' => '9810000000',
    ]));

    $this->actingAs($user)->getJson('/students/data?search=980123&page=1')
        ->assertOk()->assertJsonCount(1, 'students')
        ->assertJsonPath('students.0.name', 'Jordan Example')
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 1)
        ->assertJsonPath('total', 1);
});

it('returns an empty student result with page one when nothing matches', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->getJson('/students/data?search=missing')
        ->assertOk()->assertJsonCount(0, 'students')
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 1)
        ->assertJsonPath('total', 0);
});

it('limits course counts in student data to courses the regular user may see', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();
    $student = Student::create(workshop5StudentData());
    $ownCourse = $user->courses()->create(workshop5CourseData());
    $otherCourse = $other->courses()->create(workshop5CourseData(['name' => 'Private Course']));
    $student->courses()->attach([$ownCourse->id, $otherCourse->id]);

    $this->actingAs($user)->getJson('/students/data')
        ->assertOk()->assertJsonPath('students.0.courses_count', 1);
});

it('requires authentication for both search endpoints', function () {
    $this->getJson('/courses/search?search=Laravel')->assertUnauthorized();
    $this->getJson('/students/data')->assertUnauthorized();
});

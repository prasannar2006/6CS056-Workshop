<?php

it('serves the student REST resource with validation and resource JSON', function () {
    $create = $this->postJson('/api/students', [
        'name' => 'Asha Example',
        'email' => 'asha@example.test',
        'phone' => '9800000000',
        'address' => 'Kathmandu',
        'date_of_birth' => '2002-03-15',
    ]);

    $create->assertCreated()
        ->assertJsonPath('data.name', 'Asha Example')
        ->assertJsonPath('data.email', 'asha@example.test');

    $studentId = $create->json('data.id');
    $this->getJson('/api/students')->assertOk()->assertJsonPath('data.0.id', $studentId);
    $this->getJson("/api/students/{$studentId}")->assertOk()->assertJsonPath('data.phone', '9800000000');
    $this->patchJson("/api/students/{$studentId}", ['phone' => '9811111111'])
        ->assertOk()->assertJsonPath('data.phone', '9811111111');
    $this->deleteJson("/api/students/{$studentId}")->assertNoContent();
});

it('returns JSON validation errors for invalid student data', function () {
    $this->postJson('/api/students', [
        'name' => 'Invalid Student',
        'email' => 'not-an-email',
        'phone' => '9800000000',
    ])->assertUnprocessable()->assertJsonValidationErrors('email');
});

it('serves the course REST resource with validation and resource JSON', function () {
    $create = $this->postJson('/api/courses', [
        'name' => 'Laravel Basics',
        'description' => 'Introduction to Laravel MVC',
        'duration' => 6,
        'fee' => 12000,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $create->assertCreated()
        ->assertJsonPath('data.name', 'Laravel Basics')
        ->assertJsonPath('data.difficulty', 'Easy');

    $courseId = $create->json('data.id');
    $this->getJson('/api/courses')->assertOk()->assertJsonPath('data.0.id', $courseId);
    $this->getJson("/api/courses/{$courseId}")->assertOk()->assertJsonPath('data.duration', 6);
    $this->patchJson("/api/courses/{$courseId}", ['fee' => 15000])->assertOk()->assertJsonPath('data.fee', '15000.00');
    $this->deleteJson("/api/courses/{$courseId}")->assertNoContent();
});

it('returns a not-found response for unknown API models', function () {
    $this->getJson('/api/students/999999')->assertNotFound();
    $this->getJson('/api/courses/999999')->assertNotFound();
});

<?php

beforeEach(function () {
    config(['services.training_api.token' => 'workshop-test-token']);
});

function workshop3ApiHeaders(): array
{
    return ['Authorization' => 'Bearer workshop-test-token'];
}

it('serves the student REST resource with validation and resource JSON', function () {
    $create = $this->postJson('/api/students', [
        'name' => 'Asha Example',
        'email' => 'asha@example.test',
        'phone' => '9800000000',
        'address' => 'Kathmandu',
        'date_of_birth' => '2002-03-15',
    ], workshop3ApiHeaders());

    $create->assertCreated()
        ->assertJsonPath('data.name', 'Asha Example')
        ->assertJsonPath('data.email', 'asha@example.test');

    $studentId = $create->json('data.id');
    $this->getJson('/api/students', workshop3ApiHeaders())->assertOk()->assertJsonPath('data.0.id', $studentId);
    $this->getJson("/api/students/{$studentId}", workshop3ApiHeaders())->assertOk()->assertJsonPath('data.phone', '9800000000');
    $this->patchJson("/api/students/{$studentId}", ['phone' => '9811111111'], workshop3ApiHeaders())
        ->assertOk()->assertJsonPath('data.phone', '9811111111');
    $this->deleteJson("/api/students/{$studentId}", [], workshop3ApiHeaders())->assertNoContent();
});

it('returns JSON validation errors for invalid student data', function () {
    $this->postJson('/api/students', [
        'name' => 'Invalid Student',
        'email' => 'not-an-email',
        'phone' => '9800000000',
    ], workshop3ApiHeaders())->assertUnprocessable()->assertJsonValidationErrors('email');
});

it('serves the course REST resource with validation and resource JSON', function () {
    $create = $this->postJson('/api/courses', [
        'name' => 'Laravel Basics',
        'description' => 'Introduction to Laravel MVC',
        'duration' => 6,
        'fee' => 12000,
        'difficulty' => 'Easy',
        'is_active' => true,
    ], workshop3ApiHeaders());

    $create->assertCreated()
        ->assertJsonPath('data.name', 'Laravel Basics')
        ->assertJsonPath('data.difficulty', 'Easy');

    $courseId = $create->json('data.id');
    $this->getJson('/api/courses', workshop3ApiHeaders())->assertOk()->assertJsonPath('data.0.id', $courseId);
    $this->getJson("/api/courses/{$courseId}", workshop3ApiHeaders())->assertOk()->assertJsonPath('data.duration', 6);
    $this->patchJson("/api/courses/{$courseId}", ['fee' => 15000], workshop3ApiHeaders())->assertOk()->assertJsonPath('data.fee', '15000.00');
    $this->deleteJson("/api/courses/{$courseId}", [], workshop3ApiHeaders())->assertNoContent();
});

it('returns a not-found response for unknown API models', function () {
    $this->getJson('/api/students/999999', workshop3ApiHeaders())->assertNotFound();
    $this->getJson('/api/courses/999999', workshop3ApiHeaders())->assertNotFound();
});

it('requires a configured valid API bearer token', function () {
    config(['services.training_api.token' => '']);
    $this->getJson('/api/students')->assertServiceUnavailable();

    config(['services.training_api.token' => 'workshop-test-token']);
    $this->getJson('/api/students')->assertUnauthorized();
});

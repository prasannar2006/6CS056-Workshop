<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

it('registers a normal user, hashes the password, and ignores a submitted admin role', function () {
    $sessionId = session()->getId();

    $response = $this->post('/register', [
        'name' => 'New Staff',
        'email' => 'staff@example.test',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'admin',
    ]);

    $response->assertRedirect(route('students.index'));
    $this->assertAuthenticated();
    $this->assertNotSame($sessionId, session()->getId());

    $user = User::where('email', 'staff@example.test')->firstOrFail();
    expect($user->role)->toBe('user')
        ->and($user->password)->not->toBe('password123')
        ->and(Hash::check('password123', $user->password))->toBeTrue();
});

it('rejects malformed or duplicate registration data', function (array $data, array $errors) {
    if (($data['email'] ?? null) === 'taken@example.test') {
        User::factory()->create(['email' => 'taken@example.test']);
    }

    $this->post('/register', $data)->assertSessionHasErrors($errors);
})->with([
    'duplicate email' => [[
        'name' => 'Another Staff', 'email' => 'taken@example.test', 'password' => 'password123', 'password_confirmation' => 'password123',
    ], ['email']],
    'invalid email' => [[
        'name' => 'Another Staff', 'email' => 'not-an-email', 'password' => 'password123', 'password_confirmation' => 'password123',
    ], ['email']],
    'missing fields' => [[], ['name', 'email', 'password']],
    'password mismatch' => [[
        'name' => 'Another Staff', 'email' => 'other@example.test', 'password' => 'password123', 'password_confirmation' => 'different123',
    ], ['password']],
]);

it('logs in with valid credentials and rotates the session id', function () {
    $user = User::factory()->create(['password' => 'password123']);
    $this->get('/login');
    $oldSessionId = session()->getId();

    $this->post('/login', ['email' => $user->email, 'password' => 'password123'])
        ->assertRedirect(route('students.index'));

    $this->assertAuthenticatedAs($user);
    $this->assertNotSame($oldSessionId, session()->getId());
});

it('uses one generic login error for an unknown email or incorrect password', function () {
    $user = User::factory()->create(['email' => 'known@example.test']);

    $wrongPassword = $this->from('/login')->post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);
    $wrongPassword->assertRedirect('/login')->assertSessionHasErrors(['email' => 'The email or password is incorrect.']);

    $unknownEmail = $this->from('/login')->post('/login', [
        'email' => 'unknown@example.test',
        'password' => 'wrong-password',
    ]);
    $unknownEmail->assertRedirect('/login')->assertSessionHasErrors(['email' => 'The email or password is incorrect.']);
    $this->assertGuest();
});

it('logs out and blocks a previously protected page', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post('/logout')->assertRedirect(route('home'));
    $this->assertGuest();
    $this->get('/students')->assertRedirect(route('login'));
    $this->get('/courses')->assertRedirect(route('login'));
});

it('shows the login and registration pages to guests', function () {
    $this->get('/login')->assertOk()->assertSee('Log in to your account');
    $this->get('/register')->assertOk()->assertSee('Create your account');
});

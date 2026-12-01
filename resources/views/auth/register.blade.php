@extends('layouts.app')
@section('title', 'Register')
@section('content')
<div class="auth-wrap">
    <section class="panel auth-card">
        <div class="eyebrow">Staff access</div>
        <h1>Create your account</h1>
        <p class="auth-copy">Register to manage institute students and your courses.</p>

        @if($errors->any())
            <div class="auth-error" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('register.store') }}" class="auth-form">
            @csrf
            <div class="field">
                <label for="name">Name</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" maxlength="255" required autofocus>
                @error('name')<span class="error">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="email">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>
                @error('email')<span class="error">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required>
                @error('password')<span class="error">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="password_confirmation">Confirm password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required>
            </div>
            <button class="btn btn-primary auth-submit" type="submit">Create account</button>
        </form>
        <p class="auth-switch">Already registered? <a href="{{ route('login') }}">Log in</a></p>
    </section>
</div>
@endsection

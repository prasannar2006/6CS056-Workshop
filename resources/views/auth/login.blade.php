@extends('layouts.app')
@section('title', 'Log in')
@section('content')
<div class="auth-wrap">
    <section class="panel auth-card">
        <div class="eyebrow">Welcome back</div>
        <h1>Log in to your account</h1>
        <p class="auth-copy">Manage students and the courses you own.</p>

        @if($errors->any())
            <div class="auth-error" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="auth-form">
            @csrf
            <div class="field">
                <label for="email">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
                @error('email')<span class="error">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required>
                @error('password')<span class="error">{{ $message }}</span>@enderror
            </div>
            <button class="btn btn-primary auth-submit" type="submit">Log in</button>
        </form>
        <p class="auth-switch">New to Northstar? <a href="{{ route('register') }}">Create an account</a></p>
    </section>
</div>
@endsection

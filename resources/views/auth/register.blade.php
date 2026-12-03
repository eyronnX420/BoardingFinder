
@extends('layouts.guest')

@section('title', 'Create account')

@section('content')
<span class="auth-kicker">FIND YOUR PLACE TO CALL HOME</span>

<h1>Create an account</h1>
<p class="note">Join BoardingFinder and discover your next place to call home.</p>

@include('partials.messages')

<form method="POST" action="{{ route('register') }}">
    @csrf

    <div class="field">
        <label for="name">Full name</label>
        <input
            id="name"
            name="name"
            type="text"
            value="{{ old('name') }}"
            placeholder="Enter your full name"
            autocomplete="name"
            required
        >
    </div>

    <div class="field">
        <label for="email">Email address</label>
        <input
            id="email"
            name="email"
            type="email"
            value="{{ old('email') }}"
            placeholder="you@example.com"
            autocomplete="email"
            required
        >
    </div>

    <div class="field">
        <label for="password">Password</label>
        <div class="password-wrap">
            <input
                id="password"
                name="password"
                type="password"
                placeholder="Create a password"
                minlength="8"
                autocomplete="new-password"
                required
            >
            <button
                class="password-toggle"
                type="button"
                data-target="password"
                aria-label="Show password"
                aria-pressed="false"
            >
                <i class="fa-regular fa-eye" aria-hidden="true"></i>
            </button>
        </div>
        <small class="field-help">Use at least 8 characters.</small>
    </div>

    <div class="field">
        <label for="password_confirmation">Confirm password</label>
        <div class="password-wrap">
            <input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                placeholder="Confirm your password"
                minlength="8"
                autocomplete="new-password"
                required
            >
            <button
                class="password-toggle"
                type="button"
                data-target="password_confirmation"
                aria-label="Show password"
                aria-pressed="false"
            >
                <i class="fa-regular fa-eye" aria-hidden="true"></i>
            </button>
        </div>
    </div>

    <button class="btn auth-submit" type="submit">
        Create account <i class="fa-solid fa-arrow-right"></i>
    </button>
</form>

<p class="note auth-switch">
    Already have an account?
    <a class="link-more" href="{{ route('login') }}">Log in</a>
</p>
@endsection

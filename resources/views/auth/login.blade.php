
@extends('layouts.guest')

@section('title', 'Log in')

@section('content')

<div class="auth-heading">
    <span class="auth-step">WELCOME BACK</span>
    <h1>Log in to your account</h1>
    <p>Choose your account type and enter your details.</p>
</div>

@include('partials.messages')

<form method="POST" action="{{ route('login') }}" class="auth-form">
    @csrf

    <div class="field">
        <label for="account_type">Account type</label>

        <div class="auth-input">
            <i class="fa-solid fa-users"></i>

            <select id="account_type" name="account_type" required>
                <option value="renter" @selected(old('account_type', 'renter') === 'renter')>
                    Renter / Student
                </option>

                <option value="owner" @selected(old('account_type') === 'owner')>
                    Landlord
                </option>

                <option value="admin" @selected(old('account_type') === 'admin')>
                    Administrator
                </option>
            </select>
        </div>
    </div>

    <div class="field">
        <label for="email">Email address</label>

        <div class="auth-input">
            <i class="fa-regular fa-envelope"></i>

            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                autocomplete="username"
                placeholder="you@example.com"
                required
                autofocus
            >
        </div>
    </div>

    <div class="field">
        <label for="password">Password</label>

        <div class="auth-input">
            <i class="fa-solid fa-lock"></i>

            <input
                id="password"
                name="password"
                type="password"
                autocomplete="current-password"
                placeholder="Enter your password"
                required
            >

            <button
                class="password-toggle"
                type="button"
                data-password-toggle="password"
                aria-label="Show password"
            >
                <i class="fa-regular fa-eye"></i>
            </button>
        </div>
    </div>

    <div class="auth-links">
        <label class="remember-label">
            <input type="checkbox" name="remember" value="1">
            Remember me
        </label>

        <a class="link-more" href="{{ route('password.request') }}">
            Forgot password?
        </a>
    </div>

    <button class="btn auth-submit" type="submit">
        Log in <i class="fa-solid fa-arrow-right"></i>
    </button>
</form>

<p class="auth-switch">
    New to BoardingFinder?
    <a class="link-more" href="{{ route('register') }}">
        Create an account
    </a>
</p>

@endsection

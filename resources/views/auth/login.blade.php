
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

    
<div class="field role-field">
    <label>Account type</label>

    <div class="role-picker" role="radiogroup" aria-label="Account type">

        <label class="role-option">
            <input
                type="radio"
                name="account_type"
                value="renter"
                @checked(old('account_type', 'renter') === 'renter')
                required
            >
            <span class="role-card">
                <i class="fa-solid fa-user-graduate"></i>
                <strong>Renter</strong>
                <small>Student</small>
            </span>
        </label>

        <label class="role-option">
            <input
                type="radio"
                name="account_type"
                value="owner"
                @checked(old('account_type') === 'owner')
                required
            >
            <span class="role-card">
                <i class="fa-solid fa-house"></i>
                <strong>Landlord</strong>
                <small>Property owner</small>
            </span>
        </label>

        <label class="role-option">
            <input
                type="radio"
                name="account_type"
                value="admin"
                @checked(old('account_type') === 'admin')
                required
            >
            <span class="role-card">
                <i class="fa-solid fa-user-shield"></i>
                <strong>Admin</strong>
                <small>Administrator</small>
            </span>
        </label>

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

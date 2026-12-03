@extends('layouts.guest')
@section('title', 'Log in')
@section('content')
<span class="auth-kicker">YOUR NEXT PLACE STARTS HERE</span>
<h1>Welcome back</h1>
<p class="note">Log in to continue to your BoardingFinder account.</p>
@include('partials.messages')
<form method="POST" action="{{ route('login') }}">@csrf

<div class="login-type-selector">
    <p class="login-type-label">Choose account type</p>

    <div class="login-type-options">

        <label class="login-type-option">
            <input type="radio" name="login_type" value="user"
                @checked(old('login_type', 'user') === 'user')>
            <span class="login-type-choice">
                <i class="fa-solid fa-user"></i>
                User Login
            </span>
        </label>

        <label class="login-type-option">
            <input type="radio" name="login_type" value="admin"
                @checked(old('login_type') === 'admin')>
            <span class="login-type-choice">
                <i class="fa-solid fa-shield-halved"></i>
                Admin Login
            </span>
        </label>

    </div>
</div>

  <div class="field"><label for="email">Email address</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus></div>
  <div class="field">
    <label for="password">Password</label>
    <div class="password-wrap">
      <input id="password" name="password" type="password" autocomplete="current-password" required>
      <button class="password-toggle" type="button" id="togglePassword" aria-label="Show password" aria-pressed="false">
        <i class="fa-regular fa-eye" aria-hidden="true"></i>
      </button>
    </div>
  </div>
  <div class="auth-links"><label><input type="checkbox" name="remember" value="1"> Remember me</label><a class="link-more" href="{{ route('password.request') }}">Forgot password?</a></div>
  <button class="btn auth-submit" type="submit">Log in</button>
</form>
<p class="note auth-switch">New to BoardingFinder? <a class="link-more" href="{{ route('register') }}">Create an account</a></p>
@endsection

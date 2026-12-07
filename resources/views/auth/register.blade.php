@extends('layouts.guest')
@section('title', 'Create account')
@section('content')
<div class="auth-heading"><span class="auth-step">GET STARTED</span><h1>Create your account</h1><p>Join as a renter or landlord.</p></div>
@include('partials.messages')
<form method="POST" action="{{ route('register') }}" class="auth-form">@csrf
  <div class="field"><label for="name">Full name</label><div class="auth-input"><i class="fa-regular fa-user"></i><input id="name" name="name" value="{{ old('name') }}" autocomplete="name" placeholder="Your full name" required></div></div>
  <div class="field"><label for="account_type">Account type</label><div class="auth-input"><i class="fa-solid fa-users"></i><select id="account_type" name="account_type" required><option value="renter" @selected(old('account_type', 'renter') === 'renter')>Renter / Student</option><option value="owner" @selected(old('account_type') === 'owner')>Landlord</option></select></div></div>
  <div class="field"><label for="phone">Contact number <small>(required for landlords)</small></label><div class="auth-input"><i class="fa-solid fa-phone"></i><input id="phone" name="phone" value="{{ old('phone') }}" autocomplete="tel" placeholder="09XXXXXXXXX"></div></div>
  <div class="field"><label for="email">Email address</label><div class="auth-input"><i class="fa-regular fa-envelope"></i><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" placeholder="you@example.com" required></div></div>
  <div class="field"><label for="password">Password</label><div class="auth-input"><i class="fa-solid fa-lock"></i><input id="password" name="password" type="password" minlength="8" autocomplete="new-password" placeholder="At least 8 characters" required><button class="password-toggle" type="button" data-password-toggle="password" aria-label="Show password"><i class="fa-regular fa-eye"></i></button></div></div>
  <div class="field"><label for="password_confirmation">Confirm password</label><div class="auth-input"><i class="fa-solid fa-lock"></i><input id="password_confirmation" name="password_confirmation" type="password" minlength="8" autocomplete="new-password" placeholder="Re-enter your password" required><button class="password-toggle" type="button" data-password-toggle="password_confirmation" aria-label="Show password"><i class="fa-regular fa-eye"></i></button></div></div>
  <button class="btn auth-submit" type="submit">Create account <i class="fa-solid fa-arrow-right"></i></button>
</form>
<p class="auth-switch">Already have an account? <a class="link-more" href="{{ route('login') }}">Log in</a></p>
<script>
  const accountType = document.getElementById('account_type');
  const phoneInput = document.getElementById('phone');
  const syncPhoneRequirement = () => { phoneInput.required = accountType.value === 'owner'; };
  accountType.addEventListener('change', syncPhoneRequirement);
  syncPhoneRequirement();
</script>
@endsection
@extends('layouts.guest')
@section('title', 'Reset Password')
@section('content')
<h1>Reset password</h1>
@include('partials.messages')
<form method="POST" action="{{ route('password.update') }}">@csrf
  <input type="hidden" name="token" value="{{ $token }}">
  <div class="field" style="margin-bottom:12px"><label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email', $email) }}" required></div>
  <div class="field" style="margin-bottom:12px"><label for="password">New password (at least 8 characters)</label><input id="password" name="password" type="password" minlength="8" required></div>
  <div class="field" style="margin-bottom:12px"><label for="password_confirmation">Confirm new password</label><input id="password_confirmation" name="password_confirmation" type="password" minlength="8" required></div>
  <button class="btn" type="submit" style="width:100%">Reset Password</button>
</form>
@endsection

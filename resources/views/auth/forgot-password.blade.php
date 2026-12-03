@extends('layouts.guest')
@section('title', 'Forgot Password')
@section('content')
<h1>Forgot password</h1>
<p class="note">Enter your account email and we will send a reset link.</p>
@include('partials.messages')
<form method="POST" action="{{ route('password.email') }}">@csrf
  <div class="field" style="margin-bottom:12px"><label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus></div>
  <button class="btn" type="submit" style="width:100%">Send Reset Link</button>
</form>
<p class="note" style="text-align:center"><a class="link-more" href="{{ route('login') }}"><i class="fa-solid fa-arrow-left"></i> Back to log in</a></p>
@endsection

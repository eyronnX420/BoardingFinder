@extends('layouts.guest')

@section('title', 'Verify your email')

@section('content')
<div class="auth-heading">
    <span class="auth-step">ALMOST DONE</span>
    <h1>Verify your email address</h1>
    <p>We sent a verification link to {{ auth()->user()->email }}. Click it to start applying, messaging, or managing listings.</p>
</div>

@include('partials.messages')

<form method="POST" action="{{ route('verification.send') }}" class="auth-form">
    @csrf
    <button class="btn auth-submit" type="submit">Resend verification email</button>
</form>

<form method="POST" action="{{ route('logout') }}" class="auth-form" style="margin-top:10px">
    @csrf
    <button class="btn btn-outline auth-submit" type="submit">Log out</button>
</form>
@endsection

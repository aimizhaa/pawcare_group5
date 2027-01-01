@extends('layout')
@section('title','Register')
@section('content')
<div class="container sec"><div class="box mx-auto" style="max-width:680px">
<h2 class="text-center mb-4">@include('partials.logo') Create Customer Account</h2>
<p class="text-center text-muted">Register using your own email address, or sign up with Google.</p>
<form method="post" class="row g-3">@csrf
@include('partials.person-name')
<div class="col-12"><label class="form-label" for="email">Email Address</label><input class="form-control" type="email" name="email" id="email" value="{{ old('email') }}" required autocomplete="email"></div>
<div class="col-md-6"><label class="form-label" for="password">Choose a password (min. 8 characters)</label><input class="form-control" type="password" name="password" id="password" required minLength="8" autocomplete="new-password"></div>
<div class="col-md-6"><label class="form-label" for="password_confirmation">Confirm Password</label><input class="form-control" type="password" name="password_confirmation" id="password_confirmation" required minLength="8" autocomplete="new-password"></div>
<div class="col-12"><button class="btn btn-pc w-100">Create Account</button></div>
</form>
<div class="text-center text-muted small mt-3">or</div>
@include('partials.google-button',['intent'=>'register'])
<p class="mt-4 mb-0 text-center">Already registered? <a href="{{ route('login') }}">Log in</a></p>
</div></div>
@endsection

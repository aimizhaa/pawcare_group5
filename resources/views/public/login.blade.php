@extends('layout')
@section('title','Login')
@section('content')
@php $usernameLogin=request()->boolean('staff') || old('login_type')==='username'; @endphp
<div class="container sec"><div class="box mx-auto" style="max-width:460px">
<h2 class="text-center mb-3">@include('partials.logo') {{ $usernameLogin ? 'Staff / Admin Login' : 'Customer Login' }}</h2>
<form method="post" action="{{ route('login',$usernameLogin ? ['staff'=>1] : []) }}">@csrf
<input type="hidden" name="login_type" value="{{ $usernameLogin ? 'username' : 'customer' }}">
@if($usernameLogin)
<label for="username" class="form-label">Username</label><input id="username" class="form-control mb-3" name="username" autocomplete="username" value="{{ old('username') }}" required autofocus>
@else
<label for="email" class="form-label">Email Address</label><input id="email" class="form-control mb-3" type="email" name="email" autocomplete="email" value="{{ old('email') }}" required autofocus>
@endif
<label for="password" class="form-label">Password</label><div class="input-group mb-3"><input id="password" type="password" class="form-control" name="password" autocomplete="current-password" required><button type="button" class="btn btn-outline-secondary" data-password="password">Show</button></div>
<div class="form-check mb-3"><input type="checkbox" id="remember" name="remember" value="1" class="form-check-input"><label class="form-check-label" for="remember">Remember me</label></div>
<button class="btn btn-pc w-100">Login</button>
</form>
@if($usernameLogin)
<p class="text-center mt-4 mb-0"><a href="{{ route('login') }}">Back to customer email login</a></p>
@if(app()->environment('local'))
<div class="text-center text-muted small mt-4">
    <p class="fw-semibold mb-2">Demo Login Credentials</p>
    <p class="mb-1">Admin — Username: admin | Password: 0000</p>
    <p class="mb-0">Staff — Username: staff | Password: 1111</p>
</div>
@endif
@else
<div class="text-center text-muted small mt-3">or</div>
@include('partials.google-button',['intent'=>'login'])
<p class="mt-4 mb-2 text-center">Don't have an account? <a href="{{ route('register') }}">Create an account</a></p>
<div class="text-center small"><a href="{{ route('login',['staff'=>1]) }}">Staff / admin login</a></div>
@endif
</div></div>
@endsection

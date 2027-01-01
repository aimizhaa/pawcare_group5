<!DOCTYPE html>
<html lang="en">
<head>@include('partials.head')</head>
<body>
@php $nav = ['/' => 'Home', 'about' => 'About', 'services' => 'Services', 'adoption' => 'Adoption', 'foster' => 'Foster & Care', 'report' => 'Report Animal', 'donate' => 'Donate']; @endphp
<nav class="navbar navbar-expand-lg pc-nav sticky-top">
  <div class="container">
    <a class="navbar-brand" href="{{ url('/') }}">@include('partials.logo') <span class="brand-text">PAW<span>CARE</span></span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mn" aria-controls="mn" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="mn">
      <ul class="navbar-nav mx-auto">
        @foreach($nav as $path => $label)
        <li class="nav-item"><a class="nav-link {{ request()->is($path) ? 'active' : '' }}" href="{{ url($path) }}">{{ $label }}</a></li>
        @endforeach
      </ul>
      @auth <a class="btn btn-pc" href="{{ url('/dashboard') }}">Dashboard ({{ auth()->user()->role }})</a>
      @else <div class="d-flex gap-2"><a class="btn btn-outline-pc" href="{{ route('register') }}">Register</a><a class="btn btn-pc" href="{{ route('login') }}">Login</a></div> @endauth
    </div>
  </div>
</nav>
<main class="public-main">
  @if(session('ok') || $errors->any())<div class="container pt-4">@include('partials.alerts')</div>@endif
  @yield('content')
</main>
<footer>
  <div class="container"><div class="row g-4">
    <div class="col-md-5"><h4 class="text-white">@include('partials.logo') PAWCARE</h4><p>Animal Rescue, Care Records, Foster Care and Adoption Management System.</p></div>
    <div class="col-md-3"><b>Explore</b><br>@foreach($nav as $path => $label)<a href="{{ url($path) }}">{{ $label }}</a><br>@endforeach</div>
    <div class="col-md-4"><b>Contact</b><br><span class="ci"><i class="bi bi-geo-alt"></i> Subang Jaya, Selangor</span><span class="ci"><i class="bi bi-telephone"></i> 03-1234 5678</span><span class="ci"><i class="bi bi-envelope"></i> hello@pawcare.my</span></div>
  </div><hr><small>© 2026 PAWCARE – IMS566 &amp; IMS560 Project.</small></div>
</footer>
@include('partials.scripts')
</body></html>

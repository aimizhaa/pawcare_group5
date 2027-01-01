<!DOCTYPE html><html lang="en"><head>@include('partials.head')</head>
<body class="dashboard-body">
<div class="d-flex dashboard-shell">
<aside class="sidebar" id="sb" aria-label="Dashboard navigation">
  <h4 class="text-white">@include('partials.logo') PAWCARE</h4><small>{{ auth()->user()->name }} · {{ auth()->user()->role }}</small><hr>
  <a href="{{ url('/dashboard') }}" class="{{ request()->is('dashboard') ? 'on' : '' }}"><i class="bi bi-speedometer2"></i> {{ auth()->user()->role==='customer' ? 'My Dashboard' : 'Overview & Charts' }}</a>
  <a href="{{ url('/dashboard/monthly') }}" class="{{ request()->is('dashboard/monthly') ? 'on' : '' }}"><i class="bi bi-calendar2-check"></i> Monthly Rescue &amp; Adopt</a>
  @if(auth()->user()->role === 'customer')
  <a href="{{ url('/dashboard') }}#myApplications"><i class="bi bi-house-heart"></i> My Adoption History</a>
  <a href="{{ url('/dashboard') }}#myReports"><i class="bi bi-flag"></i> My Rescue History</a>
  <a href="{{ url('/dashboard') }}#customerCare"><i class="bi bi-clipboard2-pulse"></i> Animal Care Records</a>
  <a href="{{ url('/dashboard') }}#customerAccount"><i class="bi bi-person-circle"></i> My Account</a>
  @else
  @php $icons = ['animals'=>'heart','care-records'=>'clipboard2-pulse','reports'=>'flag','fosters'=>'house-heart','applications'=>'file-earmark-text','campaigns'=>'megaphone','donations'=>'cash-coin','users'=>'people']; @endphp
  @foreach(config('modules') as $key=>$mod)
    @if(empty($mod['admin_only']) || auth()->user()->role === 'admin')
    <a class="{{ request()->is('manage/'.$key.'*') ? 'on' : '' }}" href="{{ route('crud.index',$key) }}"><i class="bi bi-{{ $icons[$key] ?? 'list' }}"></i> {{ $mod['title'] }}</a>
    @endif
  @endforeach
  @if(auth()->user()->role==='admin')<a href="{{ url('/dashboard/api') }}" class="{{ request()->is('dashboard/api*') ? 'on' : '' }}"><i class="bi bi-braces"></i> REST API &amp; Cloud SQL</a>@endif
  @endif
  <hr><a href="{{ url('/') }}"><i class="bi bi-globe"></i> Public Site</a>
  <form method="post" action="{{ url('/logout') }}">@csrf<button class="sidebar-logout" type="submit"><i class="bi bi-box-arrow-right"></i> Logout</button></form>
</aside>
<main class="dmain"><button type="button" class="btn btn-pc d-lg-none mb-3 no-print" data-sidebar aria-expanded="false" aria-controls="sb"><i class="bi bi-list"></i> Menu</button>
<div class="print-h"><h3>PAWCARE</h3></div>
@include('partials.alerts')
@yield('content')
</main></div>
@include('partials.scripts')
</body></html>

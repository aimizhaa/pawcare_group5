@extends('layout')
@section('title', 'Home')
@section('content')
<div class="hero"><div class="container"><div class="row align-items-center g-4">
  <div class="col-lg-7"><h1>Every Paw Deserves a Second Chance</h1><p class="lead my-4">PAWCARE rescues, heals and rehomes abandoned animals, with transparent care records and the help of caring people like you.</p><div class="d-flex flex-wrap gap-2"><a class="btn btn-pc" href="{{ url('/adoption') }}">Explore Adoption</a><a class="btn btn-or" href="{{ url('/report') }}">Report an Animal</a></div></div>
  <div class="col-lg-5"><div class="hero-art"><div class="hero-circle"></div><img src="{{ asset('assets/img/hero-beagle.webp') }}" alt="A happy rescued dog"><div class="ftag"><i class="bi bi-heart-fill"></i> Give them a home</div></div></div>
</div></div></div>
<div class="container">
  <div class="row g-4 my-4 text-center">
    @foreach($stats as $label => $value)
      <div class="col-md-4"><div class="pc-card stat"><div class="ico mx-auto mb-2"><i class="bi bi-{{ ['Animals Rescued'=>'heart-pulse','Successful Adoptions'=>'house-check','Donations Raised'=>'cash-coin'][$label] ?? 'heart' }}"></i></div><b>{{ $value }}</b>{{ $label }}</div></div>
    @endforeach
  </div>
  @include('chart')
</div>
<section class="sec"><div class="container"><div class="row align-items-center g-5"><div class="col-md-6"><h2>About PAWCARE</h2><p class="mb-4">We manage rescue reports, medical &amp; vaccination care records, temporary foster care and adoption in one unified digital system, so every animal receives complete, accountable care.</p><a href="{{ url('/about') }}" class="btn btn-outline-pc">Learn More</a></div><div class="col-md-6"><img class="rimg" src="{{ asset('assets/img/hero-chewy.webp') }}" alt="Black dog playing with a Chewy toy"></div></div></div></section>
<section class="sec alt"><div class="container"><h2 class="text-center mb-5">Our Services</h2>@include('partials.services', ['compact'=>true])</div></section>
<section class="sec"><div class="container"><div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4"><h2 class="mb-0">Featured Animals</h2><a href="{{ url('/adoption') }}" class="btn btn-sm btn-outline-pc">View All Animals</a></div><div class="row g-3 mb-4">@foreach($adoptionCounts as $status=>$count)<div class="col-4"><a href="{{ url('/adoption').'?adoption_status='.$status }}" class="pc-card d-block p-3 text-center text-decoration-none"><span class="badge st-{{ $status }}">{{ $status }}</span><h3 class="mb-0 mt-2">{{ $count }}</h3></a></div>@endforeach</div><div class="row g-4">@forelse($animals as $a) @include('card') @empty <p>No animals are available yet.</p> @endforelse</div></div></section>
<section class="sec alt"><div class="container"><h2 class="text-center mb-5">How It Works</h2><div class="row g-4 text-center">@foreach(['Report or browse','Check care & health records','Submit application','Staff review & approval'] as $step)<div class="col-6 col-md-3"><div class="step">{{ $loop->iteration }}</div><b>{{ $step }}</b></div>@endforeach</div></div></section>
<section class="sec"><div class="container"><h2 class="mb-4">Donation Campaigns</h2><div class="row g-4">@forelse($campaigns as $c) @include('campaign') @empty <p>No active campaigns.</p> @endforelse</div></div></section>
<div class="container mb-5"><div class="cta"><h2>Ready to change a life?</h2><p>Adopt, report or donate today.</p><a class="btn btn-or" href="{{ url('/adoption') }}">Meet Our Animals</a></div></div>
@endsection

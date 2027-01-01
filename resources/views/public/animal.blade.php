@extends('layout')
@section('title', $animal->name)
@section('content')
<div class="container sec">
<a class="btn btn-sm btn-outline-pc mb-4" href="{{ url('/adoption') }}"><i class="bi bi-arrow-left"></i> Back to Adoption List</a>
<div class="row g-4">
<div class="col-md-5"><div class="pet lg"><img class="pimg" src="{{ $animal->photo_url }}" alt="{{ $animal->name }}"></div>
<div class="pc-card p-3 mt-3"><h6><i class="bi bi-shield-plus"></i> Medical &amp; Care Summary</h6>
<span class="med-pill {{ $animal->vaccinated==='Yes' ? 'ok' : 'warn' }}"><i class="bi bi-eyedropper"></i> Vaccinated: {{ $animal->vaccinated }}</span>
<span class="med-pill"><i class="bi bi-exclamation-triangle"></i> Allergies: {{ $animal->allergies ?: 'None' }}</span>
<span class="med-pill"><i class="bi bi-heart-pulse"></i> Condition: {{ $animal->medical_conditions ?: 'None' }}</span>
<span class="med-pill"><i class="bi bi-scissors"></i> Neutered/Spayed: {{ $animal->neutered ?: 'Unknown' }}</span>
</div></div>
<div class="col-md-7">
<div class="d-flex flex-wrap align-items-center gap-2 mb-2"><h1 class="mb-0">{{ $animal->catalogue_label }}</h1><span class="badge st-{{ str_replace(' ', '', $animal->display_status) }}">{{ $animal->display_status }}</span></div>
<p class="lead text-muted">{{ $animal->description }}</p>
<div class="table-responsive"><table class="table table-bordered align-middle">
<tr><th>Species / Breed</th><td>{{ $animal->type }} — {{ $animal->breed }}</td></tr>
<tr><th>Age / Gender / Weight</th><td>{{ $animal->age }} • {{ $animal->gender }} • {{ $animal->weight ?: 'N/A' }}</td></tr>
<tr><th>Overall Health Status</th><td>{{ $animal->health_status }}</td></tr>
<tr><th>Vaccination Status &amp; Date</th><td>{{ $animal->vaccinated }} @if($animal->vaccine_type) ({{ $animal->vaccine_type }}) @endif {{ $animal->vaccine_date }}</td></tr>
@foreach(['allergies'=>'Allergies','medical_conditions'=>'Special Medical Conditions','neutered'=>'Neutered / Spayed','rescue_date'=>'Rescued Date','adopt_date'=>'Adopted Date','rescue_background'=>'Rescue Background'] as $field=>$label)<tr><th>{{ $label }}</th><td>{{ $animal->$field ?: '-' }}</td></tr>@endforeach
</table></div>
@if($animal->display_status === 'Available')
  @guest <a class="btn btn-or btn-lg" href="{{ url('/adopt/'.$animal->id) }}"><i class="bi bi-heart-fill"></i> Adopt {{ $animal->name }}</a>
  @else @if(auth()->user()->role === 'customer')<a class="btn btn-or btn-lg" href="{{ url('/adopt/'.$animal->id) }}"><i class="bi bi-heart-fill"></i> Adopt {{ $animal->name }}</a>@else <p class="small text-muted">Adoption applications are submitted through customer accounts.</p>@endif @endguest
@else <span class="badge bg-secondary">Not available for adoption</span>@endif
</div></div>
<div class="pc-card p-4 mt-5"><h4 class="mb-3"><i class="bi bi-clipboard2-pulse"></i> Animal Care &amp; Vaccination Records</h4>@include('partials.care-table',['records'=>$animal->careRecords,'showAnimal'=>false])</div>
</div>
@endsection

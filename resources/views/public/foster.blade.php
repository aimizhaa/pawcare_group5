@extends('layout')
@section('title','Foster and Care')
@section('content')
@include('partials.page-hero',['heading'=>'Foster & Care Records','subtitle'=>'Temporary care and veterinary health logs managed by the PAWCARE team.'])
<div class="container sec">
<div class="row g-4"><div class="col-md-6"><h4>What is foster care?</h4><p>Foster care is temporary housing and medical recovery for rescued animals while they heal or prepare for adoption.</p></div><div class="col-md-6"><h4>Care &amp; Vaccination Tracking</h4><p>Every rescued animal receives vaccination tracking, allergy screening and regular vet check-ups accessible to staff and adopters.</p></div></div>
<div class="row g-3 my-3">@foreach(['Rescue','Vet & Allergy Check','Vaccination','Foster & Monitoring','Ready to Adopt'] as $step)<div class="col-6 col-md"><div class="pc-card p-3 text-center h-100"><div class="step">{{ $loop->iteration }}</div><small><b>{{ $step }}</b></small></div></div>@endforeach</div>
<h3 class="mt-4">Animals in Foster Care</h3><div class="row g-4">
@forelse($fosters as $f)<div class="col-md-6"><div class="pc-card p-3 d-flex gap-3 h-100"><div class="fthumb"><img class="pimg" src="{{ $f->animal->photo_url }}" alt="{{ $f->animal->catalogue_label }}"></div><div><h5><a class="text-decoration-none" href="{{ url('/animals/'.$f->animal_id) }}">{{ $f->animal->catalogue_label }}</a></h5><span class="badge st-{{ $f->status }}">{{ $f->status }}</span> <span class="badge bg-light text-dark border">Vac: {{ $f->animal->vaccinated }}</span><p class="small mb-0 mt-2">Since {{ $f->start_date }} • {{ $f->health_notes }}</p></div></div></div>@empty<p>No active foster records.</p>@endforelse
</div>
<div class="pc-card p-4 mt-5" id="publicCare"><h4 class="mb-3"><i class="bi bi-clipboard2-pulse"></i> Public Animal Care &amp; Vaccination Log</h4>
@include('partials.care-filters',['filterPrefix'=>'','filterAction'=>url('/foster'),'filterAnchor'=>'#publicCare'])
<p class="small text-muted">{{ $records->total() }} matching records</p>
@include('partials.care-table')
{{ $records->fragment('publicCare')->links('pagination::bootstrap-5') }}
</div>
</div>
@endsection

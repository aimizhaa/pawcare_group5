@extends('layout')
@section('title', 'Adoption')
@section('content')
@include('partials.page-hero',['heading'=>'Adopt a Friend','subtitle'=>'Browse animals waiting for a home, complete with vaccination and health profiles.'])
<div class="container sec">
<form method="get" class="row g-2 mb-4 align-items-end">
  <div class="col-12 col-lg-3"><label for="q" class="visually-hidden">Search</label><input id="q" class="form-control" name="q" value="{{ request('q') }}" placeholder="Search ID, name, breed…"></div>
  @foreach(['type'=>['All types','Dog','Cat','Rabbit','Other'], 'gender'=>['Any gender','Male','Female'], 'vaccinated'=>['Vaccination: All','Yes','Partial','No'], 'adoption_status'=>['All status','Available','Pending','Under Treatment','Fostered','Adopted']] as $f=>$opts)
  <div class="col-6 col-lg"><label class="visually-hidden" for="{{ $f }}">{{ $opts[0] }}</label><select id="{{ $f }}" class="form-select" name="{{ $f }}"><option value="">{{ $opts[0] }}</option>@foreach(array_slice($opts,1) as $option)<option @selected(request($f)===$option)>{{ $option }}</option>@endforeach</select></div>
  @endforeach
  <div class="col-auto"><button class="btn btn-pc"><i class="bi bi-search"></i> Search</button></div><div class="col-auto"><a class="btn btn-outline-pc" href="{{ url('/adoption') }}">Reset</a></div>
</form>
<div class="row g-4">@forelse($animals as $a) @include('card') @empty <p>No animals found.</p> @endforelse</div>
<div class="mt-4">{{ $animals->links('pagination::bootstrap-5') }}</div>
</div>
@endsection

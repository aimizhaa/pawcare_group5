@extends('layout')
@section('title','Adoption Application')
@section('content')
<div class="container sec"><div class="box mx-auto" style="max-width:700px"><h2>Adoption Application</h2>
<form method="post" class="row g-4">@csrf
@include('partials.person-name',['person'=>auth()->user(),'fallbackName'=>auth()->user()->name])
@foreach(['phone'=>['tel','Phone Number'],'email'=>['email','Email']] as $n=>[$type,$label])<div class="col-md-6"><label for="{{ $n }}" class="form-label">{{ $label }}</label><input id="{{ $n }}" type="{{ $type }}" class="form-control" name="{{ $n }}" value="{{ old($n,$n==='email' ? auth()->user()->email : '') }}" required></div>@endforeach
<div class="col-md-6"><label class="form-label" for="animal">Selected Animal</label><input id="animal" class="form-control" value="{{ $animal->catalogue_label }} ({{ $animal->breed }})" readonly></div>
@foreach(['reason'=>'Reason for Adoption','experience'=>'Previous Pet Experience'] as $n=>$label)<div class="col-12"><label class="form-label" for="{{ $n }}">{{ $label }}</label><textarea id="{{ $n }}" name="{{ $n }}" rows="3" class="form-control" required>{{ old($n) }}</textarea></div>@endforeach
<div class="col-12"><label class="form-label" for="living_situation">Living Situation</label><select id="living_situation" name="living_situation" class="form-select">@foreach(['Landed house','Apartment','Rented room','Other'] as $opt)<option @selected(old('living_situation')===$opt)>{{ $opt }}</option>@endforeach</select></div>
<div class="col-12"><label class="form-label" for="additional_info">Additional Information (optional)</label><textarea id="additional_info" name="additional_info" class="form-control">{{ old('additional_info') }}</textarea></div>
<div class="col-12"><button class="btn btn-pc">Submit Application &amp; Preview</button> <a class="btn btn-outline-pc" href="{{ url('/animals/'.$animal->id) }}">Cancel</a></div>
</form></div></div>
@endsection

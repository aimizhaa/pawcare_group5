@extends('layout')
@section('title','Report an Animal')
@section('content')
@include('partials.page-hero',['heading'=>'Report an Animal','subtitle'=>'Found a stray, injured or sick animal? Tell us.'])
<div class="container sec"><div class="box mx-auto" style="max-width:700px">
<form method="post" enctype="multipart/form-data" class="row g-4">@csrf
@include('partials.person-name',['person'=>auth()->user(),'fallbackName'=>auth()->user()?->name])
@foreach(['phone'=>'Phone Number'] as $n=>$l)<div class="col-md-6"><label for="{{ $n }}" class="form-label">{{ $l }}</label><input id="{{ $n }}" class="form-control" name="{{ $n }}" value="{{ old($n) }}" required></div>@endforeach
@foreach(['animal_type'=>['Dog','Cat','Rabbit'],'animal_condition'=>['Injured','Sick','Malnourished','Healthy']] as $n=>$opts)<div class="col-md-6"><label for="{{ $n }}" class="form-label">{{ Illuminate\Support\Str::headline($n) }}</label><select id="{{ $n }}" class="form-select" name="{{ $n }}">@foreach($opts as $o)<option @selected(old($n)===$o)>{{ $o }}</option>@endforeach</select></div>@endforeach
<div class="col-12"><label for="location" class="form-label">Location Found</label><input id="location" name="location" class="form-control" value="{{ old('location') }}" required></div>
<div class="col-12"><label for="description" class="form-label">Description</label><textarea id="description" class="form-control" name="description" rows="3" required>{{ old('description') }}</textarea></div>
<div class="col-12"><label for="photo_path" class="form-label">Upload Photo (optional, max 2 MB)</label><input id="photo_path" type="file" class="form-control" name="photo_path" accept="image/jpeg,image/png,image/webp"></div>
<div class="col-12"><button class="btn btn-pc">Submit Report &amp; Preview</button></div>
</form></div></div>
@endsection

@php
$prefix=$filterPrefix ?? '';
$baseUrl=$filterAction ?? url('/foster');
$anchor=$filterAnchor ?? '#publicCare';
$keys=array_map(fn($key)=>$prefix.$key,['q','animal_id','record_type','status','date','date_from','date_to','sort']);
$keys[]='care_page';
$resetQuery=request()->except($keys);
$resetUrl=$baseUrl.($resetQuery ? '?'.http_build_query($resetQuery) : '').$anchor;
@endphp
<form method="get" action="{{ $baseUrl }}{{ $anchor }}" class="filter-panel row g-3 mx-0 mb-3 align-items-end">
@include('partials.keep-query',['exclude'=>$keys])
<div class="col-md-4 col-lg-3"><label class="form-label" for="{{ $prefix }}q">Search care records</label><input class="form-control" id="{{ $prefix }}q" name="{{ $prefix }}q" value="{{ request($prefix.'q') }}" placeholder="Animal, vaccine, title…"></div>
<div class="col-6 col-md-4 col-lg-3"><label class="form-label" for="{{ $prefix }}animal_id">Animal</label><select class="form-select" id="{{ $prefix }}animal_id" name="{{ $prefix }}animal_id"><option value="">All animals</option>@foreach($careAnimals as $id=>$name)<option value="{{ $id }}" @selected((string)request($prefix.'animal_id')===(string)$id)>{{ $name }}</option>@endforeach</select></div>
<div class="col-6 col-md-4 col-lg-3"><label class="form-label" for="{{ $prefix }}record_type">Care type</label><select class="form-select" id="{{ $prefix }}record_type" name="{{ $prefix }}record_type"><option value="">All types</option>@foreach(config('modules.care-records.fields.record_type')[2] as $option)<option @selected(request($prefix.'record_type')===$option)>{{ $option }}</option>@endforeach</select></div>
<div class="col-6 col-md-4 col-lg-3"><label class="form-label" for="{{ $prefix }}status">Status</label><select class="form-select" id="{{ $prefix }}status" name="{{ $prefix }}status"><option value="">All statuses</option>@foreach(config('modules.care-records.fields.status')[2] as $option)<option @selected(request($prefix.'status')===$option)>{{ $option }}</option>@endforeach</select></div>
<div class="col-6 col-md-4 col-lg-3"><label class="form-label" for="{{ $prefix }}date">Care date</label><input type="date" id="{{ $prefix }}date" class="form-control" name="{{ $prefix }}date" value="{{ request($prefix.'date') }}"></div>
<div class="col-6 col-md-4 col-lg-3"><label class="form-label" for="{{ $prefix }}sort">Sort by</label><select class="form-select" id="{{ $prefix }}sort" name="{{ $prefix }}sort"><option value="">Newest first</option>@foreach(['oldest'=>'Oldest first','animal'=>'Animal name','record_type'=>'Care type','status'=>'Status'] as $value=>$label)<option value="{{ $value }}" @selected(request($prefix.'sort')===$value)>{{ $label }}</option>@endforeach</select></div>
<div class="col-auto"><button class="btn btn-pc" type="submit"><i class="bi bi-search"></i> Filter</button> <a class="btn btn-outline-pc" href="{{ $resetUrl }}">Reset</a></div>
</form>

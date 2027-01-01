@extends('dashboard-layout')
@section('title',$m['title'])
@section('content')
<a class="btn btn-sm btn-outline-pc mb-3" href="{{ route('crud.index',$m['key']) }}"><i class="bi bi-arrow-left"></i> {{ $m['title'] }}</a>
<div class="dc"><h2>{{ $row->exists ? 'Edit' : 'Add' }} – {{ $m['title'] }}</h2>
<form method="post" enctype="multipart/form-data" class="row g-3" action="{{ $row->exists ? route('crud.update',[$m['key'],$row->id]) : route('crud.store',$m['key']) }}">@csrf @if($row->exists) @method('PUT') @endif
@if($m['key']==='users')
<div class="col-12"><p class="small text-muted mb-0">{{ $row->exists && $row->role==='customer' ? 'Customer login credentials remain managed through their own registration/account.' : 'Add or manage staff and administrator accounts. Customers register through the public website.' }}</p></div>
@endif
@if($m['key']==='animals' && !$row->exists)
<div class="col-12"><label class="form-label" for="rescue_report_id">Link rescued report (optional for an existing/manual rescue)</label><select class="form-select" name="rescue_report_id" id="rescue_report_id"><option value="">No linked report</option>@foreach($rescueOptions as $report)<option value="{{ $report->id }}" data-type="{{ $report->animal_type }}" @selected((string)old('rescue_report_id',$selectedRescue ?? '')===(string)$report->id)>#{{ $report->id }} · {{ $report->animal_type }} · {{ $report->location }} ({{ $report->report_date }})</option>@endforeach</select><small class="text-muted">Only reports already marked Rescued and not linked appear here.</small></div>
@endif
@foreach($m['fields'] as $col=>$def)
@php $type=$def[0]; $val=old($col,$row->$col); $required=str_contains($def[1],'required') || ($type==='password' && !$row->exists); @endphp
<div class="{{ in_array($type,['textarea','file']) ? 'col-12' : 'col-md-6' }}">
<label class="form-label" for="field-{{ $col }}">{{ $col==='animal_code' ? 'Animal ID' : Illuminate\Support\Str::headline(str_replace('_id','',$col)) }}@if($required) <span class="text-danger">*</span>@endif</label>
@if($type==='textarea')<textarea id="field-{{ $col }}" class="form-control" rows="3" name="{{ $col }}" @required($required)>{{ $val }}</textarea>
@elseif($type==='select')<select id="field-{{ $col }}" class="form-select" name="{{ $col }}" @required($required)>@foreach($def[2] as $o)<option @selected($val===$o)>{{ $o }}</option>@endforeach</select>
@elseif($col==='animal_code')
<input id="field-animal_code" class="form-control" name="animal_code" value="{{ $val }}" @readonly($row->exists) required maxlength="7" placeholder="c001">
<small class="text-muted" id="code-help">{{ $row->exists ? 'Permanent catalogue ID (shared by all records).' : 'Choose a unique ID. The next available number is suggested for the selected species.' }}</small>
@elseif(isset($look[$type]))<select id="field-{{ $col }}" class="form-select" name="{{ $col }}" @required($required) @disabled(($m['key']==='reports' && $col==='animal_id' && (auth()->user()->role!=='admin' || $row->animal_id)) || ($m['key']==='applications' && $col==='user_id' && $row->exists))>@unless($required)<option value="">Not assigned</option>@endunless @foreach($look[$type] as $id=>$label)<option value="{{ $id }}" @selected((string)$val===(string)$id)>{{ $label }}</option>@endforeach</select>
@else<input id="field-{{ $col }}" class="form-control" type="{{ $type }}" name="{{ $col }}" @required($required) @if($type==='number') step="0.01" @endif @if($type==='file') accept="image/jpeg,image/png,image/webp" @endif @if(!in_array($type,['file','password'])) value="{{ $val }}" @endif>
@if($type==='file' && $row->$col)<img class="img-prev" src="{{ asset($row->$col) }}" alt="Current image">@endif
@if($type==='password' && $row->exists)<small class="text-muted">Leave blank to keep the current password.</small>@endif
@endif
</div>
@endforeach
@if($fullNameColumn)<div class="col-12"><label class="form-label" for="full_name_display">Full Name (document)</label><input class="form-control bg-light" id="full_name_display" readonly value="{{ trim(old('first_name',$row->first_name).' '.old('last_name',$row->last_name)) }}"></div>@endif
<div class="col-12"><button class="btn btn-pc"><i class="bi bi-check-lg"></i> Save Record</button> <a class="btn btn-outline-pc" href="{{ route('crud.index',$m['key']) }}">Cancel</a></div></form></div>
@push('scripts')
<script>
(() => {
 const first=document.getElementById('field-first_name'), last=document.getElementById('field-last_name'), full=document.getElementById('full_name_display');
 if(first && last && full) { const sync=()=>full.value=[first.value.trim(),last.value.trim()].filter(Boolean).join(' '); first.addEventListener('input',sync); last.addEventListener('input',sync); sync(); }
 const codes={{ Illuminate\Support\Js::from($nextCodes) }}, type=document.getElementById('field-type'), code=document.getElementById('field-animal_code'), report=document.getElementById('rescue_report_id');
 if(!type || !code || code.readOnly) return;
 let suggested='';
 const update=()=>{ if(!code.value || code.value===suggested) code.value=codes[type.value] || ''; suggested=codes[type.value] || ''; };
 type.addEventListener('change',update);
 if(report) report.addEventListener('change',()=>{const species=report.selectedOptions[0]?.dataset.type; if(species){type.value=species; update();}});
 update();
})();
</script>
@endpush
@endsection

@extends('dashboard-layout')
@section('title', $m['title'])
@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4"><h2 class="mb-0">{{ $m['title'] }}</h2>
<div class="d-flex flex-wrap gap-2">
  @if($m['key']!=='animals' || auth()->user()->role==='admin')<a class="btn btn-pc" href="{{ route('crud.create',$m['key']) }}"><i class="bi bi-plus-lg"></i> {{ $m['key']==='users' ? 'Add Staff / Admin' : 'Add Record' }}</a>@endif
  @unless($m['key']==='users')<a class="btn btn-outline-pc" href="{{ route('crud.pdf',['module'=>$m['key']]+request()->except('page')) }}"><i class="bi bi-file-earmark-arrow-down"></i> Download PDF</a>@endunless
</div></div>
<div class="dc">
<form class="filter-panel row g-3 mb-3 mx-0 align-items-end" method="get" action="{{ route('crud.index',$m['key']) }}">
  <div class="col-md-4 col-xl-3"><label class="form-label" for="q">Search records</label><input id="q" class="form-control" name="q" value="{{ request('q') }}" placeholder="Search by keyword…"></div>
  @foreach($m['fields'] as $f=>$def)
    @if($def[0]==='select')
      <div class="col-6 col-md-3 col-xl-2"><label class="form-label" for="{{ $f }}">{{ Illuminate\Support\Str::headline($f) }}</label><select id="{{ $f }}" class="form-select" name="{{ $f }}"><option value="">All</option>@foreach(($m['key']==='animals' && $f==='adoption_status') ? array_merge($def[2],['Pending']) : $def[2] as $o)<option @selected(request($f)===$o)>{{ $o }}</option>@endforeach</select></div>
    @elseif(in_array($def[0],['animal','campaign','user']) && isset($look[$def[0]]))
      <div class="col-6 col-md-3 col-xl-2"><label class="form-label" for="{{ $f }}">{{ Illuminate\Support\Str::headline(str_replace('_id','',$f)) }}</label><select id="{{ $f }}" class="form-select" name="{{ $f }}"><option value="">All</option>@foreach($look[$def[0]] as $id=>$label)<option value="{{ $id }}" @selected((string)request($f)===(string)$id)>{{ $label }}</option>@endforeach</select></div>
    @endif
  @endforeach
  @if($m['key']==='donations')
    <div class="col-md-4 col-xl-3"><label class="form-label" for="payment_method">Payment method</label><select class="form-select" id="payment_method" name="payment_method"><option value="">All methods</option>@foreach($paymentMethods as $method)<option @selected(request('payment_method')===$method)>{{ $method }}</option>@endforeach</select></div>
  @endif
  @if($dateColumn)
    <div class="col-6 col-md-3 col-xl-2"><label class="form-label" for="date">{{ Illuminate\Support\Str::headline($dateColumn) }}</label><input class="form-control" type="date" id="date" name="date" value="{{ request('date') }}"></div>
    <div class="col-6 col-md-3 col-xl-2"><label class="form-label" for="date_from">From date (optional)</label><input class="form-control" type="date" id="date_from" name="date_from" value="{{ request('date_from') }}"></div>
    <div class="col-6 col-md-3 col-xl-2"><label class="form-label" for="date_to">To date (optional)</label><input class="form-control" type="date" id="date_to" name="date_to" value="{{ request('date_to') }}"></div>
  @endif
  @if(in_array($m['key'],['care-records','fosters']))
  <div class="col-6 col-md-3 col-xl-2"><label class="form-label" for="extra_date">{{ $m['key']==='care-records' ? 'Next due date' : 'End date' }}</label><input class="form-control" type="date" id="extra_date" name="extra_date" value="{{ request('extra_date') }}"></div>
  @endif
  <div class="col-6 col-md-3 col-xl-2"><label class="form-label" for="sort">Sort by</label><select class="form-select" name="sort" id="sort"><option value="" @selected(request('sort')==='')>Newest first</option><option value="oldest" @selected(request('sort')==='oldest')>Oldest first</option>@if(isset($m['fields']['animal_id']))<option value="animal" @selected(request('sort')==='animal')>Animal name</option>@endif @if($m['key']==='donations')<option value="campaign" @selected(request('sort')==='campaign')>Campaign name</option><option value="payment_method" @selected(request('sort')==='payment_method')>Payment method</option>@endif</select></div>
  <div class="col-auto"><button class="btn btn-pc" type="submit"><i class="bi bi-search"></i> Filter</button> <a class="btn btn-outline-pc" href="{{ route('crud.index',$m['key']) }}">Reset</a></div>
</form>
<div class="d-flex justify-content-between flex-wrap gap-2 mb-2"><small class="text-muted">{{ $rows->total() }} matching records</small>@unless($m['key']==='users')<small class="text-muted">PDF includes all matching records.</small>@endunless</div>
<div class="table-responsive"><table class="table align-middle"><thead><tr>@foreach($m['columns'] as $col)<th>{{ $col==='id' && $m['key']==='reports' ? 'Report No.' : ($col==='animal_code' ? 'Animal ID' : Illuminate\Support\Str::headline(str_replace('_id','',$col))) }}</th>@endforeach<th>Actions</th></tr></thead>
<tbody>@forelse($rows as $row)<tr>@foreach($m['columns'] as $col)<td>@include('crud.cell')</td>@endforeach
<td><div class="d-flex flex-wrap gap-1" style="min-width:180px;">
  @if($m['key']==='reports' && $row->status==='Rescued' && !$row->animal_id && auth()->user()->role==='admin')<a class="btn btn-sm btn-pc" href="{{ route('crud.create',['module'=>'animals','rescue_report_id'=>$row->id]) }}">Assign Animal ID</a>@endif
  <a class="btn btn-sm btn-outline-secondary" title="View record"  href="{{ route('crud.show',[$m['key'],$row->id]) }}"><i class="bi bi-eye"></i> View</a>
  <a class="btn btn-sm btn-outline-pc" title="Edit record" href="{{ route('crud.edit',[$m['key'],$row->id]) }}"><i class="bi bi-pencil"></i> Edit</a>
  @if($m['key']!=='animals' || auth()->user()->role==='admin')<form method="post" action="{{ route('crud.destroy',[$m['key'],$row->id]) }}" onsubmit="return confirm('Delete this record?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" type="submit" title="Delete record"><i class="bi bi-trash"></i> Delete</button></form>@endif
  @if(in_array($m['key'],['reports','applications','donations']))<a class="btn btn-sm btn-outline-pc" href="{{ route('forms.preview',[$m['key'],$row->id]) }}"><i class="bi bi-file-earmark-text"></i> View Form</a><a class="btn btn-sm btn-pc" href="{{ route('forms.download',[$m['key'],$row->id]) }}"><i class="bi bi-file-earmark-arrow-down"></i> Download Form</a>@endif
</div></td></tr>@empty<tr><td colspan="{{ count($m['columns'])+1 }}">No records found.</td></tr>@endforelse</tbody></table></div>
<div class="mt-3">{{ $rows->links('pagination::bootstrap-5') }}</div></div>
@endsection

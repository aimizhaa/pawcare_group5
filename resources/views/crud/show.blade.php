@extends('dashboard-layout')
@section('title',$m['title'])
@section('content')
<a class="btn btn-sm btn-outline-pc mb-3" href="{{ route('crud.index',$m['key']) }}"><i class="bi bi-arrow-left"></i> {{ $m['title'] }}</a>
<div class="dc"><div class="d-flex align-items-center flex-wrap gap-2 justify-content-between mb-3"><h2 class="mb-0">Record Details</h2><div class="d-flex flex-wrap gap-2">
@if(in_array($m['key'],['reports','applications','donations']))<a class="btn btn-outline-pc" href="{{ route('forms.preview',[$m['key'],$row->id]) }}"><i class="bi bi-file-earmark-text"></i> View Form</a><a class="btn btn-outline-pc" href="{{ route('forms.download',[$m['key'],$row->id]) }}"><i class="bi bi-file-earmark-arrow-down"></i> Download Form</a>@endif
@if($m['key']==='reports' && $row->status==='Rescued' && !$row->animal_id && auth()->user()->role==='admin')<a class="btn btn-pc" href="{{ route('crud.create',['module'=>'animals','rescue_report_id'=>$row->id]) }}">Assign Animal ID</a>@endif
<a class="btn btn-pc" href="{{ route('crud.edit',[$m['key'],$row->id]) }}"><i class="bi bi-pencil"></i> Edit Record</a></div></div>
<div class="table-responsive"><table class="table table-bordered align-middle">@php $fullName=['users'=>'name','reports'=>'reporter_name','applications'=>'applicant_name','donations'=>'donor_name'][$m['key']] ?? null; @endphp @if($fullName)<tr><th>Full Name</th><td>{{ $row->$fullName }}</td></tr>@endif @foreach($m['fields'] as $col=>$def)@if($def[0]!=='password')<tr><th>{{ $col==='animal_code' ? 'Animal ID' : Illuminate\Support\Str::headline(str_replace('_id','',$col)) }}</th><td>@include('crud.cell')</td></tr>@endif @endforeach</table></div></div>
@endsection

@extends('dashboard-layout')
@section('title','Monthly Rescue & Adoption')
@section('content')
<div class="d-flex flex-wrap gap-2 align-items-center justify-content-between mb-4"><div><h2 class="mb-0">Monthly Rescue &amp; Adoption Report</h2><small class="text-muted">Actual rescue and adoption records for each month.</small></div><a class="btn btn-outline-pc" href="{{ route('monthly.pdf', ['month'=>$selectedMonth,'sort'=>$direction]) }}"><i class="bi bi-file-earmark-arrow-down"></i> Download PDF</a></div>
<form class="filter-panel row g-3 align-items-end mb-4 mx-0" method="get" action="{{ url('/dashboard/monthly') }}">
  <div class="col-sm-5 col-md-4"><label class="form-label" for="month">Month</label><select class="form-select" id="month" name="month"><option value="">All months</option>@foreach($monthOptions as $month)<option value="{{ $month }}" @selected($selectedMonth===$month)>{{ Illuminate\Support\Carbon::createFromFormat('!Y-m',$month)->format('F Y') }}</option>@endforeach</select></div>
  <div class="col-sm-5 col-md-4"><label class="form-label" for="sort">Sort by month</label><select class="form-select" name="sort" id="sort"><option value="desc" @selected($direction==='desc')>Newest first</option><option value="asc" @selected($direction==='asc')>Oldest first</option></select></div>
  <div class="col-auto"><button class="btn btn-pc" type="submit"><i class="bi bi-search"></i> Apply</button> <a class="btn btn-outline-pc" href="{{ url('/dashboard/monthly') }}">Reset</a></div>
</form>
@include('chart',['chartCaption'=>'Actual database records · selected months'])
<div class="dc"><h5>Monthly Records</h5><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Month</th><th>Rescued</th><th>Adopted</th><th>Donations (RM)</th></tr></thead><tbody>@foreach($monthly as $m)<tr><td>{{ $m['month'] }}</td><td>{{ $m['rescues'] }}</td><td>{{ $m['adoptions'] }}</td><td>{{ number_format($m['donations'],2) }}</td></tr>@endforeach</tbody></table></div></div>
@endsection

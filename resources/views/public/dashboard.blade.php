@extends('dashboard-layout')
@section('title','Dashboard')
@section('content')
@if($user->role !== 'customer')
<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3"><h2 class="mb-0">Welcome, {{ $user->name }}</h2><div class="d-flex flex-wrap gap-2 no-print"><a href="{{ url('/dashboard/monthly') }}" class="btn btn-pc btn-sm"><i class="bi bi-calendar2-check"></i> View Monthly List</a></div></div>
<div class="row g-3 my-2">
@foreach($counts as $label=>$value)<div class="col-6 col-xl"><div class="dc text-center h-100"><div class="ico"><i class="bi bi-{{ ['Total Animals'=>'heart','Vaccinated'=>'shield-check','Care Records'=>'clipboard2-pulse','Pending Apps'=>'file-earmark-text','Total Donations'=>'cash-coin'][$label] ?? 'flag' }}"></i></div><h4 class="mb-1">{{ $value }}</h4><small>{{ $label }}</small></div></div>@endforeach
</div>
<div class="mt-4">@include('chart')</div>
<div class="row g-4 mt-1">
<div class="col-lg-6"><div class="dc h-100"><h5>Upcoming / Ongoing Care Records</h5>@forelse($upcomingCare as $c)<div class="border-bottom py-2 small d-flex justify-content-between align-items-start gap-2"><span><b>{{ $c->animal->catalogue_label }}</b>: {{ $c->title }} ({{ $c->next_due ?: $c->care_date }})</span><span class="badge st-{{ $c->status }}">{{ $c->status }}</span></div>@empty<p>No upcoming care records.</p>@endforelse</div></div>
<div class="col-lg-6"><div class="dc h-100"><h5>Recent Rescue Reports &amp; Applications</h5>@forelse($recentReports as $r)<div class="border-bottom py-2 small"><i class="bi bi-flag"></i> <a href="{{ route('crud.show', ['reports',$r->id]) }}">Rescue report at {{ $r->location }}</a> <span class="badge st-{{ $r->status }}">{{ $r->status }}</span></div>@empty<p>No recent reports.</p>@endforelse
@foreach($recentApplications as $a)<div class="border-bottom py-2 small"><i class="bi bi-file-earmark-text"></i> <a href="{{ route('crud.show', ['applications',$a->id]) }}">Application for {{ $a->animal->catalogue_label }}</a> <span class="badge st-{{ str_replace(' ', '', $a->status) }}">{{ $a->status }}</span></div>@endforeach</div></div>
</div>
<h5 class="mt-4">Donation Campaigns</h5><div class="row g-3">@foreach($campaigns as $c) @include('campaign') @endforeach</div>
@else
<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
    <div>
        <h2 class="mb-1">Welcome, {{ $user->name }}</h2>
        <p class="text-muted mb-0">My Customer Dashboard @if($user->email) · {{ $user->email }} @endif</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-outline-pc" href="{{ url('/adoption') }}"><i class="bi bi-heart"></i> Browse Animals</a>
        <a class="btn btn-pc" href="{{ url('/report') }}"><i class="bi bi-flag"></i> Report an Animal</a>
    </div>
</div>
<div class="row g-3 mb-4">
    @foreach($customerCounts as $count)
    <div class="col-6 col-xl-3">
        <a class="dc customer-stat text-decoration-none d-flex align-items-center gap-3 h-100" href="#{{ $count['anchor'] }}">
            <span class="ico flex-shrink-0 mb-0"><i class="bi bi-{{ $count['icon'] }}"></i></span>
            <span><strong class="d-block fs-4">{{ $count['value'] }}</strong><span class="small">{{ $count['label'] }}</span></span>
        </a>
    </div>
    @endforeach
</div>
<div class="dc mb-4" id="myApplications">
    <h5 class="mb-1"><i class="bi bi-house-heart"></i> My Adoption History</h5>
    <p class="small text-muted">Your applications, approval status and adopted animals.</p>
    @php $appKeys=['app_q','app_status','app_date','app_date_from','app_date_to','app_page']; $appRest=request()->except($appKeys); @endphp
    <form method="get" action="{{ url('/dashboard') }}#myApplications" class="filter-panel row g-3 mx-0 mb-3 align-items-end">
        @include('partials.keep-query',['exclude'=>$appKeys])
        <div class="col-md-4"><label class="form-label" for="app_q">Search applications</label><input id="app_q" name="app_q" class="form-control" value="{{ request('app_q') }}" placeholder="Animal ID, name or reason…"></div>
        <div class="col-6 col-md-3"><label class="form-label" for="app_date">Applied date</label><input id="app_date" name="app_date" type="date" class="form-control" value="{{ request('app_date') }}"></div>
        <div class="col-6 col-md-3"><label class="form-label" for="app_status">Status</label><select id="app_status" class="form-select" name="app_status"><option value="">All statuses</option>@foreach(config('modules.applications.fields.status')[2] as $o)<option @selected(request('app_status')===$o)>{{ $o }}</option>@endforeach</select></div>
        <div class="col-auto"><button class="btn btn-pc" type="submit"><i class="bi bi-search"></i> Filter</button> <a class="btn btn-outline-pc" href="{{ url('/dashboard').($appRest ? '?'.http_build_query($appRest) : '').'#myApplications' }}">Reset</a></div>
    </form>
    <p class="small text-muted">{{ $applications->total() }} matching applications</p>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Animal</th><th>Health &amp; Vaccination</th><th>Applied Date</th><th>Application Status</th><th>Reason</th><th>Form</th></tr></thead>
            <tbody>
            @forelse($applications as $a)
                <tr>
                    <td class="history-animal"><div class="d-flex gap-2 align-items-center"><img class="history-photo" src="{{ $a->animal->photo_url }}" alt="" loading="lazy"><div><a class="fw-semibold" href="{{ url('/animals/'.$a->animal_id) }}">{{ $a->animal->catalogue_label }}</a><br><small class="text-muted">{{ $a->animal->breed }}</small></div></div></td>
                    <td>Vac: {{ $a->animal->vaccinated }}<br><small>Condition: {{ $a->animal->medical_conditions ?: 'None' }}</small></td>
                    <td>{{ $a->applied_date }}</td>
                    <td><span class="badge st-{{ str_replace(' ', '', $a->status) }}">{{ $a->status }}</span>@if($a->status==='Approved')<div class="small mt-1 fw-semibold history-adopted"><i class="bi bi-check-circle"></i> Adopted</div>@if($a->animal->adopt_date)<small>{{ $a->animal->adopt_date }}</small>@endif @endif</td>
                    <td>{{ $a->reason }}</td>
                    <td><div class="d-flex flex-wrap gap-1"><a class="btn btn-sm btn-outline-pc" href="{{ route('forms.preview',['applications',$a->id]) }}">View Form</a><a class="btn btn-sm btn-pc" href="{{ route('forms.download',['applications',$a->id]) }}">Download PDF</a></div></td>
                </tr>
            @empty
                <tr><td colspan="6">No matching applications. <a href="{{ url('/adoption') }}">Browse animals</a></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $applications->fragment('myApplications')->links('pagination::bootstrap-5') }}
</div>
<div class="dc mb-4" id="myReports">
    <h5 class="mb-1"><i class="bi bi-flag"></i> My Rescue History</h5>
    <p class="small text-muted">Animals you reported and their latest rescue progress.</p>
    @php $reportKeys=['report_q','report_status','report_date','report_date_from','report_date_to','report_page']; $reportRest=request()->except($reportKeys); @endphp
    <form method="get" action="{{ url('/dashboard') }}#myReports" class="filter-panel row g-3 mx-0 mb-3 align-items-end">
        @include('partials.keep-query',['exclude'=>$reportKeys])
        <div class="col-md-4"><label for="report_q" class="form-label">Search reports</label><input class="form-control" id="report_q" name="report_q" value="{{ request('report_q') }}" placeholder="Animal ID, name, type, location…"></div>
        <div class="col-6 col-md-3"><label for="report_date" class="form-label">Report date</label><input type="date" class="form-control" id="report_date" name="report_date" value="{{ request('report_date') }}"></div>
        <div class="col-6 col-md-3"><label for="report_status" class="form-label">Status</label><select class="form-select" id="report_status" name="report_status"><option value="">All statuses</option>@foreach(config('modules.reports.fields.status')[2] as $o)<option @selected(request('report_status')===$o)>{{ $o }}</option>@endforeach</select></div>
        <div class="col-auto"><button class="btn btn-pc" type="submit"><i class="bi bi-search"></i> Filter</button> <a class="btn btn-outline-pc" href="{{ url('/dashboard').($reportRest ? '?'.http_build_query($reportRest) : '').'#myReports' }}">Reset</a></div>
    </form>
    <p class="small text-muted">{{ $reports->total() }} matching reports</p>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Report No.</th><th>Animal</th><th>Date</th><th>Location</th><th>Rescue Status</th><th>Form</th></tr></thead>
            <tbody>
                @forelse($reports as $r)
                <tr>
                    <td class="text-nowrap">PC-R-{{ str_pad((string)$r->id,5,'0',STR_PAD_LEFT) }}</td>
                    <td class="history-animal">
                        @if($r->animal)
                        <div class="d-flex gap-2 align-items-center"><img class="history-photo" src="{{ $r->animal->photo_url }}" alt="" loading="lazy"><div><a class="fw-semibold" href="{{ url('/animals/'.$r->animal_id) }}">{{ $r->animal->catalogue_label }}</a><br><small class="text-muted">{{ $r->animal_type }}</small></div></div>
                        @else
                        <span class="fw-semibold">{{ $r->animal_type }}</span><br><small class="text-muted">Awaiting catalogue ID</small>
                        @endif
                    </td>
                    <td>{{ $r->report_date }}</td><td>{{ $r->location }}</td>
                    <td><span class="badge st-{{ $r->status }}">{{ $r->status }}</span>@if($r->animal)<div class="small mt-1">Catalogue: {{ $r->animal->display_status }}</div>@endif</td>
                    <td><div class="d-flex flex-wrap gap-1"><a class="btn btn-sm btn-outline-pc" href="{{ route('forms.preview',['reports',$r->id]) }}">View Form</a><a class="btn btn-sm btn-pc" href="{{ route('forms.download',['reports',$r->id]) }}">Download PDF</a></div></td>
                </tr>
                @empty
                <tr><td colspan="6">No matching reports. <a href="{{ url('/report') }}">Report an animal</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $reports->fragment('myReports')->links('pagination::bootstrap-5') }}
</div>
<div class="dc mb-4" id="customerCare">
    <h5 class="mb-3"><i class="bi bi-clipboard2-pulse"></i> Public Animal Care &amp; Vaccination Records</h5>
    @include('partials.care-filters',['filterPrefix'=>'care_','filterAction'=>url('/dashboard'),'filterAnchor'=>'#customerCare'])
    <p class="small text-muted">{{ $careRecords->total() }} matching public records</p>
    @include('partials.care-table',['records'=>$careRecords])
    {{ $careRecords->fragment('customerCare')->links('pagination::bootstrap-5') }}
</div>
<div class="dc" id="customerAccount">
    <h5><i class="bi bi-person-circle"></i> My Account</h5>
    @if($user->email)<div>{{ $user->email }}</div>@endif
    @if($user->google_subject)
        <span class="badge bg-success-subtle text-success mt-2"><i class="bi bi-check-circle"></i> Google account connected</span>
    @else
        <div style="max-width:340px">@include('partials.google-button',['intent'=>'link'])</div>
    @endif
</div>
@endif
@endsection

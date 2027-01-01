@extends('layout')
@section('title','Donate')
@section('content')
@include('partials.page-hero',['heading'=>'Donate','subtitle'=>'Support our rescue campaigns with fund tracking and data visualization.'])
<div class="container sec">
<div class="pc-card p-4 mb-5"><h4>Campaign Progress Visualization</h4><p class="small text-muted">Funds raised vs. target across active campaigns.</p><div class="chart-wrap"><canvas id="campaignChart"></canvas></div></div>
<div class="row g-4">@forelse($campaigns as $c) @include('campaign') @empty <p>No active campaigns yet.</p> @endforelse</div>
@if($campaigns->isNotEmpty())
<div id="donation-form" class="box mx-auto mt-5" style="max-width:700px"><h2>Make a Donation</h2><p class="alert alert-warning">Demo only: no real payment is processed.</p>
<form method="post" class="row g-4">@csrf
<div class="col-12"><label for="campaign_id" class="form-label">Campaign</label><select id="campaign_id" class="form-select" name="campaign_id">@foreach($campaigns as $c)<option value="{{ $c->id }}" @selected((string)old('campaign_id',request('c'))===(string)$c->id)>{{ $c->name }}</option>@endforeach</select></div>
@include('partials.person-name',['person'=>auth()->user(),'fallbackName'=>auth()->user()?->name])
<div class="col-md-6"><label for="amount" class="form-label">Amount (RM)</label><input id="amount" type="number" min="1" max="100000" step="0.01" class="form-control" name="amount" value="{{ old('amount') }}" required></div>
<div class="col-12"><label for="payment_method" class="form-label">Payment Method (demo)</label><select id="payment_method" class="form-select" name="payment_method">@foreach(['FPX - Maybank','FPX - Bank Islam','FPX - RHB','Touch n Go eWallet'] as $o)<option @selected(old('payment_method')===$o)>{{ $o }}</option>@endforeach</select></div>
<div class="col-12"><button class="btn btn-or">Submit Donation &amp; Preview</button></div></form>
</div>@endif
</div>
@push('scripts')
<script>
const campaigns = {{ Illuminate\Support\Js::from($campaigns->map(fn($c)=>['name'=>$c->name,'target'=>(float)$c->target_amount,'raised'=>(float)$c->raised_amount])->values()) }};
if(window.Chart) new Chart(document.getElementById('campaignChart'),{type:'bar',data:{labels:campaigns.map(c=>c.name),datasets:[{label:'Raised (RM)',data:campaigns.map(c=>c.raised),backgroundColor:'#315c48',borderRadius:5},{label:'Target (RM)',data:campaigns.map(c=>c.target),backgroundColor:'#d9803a',borderRadius:5}]},options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{position:'bottom'}},scales:{y:{beginAtZero:true}}}});else document.getElementById('campaignChart').parentElement.hidden=true;
</script>
@endpush
@endsection

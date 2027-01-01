<div class="col-md-4"><div class="pc-card h-100 p-4 d-flex flex-column">
  <h5>{{ $c->name }}</h5><p class="small flex-grow-1">{{ $c->description }}</p>
  <div class="prog mb-2" role="progressbar" aria-label="Campaign progress" aria-valuenow="{{ $c->percent }}" aria-valuemin="0" aria-valuemax="100"><div style="width:{{ $c->percent }}%"></div></div>
  <small>RM {{ number_format($c->raised_amount, 2) }} of RM {{ number_format($c->target_amount, 2) }} ({{ $c->percent }}%)</small>
  @if($c->status === 'Active')<div class="mt-3"><a class="btn btn-or btn-sm" href="{{ url('/donate?c='.$c->id) }}#donation-form">Donate Now</a></div>@endif
</div></div>

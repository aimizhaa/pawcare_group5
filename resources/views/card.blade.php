<div class="col-md-6 col-lg-4 col-xl-3">
<div class="pc-card h-100 d-flex flex-column">
  <div class="pet"><img class="pimg" src="{{ $a->photo_url }}" alt="{{ $a->catalogue_label }}" loading="lazy"></div>
  <div class="p-3 d-flex flex-column flex-grow-1">
    <h5>{{ $a->catalogue_label }}</h5><p class="small text-muted mb-2">{{ $a->type }} • {{ $a->breed }} • {{ $a->age }} • {{ $a->gender }}</p>
    <div class="mb-2">
    @if($a->vaccinated === 'Yes')<span class="badge bg-success-subtle text-success border border-success-subtle"><i class="bi bi-shield-check"></i> Vaccinated</span>
    @elseif($a->vaccinated === 'Partial')<span class="badge bg-warning-subtle text-warning-emphasis">Partial Vac</span>
    @else<span class="badge bg-secondary-subtle text-secondary">Not Vaccinated</span>@endif
    <span class="badge st-{{ str_replace(' ', '', $a->display_status) }}">{{ $a->display_status }}</span>
    @if(!in_array(strtolower(trim($a->medical_conditions ?? '')), ['', 'none', '-']))<br><span class="badge bg-warning-subtle text-dark mt-1"><i class="bi bi-heart-pulse"></i> {{ $a->medical_conditions }}</span>@endif
    </div>
    <div class="mt-auto"><a class="btn btn-sm btn-outline-pc w-100 mt-2" href="{{ url('/animals/'.$a->id) }}">View Details &amp; Care</a></div>
  </div>
</div></div>

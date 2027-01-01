@php $services = [
['life-preserver','Animal Rescue','Rapid response to public reports of stray, injured or sick animals.'],
['clipboard2-pulse','Care & Vaccination Records','Transparent health tracking including vaccination dates, allergies and special needs.'],
['heart','Animal Adoption','Screened, supported adoptions for responsible families.'],
['gift','Donation and Support','Fund medical care, food and shelter through tracked campaigns.']
]; @endphp
<div class="row g-4">
@foreach($services as [$icon, $name, $description])
  <div class="{{ ($compact ?? false) ? 'col-md-6 col-lg-3' : 'col-md-6' }}"><div class="pc-card p-4 h-100 {{ ($compact ?? false) ? 'text-center' : '' }}"><div class="ico mb-3"><i class="bi bi-{{ $icon }}"></i></div><h4>{{ $name }}</h4><p class="text-muted mb-0">{{ $description }}</p></div></div>
@endforeach
</div>

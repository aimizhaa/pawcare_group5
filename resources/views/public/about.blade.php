@extends('layout')
@section('title', 'About')
@section('content')
@include('partials.page-hero',['heading'=>'About PAWCARE','subtitle'=>'Compassion, care and community for every animal.'])
<div class="container sec"><div class="row g-4">
<div class="col-md-4"><div class="pc-card p-4 h-100"><h4>Mission</h4><p class="mb-0">To rescue, rehabilitate and rehome abandoned animals through efficient, transparent management.</p></div></div>
<div class="col-md-4"><div class="pc-card p-4 h-100"><h4>Vision</h4><p class="mb-0">A community where no animal is left without care or a loving home.</p></div></div>
<div class="col-md-4"><div class="pc-card p-4 h-100"><h4>Objectives</h4><ol class="ps-3 mb-0"><li>Respond fast to public rescue reports.</li><li>Maintain transparent care &amp; vaccination records.</li><li>Match animals with responsible adopters.</li><li>Fund medical and shelter care through tracked donations.</li></ol></div></div>
</div><h3 class="mt-5">Why Animal Rescue Matters</h3><p>Abandoned animals face hunger, disease and danger. Rescue reduces suffering, controls stray populations humanely and builds a kinder community.</p><h3>Our Role</h3><p>PAWCARE receives public reports, rescues and treats animals, logs care &amp; vaccination records, manages foster care internally, reviews adoption applications and runs donation campaigns.</p></div>
@endsection

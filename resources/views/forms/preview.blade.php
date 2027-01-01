@extends($manager ? 'dashboard-layout' : 'layout')
@section('title', $title)
@section('content')
<div class="{{ $manager ? '' : 'container sec' }}">
  <div class="document-preview">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-3">
      <div><small class="text-muted">@include('partials.logo') PAWCARE</small><h2 class="mt-2 mb-1">{{ $title }}</h2><p class="small text-muted mb-0">Submitted form preview</p></div>
      <a href="{{ route('forms.download',[$kind,$id]) }}" class="btn btn-pc"><i class="bi bi-file-earmark-arrow-down"></i> Download PDF</a>
    </div>
    <div class="table-responsive"><table class="table table-bordered document-fields"><tbody>@foreach($fields as $label=>$value)<tr><th>{{ $label }}</th><td>{{ $value ?? '—' }}</td></tr>@endforeach</tbody></table></div>
    @if($imageUrl)<div class="mt-3"><h5>Attached photo</h5><img src="{{ $imageUrl }}" class="document-photo" alt="Attached rescue report photo"></div>@endif
    <p class="small text-muted mt-3">{{ $note }}</p>
    <a class="btn btn-outline-pc mt-2" href="{{ $back }}"><i class="bi bi-arrow-left"></i> Back</a>
  </div>
</div>
@endsection

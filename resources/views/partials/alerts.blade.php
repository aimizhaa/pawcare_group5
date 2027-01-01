@if(session('ok'))<div class="alert alert-success" role="status"><i class="bi bi-check-circle"></i> {{ session('ok') }}</div>@endif
@if($errors->any())<div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

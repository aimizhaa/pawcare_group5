@php $googleConfigured=\App\Http\Controllers\AccountController::googleConfigured(); @endphp
<form method="post" action="{{ route('google.start',$intent) }}" class="mt-3">@csrf
<button type="submit" class="btn btn-outline-secondary w-100" @disabled(!$googleConfigured)><i class="bi bi-google me-2"></i>{{ $intent==='link' ? 'Connect Google Account' : ($intent==='register' ? 'Register with Google' : 'Continue with Google') }}</button>
@if(!$googleConfigured)<p class="small text-muted mt-2 mb-0">Google sign-in is not configured yet. Email and password login is available.</p>@endif
</form>

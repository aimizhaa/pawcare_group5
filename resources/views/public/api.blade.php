@extends('dashboard-layout')
@section('title','REST API & Cloud SQL')
@section('content')
<h2 class="mb-4">REST API &amp; Cloud Database Integration (IMS560)</h2>
<div class="row g-4 align-items-stretch">
  <div class="col-lg-6"><div class="dc h-100 p-4 api-endpoints">
    <h4>RESTful JSON Endpoints</h4><p class="text-muted">Laravel REST API endpoints ready for mobile/web integration:</p>
    <ul class="ps-4">
      <li class="mb-2"><code>GET /api/animals</code> – Retrieve all animals with vaccination &amp; medical metadata</li>
      <li class="mb-2"><code>GET /api/care-records?animal_id=1</code> – Retrieve care &amp; vaccination logs</li>
      <li class="mb-2"><code>GET /api/stats</code> – Monthly rescue, adoption &amp; donation analytics</li>
      <li class="mb-2"><code>POST /api/rescue-reports</code> – Submit a new public rescue report</li>
    </ul>
    <div class="d-flex flex-column align-items-start gap-2 mt-3">
      <a href="{{ route('api.schema') }}" class="btn btn-outline-pc">View Cloud MySQL Schema (.sql)</a>
    </div>
    <p class="small text-muted mt-3 mb-0">Current database: <strong>{{ config('database.default') }} / {{ config('database.connections.'.config('database.default').'.database') }}</strong>. Cloud-ready schema; no cloud connection is implied.</p>
  </div></div>
  <div class="col-lg-6"><div class="dc h-100 p-4">
    <h4>Live JSON Payload Preview</h4><pre class="api-preview" id="live-json">{{ json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
    <div class="d-flex flex-wrap align-items-center gap-2"><button class="btn btn-sm btn-outline-pc" id="refresh-json" type="button"><i class="bi bi-arrow-clockwise"></i> Refresh JSON</button><small class="text-muted" id="api-status" role="status">Real database response</small></div>
  </div></div>
</div>
@push('scripts')
<script>
document.getElementById('refresh-json').addEventListener('click', async () => {
  const status = document.getElementById('api-status');
  status.textContent = 'Loading…';
  try {
    const response = await fetch({{ Illuminate\Support\Js::from(url('/api/stats')) }}, {headers:{Accept:'application/json'},cache:'no-store'});
    if (!response.ok) throw new Error('Request failed');
    document.getElementById('live-json').textContent = JSON.stringify(await response.json(),null,2);
    status.textContent = 'Updated from database';
  } catch (error) { status.textContent = 'Unable to refresh. Try again.'; }
});
</script>
@endpush
@endsection

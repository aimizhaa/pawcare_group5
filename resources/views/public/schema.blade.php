@extends('dashboard-layout')
@section('title','MySQL Schema')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4"><h2 class="mb-0">PAWCARE MySQL Schema</h2><a class="btn btn-pc" href="{{ route('api.schema.download') }}"><i class="bi bi-download"></i> Download SQL</a></div>
<div class="dc"><p class="text-muted">Database structure, keys and relationships. No personal records are included. For a new installation, use the single import file database/pawcare.sql included with the project.</p><pre class="api-preview" style="max-height:70vh">{{ $schema }}</pre><a class="btn btn-outline-pc" href="{{ url('/dashboard/api') }}">Back to REST API</a></div>
@endsection

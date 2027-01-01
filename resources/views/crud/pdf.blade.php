<!doctype html><html lang="en"><head><meta charset="utf-8"><style>
@page{margin:27px 30px}body{font-family:DejaVu Sans,sans-serif;font-size:10px;color:#263c31}.brand{font-size:12px;letter-spacing:1px;color:#315c48;font-weight:bold;border-bottom:3px solid #315c48;padding-bottom:8px}h1{font-size:19px;margin:14px 0 5px}p{color:#637569}table{width:100%;border-collapse:collapse;table-layout:fixed}thead{display:table-header-group}tr{page-break-inside:avoid}th,td{border:1px solid #cfdad0;padding:6px;text-align:left;vertical-align:top;word-wrap:break-word}th{background:#315c48;color:#fff}.alternate{background:#f6f8f3}
</style></head><body>
<div class="brand">PAWCARE · RECORD MANAGEMENT</div><h1>{{ $m['title'] }} — Record List</h1><p>Generated {{ now()->format('d/m/Y H:i') }} · {{ count($rows) }} matching records</p>
<table><thead><tr><th style="width:5%">No.</th>@foreach($m['columns'] as $col)<th>{{ Illuminate\Support\Str::headline(str_replace('_id', '', $col)) }}</th>@endforeach</tr></thead>
<tbody>@forelse($rows as $row)<tr class="{{ $loop->even ? 'alternate' : '' }}"><td>{{ $loop->iteration }}</td>@foreach($m['columns'] as $col)<td>@include('crud.cell', ['plain' => true])</td>@endforeach</tr>@empty<tr><td colspan="{{ count($m['columns'])+1 }}">No matching records.</td></tr>@endforelse</tbody></table>
</body></html>

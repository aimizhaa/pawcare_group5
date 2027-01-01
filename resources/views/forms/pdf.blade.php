<!doctype html>
<html lang="en"><head><meta charset="utf-8"><style>
@page{margin:32px 38px}body{font-family:DejaVu Sans,sans-serif;color:#223a2e;font-size:11px}.brand{font-size:13px;font-weight:bold;color:#315c48;letter-spacing:1px;border-bottom:3px solid #315c48;padding-bottom:10px}h1{font-size:22px;margin:16px 0 4px}p{font-size:11px;color:#67766c}table{width:100%;border-collapse:collapse;margin-top:15px;table-layout:fixed}th,td{border:1px solid #d6e0d6;padding:9px;vertical-align:top;text-align:left;word-wrap:break-word}th{width:32%;background:#f0f5ee;color:#315c48}td{white-space:pre-wrap}tr{page-break-inside:avoid}.note{padding:10px;background:#f6f7f2;margin-top:18px}.photo{max-width:100%;max-height:220px}footer{font-size:9px;color:#718179;margin-top:18px}
</style></head><body>
<div class="brand">PAWCARE · ANIMAL RESCUE &amp; CARE</div>
<h1>{{ $title }}</h1><p>Submitted form copy · Record #{{ $id }}</p>
<table><tbody>@foreach($fields as $label=>$value)<tr><th>{{ $label }}</th><td>{{ $value ?? '—' }}</td></tr>@endforeach</tbody></table>
@if($imageData)<h3>Attached photo</h3><img class="photo" src="{{ $imageData }}" alt="Rescue report photo">@elseif($imageUrl)<p>The attached image can be viewed on the online form preview.</p>@endif
<div class="note">{{ $note }}</div><footer>Generated on {{ now()->format('d/m/Y H:i') }} · PAWCARE</footer>
</body></html>

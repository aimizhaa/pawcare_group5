<!doctype html><html lang="en"><head><meta charset="utf-8"><style>
@page{margin:28px 34px}body{font-family:DejaVu Sans,sans-serif;font-size:10px;color:#22382d}.brand{font-weight:bold;letter-spacing:1px;border-bottom:3px solid #315c48;padding-bottom:10px;color:#315c48}h1{font-size:20px;margin:12px 0 5px}h2{font-size:13px;margin:15px 0 8px}table{width:100%;border-collapse:collapse;margin:8px 0;table-layout:fixed}th,td{text-align:left;border:1px solid #d8e2d6;padding:6px;word-wrap:break-word}th{background:#315c48;color:white}thead{display:table-header-group}tr{page-break-inside:avoid}.bar-track{background:#f0f2ed;height:8px;margin-bottom:2px}.bar-r{background:#315c48;height:8px}.bar-a{background:#d9803a;height:8px}.bar-d{background:#9caf88;height:8px}.muted{color:#65786a}.right{text-align:right}
</style></head><body>
<div class="brand">PAWCARE · MONTHLY RESCUE &amp; ADOPTION</div><h1>Monthly Rescue &amp; Adoption Report</h1>
<p class="muted">Actual database records · {{ $selectedMonth ?: 'All recorded months' }} · Generated {{ now()->format('d/m/Y H:i') }}</p>
@php
$totalRescues=array_sum(array_column($monthly,'rescues')); $totalAdoptions=array_sum(array_column($monthly,'adoptions')); $totalDonations=array_sum(array_column($monthly,'donations'));
$maxCount=max(1,...array_column($monthly,'rescues'),...array_column($monthly,'adoptions'));
$maxDonation=max(1,...array_column($monthly,'donations'));
@endphp
<table><thead><tr><th>Animals rescued</th><th>Animals adopted</th><th>Donations received (RM)</th></tr></thead><tbody><tr><td><strong>{{ $totalRescues }}</strong></td><td><strong>{{ $totalAdoptions }}</strong></td><td><strong>{{ number_format($totalDonations,2) }}</strong></td></tr></tbody></table>
<h2>Monthly Rescue, Adoption &amp; Donation Impact</h2>
<table><thead><tr><th style="width:18%">Month</th><th>Rescues (green)</th><th>Adoptions (orange)</th><th>Donations (RM)</th></tr></thead><tbody>
@foreach($monthly as $m)<tr><td>{{ $m['month'] }}</td><td>{{ $m['rescues'] }} <div class="bar-track"><div class="bar-r" style="width:{{ round(100*$m['rescues']/$maxCount) }}%"></div></div></td><td>{{ $m['adoptions'] }} <div class="bar-track"><div class="bar-a" style="width:{{ round(100*$m['adoptions']/$maxCount) }}%"></div></div></td><td>{{ number_format($m['donations'],2) }} <div class="bar-track"><div class="bar-d" style="width:{{ round(100*$m['donations']/$maxDonation) }}%"></div></div></td></tr>@endforeach
</tbody></table>
<h2>Monthly Records</h2><table><thead><tr><th>Month</th><th>Rescued</th><th>Adopted</th><th>Donations (RM)</th></tr></thead><tbody>@foreach($monthly as $m)<tr><td>{{ $m['month'] }}</td><td>{{ $m['rescues'] }}</td><td>{{ $m['adoptions'] }}</td><td>{{ number_format($m['donations'],2) }}</td></tr>@endforeach</tbody></table>
</body></html>

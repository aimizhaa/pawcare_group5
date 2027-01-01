<div class="pc-card p-4 mb-4">
  <div class="mb-3"><h4 class="mb-0">Monthly Rescue, Adoption &amp; Donation Impact</h4><small class="text-muted">{{ $chartCaption ?? 'Actual database records · last six months' }}</small></div>
  <div class="row g-4">
    <div class="col-lg-7"><h5>Rescues and Adoptions</h5><div class="chart-wrap"><canvas id="monthlyRescues" aria-label="Monthly rescue and adoption totals"></canvas></div></div>
    <div class="col-lg-5"><h5>Donations (RM)</h5><div class="chart-wrap"><canvas id="monthlyDonations" aria-label="Monthly donations"></canvas></div></div>
  </div>
  <details class="mt-3 chart-data"><summary>View chart data</summary><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Month</th><th>Rescues</th><th>Adoptions</th><th>Donations</th></tr></thead><tbody>@foreach($monthly as $month)<tr><td>{{ $month['month'] }}</td><td>{{ $month['rescues'] }}</td><td>{{ $month['adoptions'] }}</td><td>RM {{ number_format($month['donations'], 2) }}</td></tr>@endforeach</tbody></table></div></details>
</div>
@push('scripts')
<script>
const monthlyData = {{ Illuminate\Support\Js::from($monthly) }};
if (window.Chart) {
 const labels = monthlyData.map(x=>x.month);
 const options = {responsive:true,maintainAspectRatio:false,plugins:{legend:{position:'bottom'}},scales:{y:{beginAtZero:true}}};
 new Chart(document.getElementById('monthlyRescues'),{type:'bar',data:{labels,datasets:[{label:'Rescued',data:monthlyData.map(x=>x.rescues),backgroundColor:'#315c48',borderRadius:5},{label:'Adopted',data:monthlyData.map(x=>x.adoptions),backgroundColor:'#d9803a',borderRadius:5}]},options});
 new Chart(document.getElementById('monthlyDonations'),{type:'line',data:{labels,datasets:[{label:'Donations (RM)',data:monthlyData.map(x=>x.donations),borderColor:'#315c48',backgroundColor:'#315c4826',fill:true,tension:.3}]},options});
} else {
 document.querySelectorAll('.chart-wrap').forEach(x=>{if(!x.querySelector('canvas'))return;x.hidden=true;});
 document.querySelectorAll('.chart-data').forEach(x=>x.open=true);
}
</script>
@endpush

@php $v=$col==='adoption_status' && $m['key']==='animals' ? $row->display_status : $row->$col; $type=$m['fields'][$col][0] ?? 'text'; @endphp
@if($m['key']==='users' && $col==='username' && $row->role==='customer' && $row->email)<span class="text-muted">Email account</span>
@elseif(isset($look[$type])){{ $look[$type][$v] ?? ($m['key']==='reports' && $col==='animal_id' ? 'Awaiting ID' : '-') }}
@elseif($type==='file' && $v && empty($plain))<img src="{{ asset($v) }}" style="max-width:240px;width:100%" alt="Photo">
@elseif($v && empty($plain) && in_array($col,['status','adoption_status']))<span class="badge st-{{ str_replace(' ','',$v) }}">{{ $v }}</span>
@else{{ $v ?? '-' }}@endif

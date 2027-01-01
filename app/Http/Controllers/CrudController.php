<?php
namespace App\Http\Controllers;

use App\Models\{Animal, Donation, DonationCampaign, User, RescueReport, AdoptionApplication, FosterRecord};
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Support\{RecordFilters,NameFields};
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;

/** Generic create/read/update/delete, search, filter and PDF export for every module. */
class CrudController extends Controller
{
    private function module(string $key): array
    {
        $module = config("modules.$key") ?? abort(404);
        abort_if(! empty($module['admin_only']) && auth()->user()->role !== 'admin', 403);
        return $module + ['key' => $key];
    }

    /** Id => label lists for the relation dropdowns and table cells. */
    private function lookups(): array
    {
        return ['animal' => Animal::orderBy('name')->get()->mapWithKeys(fn ($a) => [$a->id=>$a->catalogue_label]),
            'campaign' => DonationCampaign::pluck('name', 'id'), 'user' => User::orderBy('name')->get()->mapWithKeys(fn($u)=>[$u->id=>$u->name.($u->email ? ' · '.$u->email : ' · '.$u->username)])];
    }

    private function dateColumn(string $module): ?string
    {
        return ['care-records'=>'care_date','reports'=>'report_date','fosters'=>'start_date',
            'applications'=>'applied_date','donations'=>'donation_date','animals'=>'rescue_date'][$module] ?? null;
    }

    /** Database search, field filters and chronological/specific sorting. */
    private function search(Request $r, array $m)
    {
        $q = $m['model']::query();
        if ($m['key']==='animals') $q->withAdoptionDisplay();
        $term = RecordFilters::text($r, 'q');
        if ($term !== '') {
            $q->where(function ($w) use ($m, $term) {
                foreach ($m['fields'] as $col => [$type]) {
                    if (in_array($type, ['text', 'textarea', 'select'])) $w->orWhere($col, 'like', "%$term%");
                }
                if ($name = self::nameColumn($m['key'])) $w->orWhere($name,'like',"%$term%");
                if (isset($m['fields']['animal_id'])) $w->orWhereIn('animal_id', Animal::where('name', 'like', "%$term%")->orWhere('animal_code','like',"%$term%")->select('id'));
                if (isset($m['fields']['campaign_id'])) $w->orWhereIn('campaign_id', DonationCampaign::where('name', 'like', "%$term%")->select('id'));
            });
        }
        foreach ($m['fields'] as $col => $f) {
            if (in_array($f[0], ['select', 'animal', 'campaign', 'user'], true)) {
                $value = RecordFilters::text($r, $col);
                if ($value !== '') {
                    if ($m['key']==='animals' && $col==='adoption_status') $q->publicStatus($value);
                    else $q->where($col, $value);
                }
            }
        }
        $dateColumn = $this->dateColumn($m['key']);
        if ($dateColumn) RecordFilters::date($q, $r, $dateColumn);
        $extraDate = ['care-records'=>'next_due','fosters'=>'end_date'][$m['key']] ?? null;
        if ($extraDate) RecordFilters::date($q, $r, $extraDate, 'extra_');
        if ($m['key'] === 'donations') {
            $payment = RecordFilters::text($r, 'payment_method');
            if ($payment !== '') $q->where('payment_method', $payment);
        }
        $sort = RecordFilters::text($r, 'sort');
        if ($sort === 'campaign' && $m['key'] === 'donations') {
            $q->orderBy(DonationCampaign::select('name')->whereColumn('donation_campaigns.id', 'donations.campaign_id'));
        } elseif ($sort === 'payment_method' && $m['key'] === 'donations') {
            $q->orderBy('payment_method');
        } elseif ($sort === 'animal' && isset($m['fields']['animal_id'])) {
            $modelClass = $m['model'];
            $table = (new $modelClass)->getTable();
            $q->orderBy(Animal::select('name')->whereColumn('animals.id', $table.'.animal_id'));
        }
        if ($dateColumn) $q->orderBy($dateColumn, $sort === 'oldest' ? 'asc' : 'desc');
        return $q->orderBy('id', $sort === 'oldest' ? 'asc' : 'desc');
    }

    public function index(Request $r, string $module)
    {
        $m = $this->module($module);
        return view('crud.index', ['m' => $m, 'look' => $this->lookups(),
            'dateColumn' => $this->dateColumn($module),
            'paymentMethods' => $module === 'donations' ? Donation::distinct()->orderBy('payment_method')->pluck('payment_method') : collect(),
            'rows' => $this->search($r, $m)->paginate(10)->withQueryString()]);
    }

    public function pdf(Request $r, string $module)
    {
        $m = $this->module($module);
        abort_if($module === 'users', 404);
        return Pdf::loadView('crud.pdf', ['m' => $m, 'look' => $this->lookups(), 'rows' => $this->search($r, $m)->get()])
            ->setPaper('a4', 'landscape')->download("pawcare-$module-".now()->format('Ymd').'.pdf');
    }

    public function show(string $module, int $id)
    {
        $m = $this->module($module);
        return view('crud.show', ['m' => $m, 'look' => $this->lookups(), 'row' => $m['model']::findOrFail($id)]);
    }

    private static function nameColumn(string $key): ?string
    {
        return ['users'=>'name','reports'=>'reporter_name','applications'=>'applicant_name','donations'=>'donor_name'][$key] ?? null;
    }

    private function formData(array $m, $row): array
    {
        $rescueOptions = collect();
        $nextCodes = [];
        if ($m['key']==='users') {
            if ($row->exists && $row->role==='customer') {
                // Public customer accounts manage their own identity credentials.
                unset($m['fields']['username'],$m['fields']['password'],$m['fields']['email'],$m['fields']['role']);
            } else {
                $m['fields']['role']=['select','required|in:admin,staff',['admin','staff']];
            }
        }
        if ($m['key']==='animals' && !$row->exists) {
            abort_unless(auth()->user()->role==='admin',403);
            $rescueOptions = RescueReport::where('status','Rescued')->whereNull('animal_id')->latest('id')->get();
            $nextCodes = Animal::nextCodes();
        }
        return ['m'=>$m,'look'=>$this->lookups(),'row'=>$row,'rescueOptions'=>$rescueOptions,'nextCodes'=>$nextCodes,'fullNameColumn'=>self::nameColumn($m['key'])];
    }

    public function create(string $module)
    {
        $m = $this->module($module);
        $model = $m['model'];
        $row = new $model;
        $data=$this->formData($m,$row);
        if ($module==='animals') {
            $report=$data['rescueOptions']->firstWhere('id',(int)request('rescue_report_id'));
            if ($report) {
                $row->type=$report->animal_type;
                $row->rescue_background=$report->description;
                $row->adoption_status='Under Treatment';
                $row->rescue_date=today()->toDateString();
            }
            $data['selectedRescue']=$report?->id;
        }
        return view('crud.form',$data);
    }

    public function edit(string $module, int $id)
    {
        $m = $this->module($module);
        return view('crud.form',$this->formData($m,$m['model']::findOrFail($id)));
    }

    public function store(Request $r, string $module)
    {
        $m = $this->module($module);
        $model = $m['model'];
        return $this->save($r, $m, new $model);
    }

    public function update(Request $r, string $module, int $id)
    {
        $m = $this->module($module);
        return $this->save($r, $m, $m['model']::findOrFail($id));
    }

    private function save(Request $r, array $m, $row)
    {
        $key=$m['key'];
        $admin=auth()->user()->role==='admin';
        $rules = array_map(fn ($f) => explode('|', $f[1]), $m['fields']);
        if ($key==='animals') {
            if (!$row->exists) abort_unless($admin,403);
            $input=$row->exists ? $row->animal_code : $r->input('animal_code');
            if (is_string($input)) $r->merge(['animal_code'=>strtolower(trim($input))]);
            $rules['animal_code']=['required','regex:/^[cdro][0-9]{3,6}$/',Rule::unique('animals','animal_code')->ignore($row->id)];
            if (!$row->exists) $rules['rescue_report_id']=['nullable','integer','exists:rescue_reports,id'];
        }
        if ($key === 'users') {
            if ($row->exists && $row->role==='customer') {
                unset($rules['username'],$rules['password'],$rules['email'],$rules['role']);
            } else {
                $rules['username'][] = Rule::unique('users')->ignore($row->id);
                $rules['email'][] = Rule::unique('users')->ignore($row->id);
                if (is_string($r->input('email'))) $r->merge(['email'=>strtolower(trim($r->input('email')))]);
                if (! $row->exists) $rules['password'][0] = 'required';
                $rules['role'] = ['required','in:admin,staff'];
                if ($row->id === auth()->id()) $rules['role'] = ['required', 'in:admin'];
            }
        }
        if ($key==='applications' && $row->exists) {
            // Status edits must not transfer an existing customer's history to another account.
            $r->merge(['user_id'=>$row->user_id]);
        }
        if ($key === 'donations') $rules['reference_no'][] = Rule::unique('donations')->ignore($row->id);
        if ($key==='reports' && (!$admin || $row->animal_id)) {
            $r->merge(['animal_id'=>$row->animal_id]);
        }

        $data = $r->validate($rules);
        if ($name=self::nameColumn($key)) $data=NameFields::complete($data,$name);
        $rescueId=$data['rescue_report_id'] ?? null;
        unset($data['rescue_report_id']);
        if ($key==='animals' && ($data['animal_code'][0] !== Animal::PREFIXES[$data['type']] || (int)substr($data['animal_code'],1)<1 || substr($data['animal_code'],1)!==str_pad((string)(int)substr($data['animal_code'],1),3,'0',STR_PAD_LEFT))) {
            throw ValidationException::withMessages(['animal_code'=>'Use the matching species prefix (c, d, r, o) and a positive number, e.g. c001. An assigned ID cannot be changed.']);
        }
        foreach ($m['fields'] as $col => [$type]) {
            if ($type === 'file') {
                if ($r->hasFile($col)) $data[$col] = self::upload($r->file($col));
                else unset($data[$col]);
            }
            if ($type === 'password' && empty($data[$col])) unset($data[$col]);
        }
        DB::transaction(function () use ($row,$data,$key,$rescueId) {
            $fail=fn ($field,$message)=>throw ValidationException::withMessages([$field=>$message]);
            if ($key==='animals') {
                if ($row->exists) {
                    $animal=Animal::whereKey($row->id)->lockForUpdate()->firstOrFail();
                    if ($animal->applications()->where('status','Approved')->exists() && $data['adoption_status']!=='Adopted')
                        $fail('adoption_status','Change the approved adoption application first.');
                    if ($animal->openApplications()->exists() && $data['adoption_status']!=='Available')
                        $fail('adoption_status','Resolve the pending application first. Available is shown publicly as Pending.');
                    if ($animal->fosterRecords()->where('status','Active')->exists() && in_array($data['adoption_status'],['Adopted','Available']))
                        $fail('adoption_status','Complete the active foster record first.');
                }
                if ($data['adoption_status']==='Adopted' && empty($data['adopt_date'])) $data['adopt_date']=today()->toDateString();
                if ($data['adoption_status']!=='Adopted') $data['adopt_date']=null;
                if ($rescueId) {
                    $report=RescueReport::whereKey($rescueId)->lockForUpdate()->firstOrFail();
                    if ($report->status!=='Rescued' || $report->animal_id || $report->animal_type!==$data['type'])
                        $fail('rescue_report_id','Choose an unlinked rescued report of the same species.');
                }
                if ($rescueId && empty($data['photo_path']) && $report->photo_path) $data['photo_path']=$report->photo_path;
                $row->fill($data)->save();
                if ($rescueId) $report->update(['animal_id'=>$row->id]);
                return;
            }
            if ($key==='reports' && !empty($data['animal_id'])) {
                $animal=Animal::whereKey($data['animal_id'])->lockForUpdate()->firstOrFail();
                if (!in_array($data['status'],['Rescued','Closed']) || $animal->type!==$data['animal_type'])
                    $fail('animal_id','The linked animal must match the rescued/closed report species.');
            }
            if (in_array($key,['fosters','applications'])) {
                if ($row->exists && (int)$row->animal_id!==(int)$data['animal_id'])
                    $fail('animal_id','The animal ID on an existing record cannot be reassigned. Add a new record if needed.');
                $animal=Animal::whereKey($data['animal_id'])->lockForUpdate()->firstOrFail();
                if ($key==='applications' && in_array($data['status'],['Pending','Under Review','Approved'])) {
                    $alreadyApproved=$row->exists && $row->status==='Approved';
                    if (!$alreadyApproved && $animal->adoption_status!=='Available')
                        $fail('animal_id','Only animals available for adoption can receive an open or approved application.');
                    if ($animal->applications()->where('id','!=',$row->id ?? 0)->whereIn('status',['Pending','Under Review','Approved'])->exists())
                        $fail('animal_id','This animal already has another pending or approved adoption application.');
                    if ($animal->fosterRecords()->where('status','Active')->exists())
                        $fail('animal_id','Complete the active foster record before adoption.');
                }
                if ($key==='fosters' && $data['status']==='Active' && ($animal->adoption_status==='Adopted' || $animal->openApplications()->exists()))
                    $fail('animal_id','An adopted animal or one with a pending adoption cannot enter active foster care.');
            }
            $row->fill($data)->save();
        });
        return redirect()->route('crud.show', [$m['key'], $row->id])->with('ok', 'Record saved.');
    }

    public function destroy(string $module, int $id)
    {
        $m = $this->module($module);
        if ($module === 'users' && $id === auth()->id()) return back()->withErrors('You cannot delete your own account.');
        $row = $m['model']::findOrFail($id);
        // Deleting a campaign with donations would erase donation history.
        if ($module === 'campaigns' && \App\Models\Donation::where('campaign_id', $id)->exists()) {
            return back()->withErrors('This campaign has donations. Set it to Closed instead.');
        }
        if ($module==='animals') {
            abort_unless(auth()->user()->role==='admin',403);
            if ($row->careRecords()->exists() || $row->applications()->exists() || $row->fosterRecords()->exists() || $row->rescueReports()->exists())
                return back()->withErrors('This animal has linked records. Keep the catalogue record to preserve its history.');
        }
        if ($module==='users' && (AdoptionApplication::where('user_id',$id)->exists() || RescueReport::where('user_id',$id)->exists()))
            return back()->withErrors('This account has rescue or adoption history and cannot be deleted.');
        DB::transaction(function () use ($row,$module) {
            if (in_array($module,['applications','fosters'])) Animal::whereKey($row->animal_id)->lockForUpdate()->firstOrFail();
            $row->delete();
        });
        return redirect()->route('crud.index', $module)->with('ok', 'Record deleted.');
    }

    public static function upload($file): string
    {
        $name = $file->hashName();
        $file->move(public_path('uploads'), $name);
        return "uploads/$name";
    }
}

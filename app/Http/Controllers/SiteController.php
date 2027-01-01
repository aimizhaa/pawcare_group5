<?php
namespace App\Http\Controllers;

use App\Models\{AdoptionApplication, Animal, CareRecord, Donation, DonationCampaign, FosterRecord, RescueReport};
use Illuminate\Http\Request;
use App\Support\{RecordFilters,NameFields};
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

/** Public pages, authentication, public forms and dashboards. */
class SiteController extends Controller
{
    /** Actual monthly totals. Default is the last six months for the overview. */
    public static function monthly(?array $months = null): array
    {
        $months ??= collect(range(5, 0))->map(fn ($i) => now()->startOfMonth()->subMonths($i)->format('Y-m'))->all();
        $out = [];
        foreach ($months as $month) {
            $d = Carbon::createFromFormat('!Y-m', $month);
            $range = [$d->toDateString(), $d->copy()->endOfMonth()->toDateString()];
            $out[] = ['key' => $month, 'month' => $d->format('M Y'),
                'rescues' => Animal::whereBetween('rescue_date', $range)->count(),
                'adoptions' => Animal::where('adoption_status', 'Adopted')->whereBetween('adopt_date', $range)->count(),
                'donations' => (float) Donation::whereBetween('donation_date', $range)->sum('amount')];
        }
        return $out;
    }

    /** All months with records plus the latest six, filtered and sorted by the user. */
    private function monthlyData(Request $request): array
    {
        $months = collect(range(5, 0))->map(fn ($i) => now()->startOfMonth()->subMonths($i)->format('Y-m'));
        foreach ([[Animal::class, 'rescue_date'], [Animal::class, 'adopt_date'], [Donation::class, 'donation_date']] as [$model,$field]) {
            foreach ($model::whereNotNull($field)->distinct()->pluck($field) as $date) {
                $month = substr((string)$date, 0, 7);
                if (preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) $months->push($month);
            }
        }
        $monthOptions = $months->unique()->sortDesc()->values()->all();
        $selected = RecordFilters::text($request, 'month');
        if (in_array($selected, $monthOptions, true)) $months = collect([$selected]);
        else $months = collect($monthOptions);
        $direction = RecordFilters::text($request, 'sort') === 'asc' ? 'asc' : 'desc';
        $months = $direction === 'asc' ? $months->sort() : $months->sortDesc();
        return ['monthly' => self::monthly($months->values()->all()), 'monthOptions' => $monthOptions,
            'selectedMonth' => in_array($selected, $monthOptions, true) ? $selected : '', 'direction' => $direction];
    }

    public function home()
    {
        return view('public.home', ['animals' => Animal::withAdoptionDisplay()->whereIn('adoption_status',['Available','Adopted'])->latest('rescue_date')->take(4)->get(),
            'adoptionCounts' => collect(['Available','Pending','Adopted'])->mapWithKeys(fn ($status) => [$status => Animal::publicStatus($status)->count()]),
            'campaigns' => DonationCampaign::where('status', 'Active')->get(), 'monthly' => self::monthly(),
            'stats' => ['Animals Rescued' => Animal::count(), 'Successful Adoptions' => Animal::where('adoption_status', 'Adopted')->count(),
                'Donations Raised' => 'RM '.number_format(DonationCampaign::sum('raised_amount'), 2)]]);
    }

    public function adoption(Request $r)
    {
        $q = Animal::withAdoptionDisplay();
        if ($term = RecordFilters::text($r,'q')) $q->where(fn ($w) => $w->where('name', 'like', "%$term%")->orWhere('animal_code', 'like', "%$term%")->orWhere('breed', 'like', "%$term%")->orWhere('medical_conditions', 'like', "%$term%"));
        foreach (['type', 'gender', 'vaccinated'] as $f) if ($r->filled($f)) $q->where($f, $r->query($f));
        if ($status = RecordFilters::text($r,'adoption_status')) $q->publicStatus($status);
        return view('public.adoption', ['animals' => $q->orderBy('name')->paginate(12)->withQueryString()]);
    }

    public function animal(Animal $animal) { return view('public.animal', compact('animal')); }
    public function foster(Request $r)
    {
        return view('public.foster', [
            'records' => RecordFilters::care(CareRecord::with('animal'), $r)->paginate(10, ['*'], 'care_page')->withQueryString(),
            'fosters' => FosterRecord::with('animal')->where('status', 'Active')->latest('start_date')->get(),
            'careAnimals' => Animal::orderBy('name')->get()->mapWithKeys(fn ($a) => [$a->id=>$a->catalogue_label]),
        ]);
    }
    public function donate() { return view('public.donate', ['campaigns' => DonationCampaign::where('status', 'Active')->get()]); }

    public function storeDonation(Request $r)
    {
        $data = $r->validate(['campaign_id' => 'required|exists:donation_campaigns,id,status,Active', 
            'amount' => 'required|numeric|min:1|max:100000', 'payment_method' => 'required|in:FPX - Maybank,FPX - Bank Islam,FPX - RHB,Touch n Go eWallet'] + NameFields::rules());
        $data = NameFields::complete($data,'donor_name');
        $d = Donation::create($data + ['reference_no' => 'PC-'.strtoupper(Str::random(10)), 'donation_date' => today()]);
        SubmittedFormController::remember($r, 'donations', $d->id);
        return redirect()->route('forms.preview', ['donations', $d->id])->with('ok', 'Demo donation recorded. No real payment was taken.');
    }

    public function storeReport(Request $r)
    {
        $data = $r->validate(collect(config('modules.reports.fields'))->except(['status', 'report_date','animal_id'])->map(fn ($f) => $f[1])->all());
        $data = NameFields::complete($data,'reporter_name');
        if ($r->hasFile('photo_path')) $data['photo_path'] = CrudController::upload($r->file('photo_path'));
        $report = RescueReport::create($data + ['user_id' => Auth::id(), 'report_date' => today(), 'status' => 'Pending']);
        SubmittedFormController::remember($r, 'reports', $report->id);
        return redirect()->route('forms.preview', ['reports', $report->id])->with('ok', 'Report submitted. Our team will follow up.');
    }

    public function adoptForm(Animal $animal)
    {
        abort_unless($animal->display_status === 'Available', 404);
        return view('public.adopt', compact('animal'));
    }

    public function storeApplication(Request $r, Animal $animal)
    {
        $data = $r->validate(collect(config('modules.applications.fields'))->except(['user_id', 'animal_id', 'status', 'applied_date'])->map(fn ($f) => $f[1])->all());
        $data = NameFields::complete($data,'applicant_name');
        $application = DB::transaction(function () use ($data,$animal) {
            $current = Animal::whereKey($animal->id)->lockForUpdate()->firstOrFail();
            if ($current->display_status !== 'Available') {
                throw ValidationException::withMessages(['animal'=>'This animal is no longer available for adoption.']);
            }
            return AdoptionApplication::create($data + ['user_id' => Auth::id(), 'animal_id' => $current->id, 'applied_date' => today(), 'status' => 'Pending']);
        });
        SubmittedFormController::remember($r, 'applications', $application->id);
        return redirect()->route('forms.preview', ['applications', $application->id])->with('ok', 'Application submitted.');
    }

    public function login(Request $r)
    {
        $type = $r->validate(['login_type'=>'required|in:customer,username'])['login_type'];
        if ($type==='customer') {
            $data=$r->validate(['email'=>'required|email|max:191','password'=>'required|string|max:128']);
            $credentials=['email'=>strtolower(trim($data['email'])),'password'=>$data['password'],'role'=>'customer'];
        } else {
            $data=$r->validate(['username'=>'required|string|max:50','password'=>'required|string|max:128']);
            // Staff and existing legacy accounts without an email retain username login.
            // All newly registered customers use email, not their internal username.
            $credentials=['username'=>$data['username'],'password'=>$data['password'],
                fn ($query)=>$query->where(fn ($q)=>$q->whereIn('role',['admin','staff'])->orWhere(fn($legacy)=>$legacy->where('role','customer')->whereNull('email')))];
        }
        if (!Auth::attempt($credentials,$r->boolean('remember'))) {
            return back()->withErrors(['login'=>'Invalid login details. Please check your credentials.'])->onlyInput($type==='customer' ? 'email' : 'username');
        }
        $r->session()->regenerate();
        return redirect()->intended('/dashboard');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect('/');
    }

    public function dashboard(Request $r)
    {
        $user = Auth::user();
        if ($user->role === 'customer') {
            // History and summary are always scoped to the authenticated user, never to a supplied email/ID.
            $myApplications = AdoptionApplication::where('user_id',$user->id);
            $myReports = RescueReport::where('user_id',$user->id);
            $customerCounts=[
                ['label'=>'Rescue reports','value'=>(clone $myReports)->count(),'icon'=>'flag','anchor'=>'myReports'],
                ['label'=>'Adoption applications','value'=>(clone $myApplications)->count(),'icon'=>'file-earmark-text','anchor'=>'myApplications'],
                ['label'=>'Animals adopted','value'=>(clone $myApplications)->where('status','Approved')->distinct()->count('animal_id'),'icon'=>'house-heart','anchor'=>'myApplications'],
                ['label'=>'Applications pending','value'=>(clone $myApplications)->whereIn('status',Animal::OPEN_APPLICATIONS)->count(),'icon'=>'hourglass-split','anchor'=>'myApplications'],
            ];
            $applications = (clone $myApplications)->with('animal');
            $term = RecordFilters::text($r, 'app_q');
            if ($term !== '') $applications->where(function ($q) use ($term) {
                $q->where('reason', 'like', "%$term%")->orWhereHas('animal', fn ($a) => $a->where('name', 'like', "%$term%")->orWhere('animal_code', 'like', "%$term%")->orWhere('breed', 'like', "%$term%"));
            });
            RecordFilters::date($applications, $r, 'applied_date', 'app_');
            $status = RecordFilters::text($r, 'app_status');
            if ($status !== '') $applications->where('status', $status);
            $reports = (clone $myReports)->with(['animal'=>fn ($query)=>$query->withAdoptionDisplay()]);
            $reportTerm = RecordFilters::text($r, 'report_q');
            if ($reportTerm !== '') $reports->where(function ($q) use ($reportTerm) {
                $q->where('location','like',"%$reportTerm%")->orWhere('animal_type','like',"%$reportTerm%")->orWhereHas('animal',fn ($animal)=>$animal->where('animal_code','like',"%$reportTerm%")->orWhere('name','like',"%$reportTerm%"));
            });
            RecordFilters::date($reports, $r, 'report_date', 'report_');
            $reportStatus=RecordFilters::text($r,'report_status');
            if (in_array($reportStatus,config('modules.reports.fields.status')[2],true)) $reports->where('status',$reportStatus);
            return view('public.dashboard', [
                'user' => $user, 'customerCounts'=>$customerCounts,
                'applications' => $applications->latest('applied_date')->latest('id')->paginate(10, ['*'], 'app_page')->withQueryString(),
                'reports' => $reports->latest('report_date')->latest('id')->paginate(10, ['*'], 'report_page')->withQueryString(),
                'careRecords' => RecordFilters::care(CareRecord::with('animal'), $r, 'care_')->paginate(10, ['*'], 'care_page')->withQueryString(),
                'careAnimals' => Animal::orderBy('name')->get()->mapWithKeys(fn ($a) => [$a->id=>$a->catalogue_label]),
            ]);
        }
        return view('public.dashboard', [
            'user' => $user, 'monthly' => self::monthly(), 'campaigns' => DonationCampaign::all(),
            'upcomingCare' => CareRecord::with('animal')->whereIn('status', ['Scheduled', 'Ongoing'])->orderBy('next_due')->limit(5)->get(),
            'recentReports' => RescueReport::latest('id')->limit(3)->get(),
            'recentApplications' => AdoptionApplication::with('animal')->latest('id')->limit(3)->get(),
            'counts' => [
                'Total Animals' => Animal::count(),
                'Vaccinated' => Animal::where('vaccinated', 'Yes')->count(),
                'Care Records' => CareRecord::count(),
                'Pending Apps' => AdoptionApplication::where('status', 'Pending')->count(),
                'Total Donations' => 'RM '.number_format(Donation::sum('amount'), 2),
            ],
        ]);
    }

    public function monthlyReport(Request $request)
    {
        return view('public.monthly', $this->monthlyData($request));
    }

    public function monthlyPdf(Request $request)
    {
        return Pdf::loadView('reports.monthly-pdf', $this->monthlyData($request))->setPaper('a4', 'landscape')
            ->download('pawcare-monthly-rescue-adoption-'.now()->format('Ymd').'.pdf');
    }
}

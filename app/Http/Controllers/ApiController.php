<?php
namespace App\Http\Controllers;

use App\Models\{Animal, CareRecord, Donation, RescueReport};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Support\NameFields;

class ApiController extends Controller
{
    private function payload(): array
    {
        return [
            'status' => 'success', 'api_version' => 'v1', 'timestamp' => now()->toIso8601String(),
            'summary' => [
                'total_animals' => Animal::count(), 'care_records' => CareRecord::count(),
                'total_donations' => (float)Donation::sum('amount'),
            ],
            'monthly' => SiteController::monthly(),
        ];
    }

    public function dashboard()
    {
        return view('public.api', ['payload' => $this->payload()]);
    }

    public function stats()
    {
        return response()->json($this->payload());
    }

    public function careRecords(Request $request)
    {
        $query = CareRecord::with('animal:id,name,animal_code');
        if ($request->filled('animal_id')) {
            $validator = Validator::make($request->query(), ['animal_id' => 'required|integer|min:1']);
            if ($validator->fails()) return response()->json(['message'=>'Invalid animal_id.', 'errors'=>$validator->errors()], 422);
            $query->where('animal_id', $request->query('animal_id'));
        }
        return response()->json($query->latest('care_date')->get());
    }

    public function storeRescue(Request $request)
    {
        $rules = collect(config('modules.reports.fields'))->except(['status','report_date','animal_id'])->map(fn ($field) => $field[1])->all();
        if (!$request->filled('first_name') && $request->filled('reporter_name')) $request->merge(['first_name'=>$request->input('reporter_name')]);
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) return response()->json(['status'=>'error','errors'=>$validator->errors()], 422);
        try { $data = NameFields::complete($validator->validated(),'reporter_name'); }
        catch (\Illuminate\Validation\ValidationException $e) { return response()->json(['status'=>'error','errors'=>$e->errors()],422); }
        if ($request->hasFile('photo_path')) $data['photo_path'] = CrudController::upload($request->file('photo_path'));
        $report = RescueReport::create($data + ['report_date'=>today(), 'status'=>'Pending']);
        return response()->json(['status'=>'success','report_id'=>$report->id,'report_status'=>$report->status], 201);
    }

    /** Extract DDL from the sole canonical import file, never its demonstration records. */
    private function schemaSql(): string
    {
        $file = file_get_contents(database_path('pawcare.sql'));
        abort_if($file===false,500,'Database schema source is missing.');
        $start = strpos($file,'CREATE TABLE');
        $end = strpos($file,'-- END PAWCARE SCHEMA');
        abort_if($start===false || $end===false || $end<=$start,500,'Database schema markers are missing.');
        return "-- PAWCARE Laravel 13: structure only; reference, not the fresh import.\n\n".trim(substr($file,$start,$end-$start))."\n";
    }

    public function schema()
    {
        return view('public.schema', ['schema' => $this->schemaSql()]);
    }

    public function downloadSchema()
    {
        return response($this->schemaSql(),200,[
            'Content-Type'=>'text/plain; charset=UTF-8',
            'Content-Disposition'=>'attachment; filename="pawcare_schema.sql"',
            'Cache-Control'=>'private, no-store',
        ]);
    }
}

<?php
namespace App\Http\Controllers;

use App\Models\{AdoptionApplication, Donation, RescueReport};
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class SubmittedFormController extends Controller
{
    /** Guest submissions are accessible only in the session that created them. */
    public static function remember(Request $request, string $kind, int $id): void
    {
        $key = 'submitted_forms.'.$kind;
        $ids = $request->session()->get($key, []);
        $ids[] = $id;
        $request->session()->put($key, array_slice(array_unique($ids), -50));
    }

    private function document(Request $request, string $kind, int $id): array
    {
        $model = match($kind) {
            'reports' => RescueReport::class,
            'applications' => AdoptionApplication::class,
            'donations' => Donation::class,
            default => abort(404),
        };
        $row = $model::findOrFail($id);
        $user = $request->user();
        $manager = $user && in_array($user->role, ['admin', 'staff'], true);
        $owner = $user && in_array($kind, ['reports', 'applications'], true)
            && $row->user_id !== null && (int)$row->user_id === (int)$user->id;
        $sessionOwner = ($kind==='donations' || ($kind==='reports' && $row->user_id===null))
            && in_array($id, $request->session()->get('submitted_forms.'.$kind, []));
        // Return 404 rather than exposing whether another person's form exists.
        abort_unless($manager || $owner || $sessionOwner, 404);

        $imageUrl = null;
        $imageData = null;
        if ($kind === 'reports') {
            $title = 'Animal Rescue Report';
            $fields = [
                'Report number' => 'PC-R-'.str_pad((string)$id, 5, '0', STR_PAD_LEFT),
                'Report date' => $row->report_date, 'First/given name' => $row->first_name, 'Last name' => $row->last_name, 'Full name' => $row->reporter_name, 'Animal ID' => $row->animal?->animal_code ?? 'Awaiting catalogue ID',
                'Phone number' => $row->phone, 'Animal type' => $row->animal_type,
                'Animal condition' => $row->animal_condition, 'Location found' => $row->location,
                'Description' => $row->description, 'Status' => $row->status,
            ];
            $root = realpath(public_path('uploads'));
            $file = $row->photo_path ? realpath(public_path($row->photo_path)) : false;
            if ($file && $root && str_starts_with($file, $root.DIRECTORY_SEPARATOR) && is_file($file)) {
                $mime = mime_content_type($file);
                if (in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
                    $imageUrl = asset($row->photo_path);
                    if ($mime !== 'image/webp') $imageData = 'data:'.$mime.';base64,'.base64_encode(file_get_contents($file));
                    elseif (function_exists('imagecreatefromwebp')) {
                        $img = @imagecreatefromwebp($file);
                        if ($img) {
                            ob_start(); imagejpeg($img, null, 85); $bytes = ob_get_clean(); imagedestroy($img);
                            $imageData = 'data:image/jpeg;base64,'.base64_encode($bytes);
                        }
                    }
                    $fields['Uploaded photo'] = 'Attached';
                }
            }
            $note = 'A copy of your submitted report. PAWCARE will review the information.';
            $back = $manager ? route('crud.index', 'reports') : url('/report');
        } elseif ($kind === 'applications') {
            $title = 'Adoption Application Form';
            $fields = [
                'Application number' => 'PC-A-'.str_pad((string)$id, 5, '0', STR_PAD_LEFT),
                'Applied date' => $row->applied_date, 'First/given name' => $row->first_name, 'Last name' => $row->last_name, 'Full name' => $row->applicant_name,
                'Phone number' => $row->phone, 'Email' => $row->email,
                'Selected animal' => $row->animal?->catalogue_label.' ('.$row->animal?->breed.')',
                'Reason for adoption' => $row->reason, 'Previous pet experience' => $row->experience,
                'Living situation' => $row->living_situation, 'Additional information' => $row->additional_info,
                'Status' => $row->status,
            ];
            $note = 'A copy of your adoption application. Approval is subject to PAWCARE review.';
            $back = $manager ? route('crud.index', 'applications') : url('/dashboard');
        } else {
            $title = 'Donation Form / Acknowledgement';
            $fields = [
                'Reference number' => $row->reference_no, 'Donation date' => $row->donation_date,
                'First/given name' => $row->first_name, 'Last name' => $row->last_name, 'Full name' => $row->donor_name, 'Campaign' => $row->campaign?->name,
                'Amount' => 'RM '.number_format($row->amount, 2), 'Payment method' => $row->payment_method,
            ];
            $note = 'Coursework demonstration only. No real payment was processed. This is not a tax receipt.';
            $back = $manager ? route('crud.index', 'donations') : url('/donate');
        }
        return compact('kind', 'id', 'title', 'fields', 'note', 'imageUrl', 'imageData', 'back', 'manager');
    }

    public function preview(Request $request, string $kind, int $id)
    {
        return response()->view('forms.preview', $this->document($request, $kind, $id))
            ->header('Cache-Control', 'private, no-store');
    }

    public function download(Request $request, string $kind, int $id)
    {
        $document = $this->document($request, $kind, $id);
        return Pdf::loadView('forms.pdf', $document)->setPaper('a4')->download("pawcare-$kind-$id.pdf")
            ->header('Cache-Control', 'private, no-store');
    }
}

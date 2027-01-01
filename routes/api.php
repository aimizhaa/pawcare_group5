<?php
use App\Http\Controllers\{ApiController, SiteController};
use App\Models\Animal;
use Illuminate\Support\Facades\Route;

// Read-only endpoints return actual database records without customer details.
Route::get('/animals', fn () => Animal::withAdoptionDisplay()->orderBy('id')->get()->each->append('display_status'));
Route::get('/animals/{animal}', fn (Animal $animal) => $animal->load('careRecords')->append('display_status'));
Route::get('/care-records', [ApiController::class, 'careRecords']);
Route::get('/monthly-stats', fn () => SiteController::monthly());
Route::get('/stats', [ApiController::class, 'stats']);
// Public submission validates fields and returns only the new report ID/status.
Route::post('/rescue-reports', [ApiController::class, 'storeRescue'])->middleware('throttle:10,1,api-rescue');

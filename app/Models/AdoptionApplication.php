<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdoptionApplication extends Model
{
    protected $guarded = ['id'];
    public function animal() { return $this->belongsTo(Animal::class); }

    private static function releaseIfNoApproval(int $animalId): void
    {
        $animal=Animal::find($animalId);
        if ($animal && $animal->adoption_status==='Adopted' && !$animal->applications()->where('status','Approved')->exists()) {
            $animal->update(['adoption_status'=>$animal->fosterRecords()->where('status','Active')->exists() ? 'Fostered' : 'Available','adopt_date'=>null]);
        }
    }

    protected static function booted()
    {
        static::saved(function ($application) {
            if ($application->getOriginal('status')==='Approved' && ($application->wasChanged('status') || $application->wasChanged('animal_id'))) {
                self::releaseIfNoApproval((int)$application->getOriginal('animal_id'));
            }
            if ($application->status === 'Approved' && ($application->wasRecentlyCreated || $application->wasChanged('status') || $application->wasChanged('animal_id'))) {
                $application->animal()->update(['adoption_status'=>'Adopted','adopt_date'=>today()]);
            }
        });
        static::deleted(function ($application) {
            if ($application->status==='Approved') self::releaseIfNoApproval((int)$application->animal_id);
        });
    }
}

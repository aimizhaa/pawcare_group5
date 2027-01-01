<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FosterRecord extends Model
{
    protected $guarded = ['id'];
    public function animal() { return $this->belongsTo(Animal::class); }

    private static function synchronize(int $id): void
    {
        $animal=Animal::find($id);
        if (!$animal || $animal->adoption_status==='Adopted') return;
        if ($animal->fosterRecords()->where('status','Active')->exists()) {
            if ($animal->adoption_status==='Under Treatment') return;
            $animal->update(['adoption_status'=>'Fostered']);
        } elseif ($animal->adoption_status==='Fostered') {
            $animal->update(['adoption_status'=>'Available']);
        }
    }

    protected static function booted()
    {
        static::saved(function ($record) {
            if ($record->wasChanged('animal_id')) self::synchronize((int)$record->getOriginal('animal_id'));
            self::synchronize((int)$record->animal_id);
        });
        static::deleted(fn ($record) => self::synchronize((int)$record->animal_id));
    }
}

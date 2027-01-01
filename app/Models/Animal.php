<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Animal extends Model
{
    protected $guarded = ['id'];
    public const OPEN_APPLICATIONS = ['Pending','Under Review'];
    public const PREFIXES = ['Cat'=>'c','Dog'=>'d','Rabbit'=>'r','Other'=>'o'];
    public function careRecords() { return $this->hasMany(CareRecord::class)->latest('care_date'); }
    public function applications() { return $this->hasMany(AdoptionApplication::class); }
    public function openApplications() { return $this->applications()->whereIn('status',self::OPEN_APPLICATIONS); }
    public function fosterRecords() { return $this->hasMany(FosterRecord::class); }
    public function rescueReports() { return $this->hasMany(RescueReport::class); }

    public function scopeWithAdoptionDisplay(Builder $query): Builder
    {
        return $query->withExists('openApplications as has_open_application');
    }

    public function scopePublicStatus(Builder $query, string $status): Builder
    {
        if ($status === 'Pending') return $query->where('adoption_status','Available')->whereHas('openApplications');
        if ($status === 'Available') return $query->where('adoption_status','Available')->whereDoesntHave('openApplications');
        return $query->where('adoption_status',$status);
    }

    public function getDisplayStatusAttribute(): string
    {
        if ($this->adoption_status !== 'Available') return $this->adoption_status;
        $pending = array_key_exists('has_open_application',$this->attributes) ? (bool)$this->attributes['has_open_application'] : $this->openApplications()->exists();
        return $pending ? 'Pending' : 'Available';
    }

    public function getCatalogueLabelAttribute(): string
    {
        return ($this->animal_code ? $this->animal_code.' · ' : '').$this->name;
    }

    public static function nextCodes(): array
    {
        $max = ['c'=>0,'d'=>0,'r'=>0,'o'=>0];
        foreach (static::whereNotNull('animal_code')->pluck('animal_code') as $code) {
            if (preg_match('/^([cdro])(\d+)$/i',$code,$m)) {
                $p=strtolower($m[1]); $max[$p]=max($max[$p],(int)$m[2]);
            }
        }
        $result=[];
        foreach(self::PREFIXES as $type=>$p) $result[$type]=$p.str_pad((string)($max[$p]+1),3,'0',STR_PAD_LEFT);
        return $result;
    }

    public function getPhotoUrlAttribute()
    {
        $path = $this->photo_path ?: 'assets/img/'.\Illuminate\Support\Str::slug($this->name).'.jpg';
        return asset(is_file(public_path($path)) ? $path : 'assets/img/domesticshorthair.jpg');
    }
}

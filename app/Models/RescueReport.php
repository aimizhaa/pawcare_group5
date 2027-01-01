<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class RescueReport extends Model
{
    protected $guarded = ['id'];
    public function animal() { return $this->belongsTo(Animal::class); }
}

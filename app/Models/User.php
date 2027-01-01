<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $guarded = ["id"];
    protected $hidden = ["password", "remember_token", "google_subject"];
    protected $casts = ["password" => "hashed"];
}

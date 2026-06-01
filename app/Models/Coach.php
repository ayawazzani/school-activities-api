<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coach extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'speciality',
    ];

    public function activities()
    {
        return $this->hasMany(Activity::class);
    }
}
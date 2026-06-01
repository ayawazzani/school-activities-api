<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = [
        'title',
        'description',
        'activity_date',
        'location',
        'coach_id',
    ];

    public function coach()
    {
        return $this->belongsTo(Coach::class);
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
    public function students()
{
    return $this->belongsToMany(
        Student::class,
        'registrations'
    );
}
}
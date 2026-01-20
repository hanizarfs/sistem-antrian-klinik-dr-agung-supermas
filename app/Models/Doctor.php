<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function specializations()
    {
        return $this->belongsToMany(Specialization::class, 'doctor_specializations')
            ->withTimestamps();
    }


    // public function specialization()
    // {
    //     return $this->belongsTo(Specialization::class);
    // }
    // public function schedules()
    // {
    //     return $this->hasMany(DoctorSchedule::class);
    // }

    // public function queues()
    // {
    //     return $this->hasMany(Queue::class);
    // }
}

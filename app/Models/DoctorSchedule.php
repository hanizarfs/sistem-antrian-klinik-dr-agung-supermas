<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DoctorSchedule extends Model
{
    use HasFactory;

    protected $guarded = [];


    // Dokter
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    // Poliklinik
    public function polyclinic()
    {
        return $this->belongsTo(Polyclinic::class);
    }

    // Antrean terkait jadwal ini
    public function queues()
    {
        return $this->hasMany(Queue::class);
    }
}

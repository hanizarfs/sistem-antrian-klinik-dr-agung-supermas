<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Specialization extends Model
{
    use HasFactory;

    protected $guarded = [];

    // public function doctors()
    // {
    //     return $this->hasMany(Doctor::class);
    // }

    public function doctors()
    {
        return $this->belongsToMany(Doctor::class, 'doctor_specializations')
            ->withTimestamps();
    }


    public function specializations()
    {
        return $this->hasMany(Specialization::class);
    }
}

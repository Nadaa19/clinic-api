<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'patient_id',
        'doctor_profile_id',
        'appointment_date',
        'appointment_time',
        'status',
        'notes'
    ];

    public function user(){
        return $this->belongsTo(User::class,'patient_id');
    }
    public function doctorProfile(){
        return $this->belongsTo(DoctorProfile::class,'doctor_profile_id');
    }



}

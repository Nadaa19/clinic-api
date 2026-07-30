<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorSchedule extends Model
{
    protected $fillable = [
        'doctor_profile_id',
        'work_day',
        'start_time',
        'end_time'
    ];


    public function doctorProfile(){
        return $this->belongsTo(DoctorProfile::class);
    }
}

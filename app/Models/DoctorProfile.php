<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorProfile extends Model
{
    protected $fillable = [
        'user_id',
        'specialization_id',
        'experience_years',
        'consultation_fee',
        'profile_image',
        'bio'
    ];


    public function user(){
        return $this->belongsTo(User::class , 'user_id');
    }

    public function specialization (){
        return $this->belongsTo(Specialization::class,'specialization_id');
    }

    public function doctorSchedules()
    {
        return $this->hasMany(DoctorSchedule::class);
    }


    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}

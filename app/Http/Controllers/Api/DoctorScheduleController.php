<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\DoctorScheduleRequest;
use App\Models\DoctorSchedule;
use Illuminate\Http\Request;

class DoctorScheduleController extends Controller
{
    public function store(DoctorScheduleRequest $request){
        $doctor_profile = $request->user()->doctorProfile ;
    $exists = DoctorSchedule::where('doctor_profile_id', $doctor_profile->id)
    ->where('work_day', $request->work_day)
    ->where('start_time', $request->start_time)
    ->exists();
        if($exists){
            return response()->json([
                'message'=>'the time already exist '
            ]);
        }
       $doctor_schedule = DoctorSchedule::create([
         'doctor_profile_id'=> $doctor_profile->id,
         'work_day'=>$request->work_day,
         'start_time'=>$request->start_time,
         'end_time'=>$request->end_time
        ]);

        return response()->json([
                'message'=>'the time created successffully ',
                'schedule'=>$doctor_schedule
            ]);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AppointmentRequest;
use App\Models\Appointment;
use App\Models\DoctorSchedule;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function store (AppointmentRequest $request){
        $current_patient_data = $request->user();

        $day=date('l', strtotime($request->appointment_date));

        $doctorAvailable= DoctorSchedule::where('doctor_profile_id', $request->doctor_profile_id)
        ->where('work_day', $day)
        ->where('start_time', '<=', $request->appointment_time)
        ->where('end_time', '>', $request->appointment_time)
        ->exists();

        if (! $doctorAvailable) {
        return response()->json([
            'message' => 'Doctor is not exist at this time.'
        ], 422);
        }



        $isBooked = Appointment::where('doctor_profile_id', $request->doctor_profile_id)
            ->where('appointment_date', $request->appointment_date)
            ->where('appointment_time', $request->appointment_time)
            ->exists();

        if($isBooked){
            return response()->json([
                'message'=>'the time already exist '
            ]);
        }

        $appointment = Appointment::create([
            'patient_id'=>$current_patient_data->id,
            'doctor_profile_id'=>$request->doctor_profile_id,
            'appointment_date'=>$request->appointment_date,
            'appointment_time'=>$request->appointment_time,
            'status'=>'pending',
            'notes'=>$request->notes
        ]);

        return response()->json([
                'message'=>'appointment success ',
                'appointment'=>$appointment
            ]);



    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\DoctorProfileRequest;
use App\Models\DoctorProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DoctorProfileController extends Controller
{
    public function update(DoctorProfileRequest $request){
    $doctor_profile = $request->user()->doctorProfile;
    $path= $doctor_profile->profile_image;

    if($request->hasFile('profile_image')){
        
         if ($doctor_profile->profile_image) {
         Storage::disk('public')->delete($doctor_profile->profile_image);
    }
    $path= $request->file('profile_image')->store('doctor_profiles' , 'public');
    }
       $doctor_profile->update([

            'specialization_id'=>$request->specialization_id,
            'experience_years'=>$request->experience_years,
            'consultation_fee'=>$request->consultation_fee,
            'profile_image'=>$path,
            'bio'=>$request->bio

        ]);

        return response()->json([
            'message'=>'doctor profile updated successffully',
            'doctor_profile' => $doctor_profile,
        ]);
    }
}

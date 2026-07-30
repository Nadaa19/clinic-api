<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\DoctorProfile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function register(RegisterRequest $request){
       $user = User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>$request->password,
            'phone'=>$request->phone,

        ]);
        $user->assignRole($request->role);

        if($request->role == 'doctor'){
            DoctorProfile::create([
                'user_id'=>$user->id
            ]);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message'=>"User registered successfully",
            'user'=>$user,
            'token'=>$token
        ],201);
    }

    public function login(LoginRequest $request){
        $user = User::where('email' , $request->email)->first();
        if(!$user){
            return response()->json([
                'message'=>'Invalid credentials' ,
            ],401);
        }
        if( Hash::check( $request->password , $user->password)) {
            $token = $user->createToken('auth_token')->plainTextToken;
            return response()->json([
                'message'=>' login successffully' ,
                'user'=>$user,
                'token'=>$token
            ]);
           }else{
            return response()->json([
                'message'=>' Invalid credentials' ,
            ],401);
           }




    }

    public function logout(Request $request){
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'message'=>'logout successfully'
        ]);
    }
}

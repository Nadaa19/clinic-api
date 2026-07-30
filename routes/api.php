<?php

use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DoctorProfileController;
use App\Http\Controllers\Api\DoctorScheduleController;
use App\Http\Controllers\Api\SpecializationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class , 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
});

Route::middleware([ 'auth:sanctum', 'role:admin' ])->group(function (){
    Route::post('/specializations', [SpecializationController::class , 'store']);
    Route::get('/specializations', [SpecializationController::class , 'index']);
    Route::get('/specializations/{id}', [SpecializationController::class , 'show']);
    Route::delete('/specializations/{id}', [SpecializationController::class , 'destroy']);
});
Route::middleware(['auth:sanctum' , 'role:doctor'])->group(function(){

    Route::put('/doctor_profile' , [DoctorProfileController::class , 'update']);
    Route::post('/doctor_schedule' , [DoctorScheduleController::class , 'store']);

});

Route::middleware(['auth:sanctum' , 'role:patient'])->group(function(){

    Route::post('/appointment' , [AppointmentController::class , 'store']);

});


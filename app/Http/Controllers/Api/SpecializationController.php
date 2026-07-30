<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Specialization;
use Illuminate\Http\Request;

class SpecializationController extends Controller
{
    public function store(Request $request){
        $request->validate([
            'name'=>'required|unique:specializations,name'
        ]);

       $specialization = Specialization::create([
            'name' => $request->name
        ]);

        return response()->json([
            'message' => 'Specialization created successfully',
            'specialization' => $specialization
        ], 201);

    }
    public function index(){

       $specialization = Specialization::all();

        return response()->json([

            'specialization' => $specialization
        ], 200);

    }
    public function show($id){

        $specialization = Specialization::findOrFail($id);
        return response()->json([

            'specialization' => $specialization
        ]);

    }
    public function destroy($id){

        $specialization = Specialization::findOrFail($id);

        $specialization->delete();

        return response()->json([
            'message'=>'deleted successffully'

        ]);

    }



}

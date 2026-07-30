<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class AppointmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [

            'doctor_profile_id'=>'required|exists:doctor_profiles,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time'=>'required|date_format:H:i',

            'notes'=>'nullable|string|max:255'

        ];

        //  'patient_id',
        // 'doctor_profile_id',
        // 'appointment_date',
        // 'appointment_time',
        // 'status',
        // 'notes'
    }
}

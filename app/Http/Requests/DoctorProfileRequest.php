<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class DoctorProfileRequest extends FormRequest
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

            'specialization_id'=>'required|exists:specializations,id',
            'experience_years'=>"required|integer",
            'consultation_fee'=>'required|integer',
            'profile_image'=>'nullable|image|max:2024',
            'bio' => 'nullable|string'

        ];
    }
    //'user_id',
    //     'specialization_id',
    //     'experience_years',
    //     'consultation_fee',
    //     'profile_image',
    //     'bio'
}

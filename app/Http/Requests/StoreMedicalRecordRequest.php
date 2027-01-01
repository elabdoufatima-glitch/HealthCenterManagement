<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMedicalRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'patient_id' => [
                'required',
                'integer',
                'min:1'
            ],

            'appointment_id' => [
                'nullable',
                'integer',
                'min:1'
            ],

            'diagnosis' => [
                'required',
                'string',
                'min:3',
                'max:1000'
            ],

            'notes' => [
                'nullable',
                'string',
                'max:2000'
            ],
        ];
    }
}
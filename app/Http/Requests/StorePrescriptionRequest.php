<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePrescriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'medical_record_id' => [
                'required',
                'integer',
                'min:1'
            ],

            'medication' => [
                'required',
                'string',
                'min:2',
                'max:255'
            ],

            'dosage' => [
                'required',
                'string',
                'max:255'
            ],

            'instructions' => [
                'nullable',
                'string',
                'max:2000'
            ],
        ];
    }
}
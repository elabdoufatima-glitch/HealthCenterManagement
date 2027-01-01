<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'doctor_id' => [
                'required',
                'integer',
                'min:1'
            ],

            'date' => [
               'required',
               'date_format:Y-m-d',
               'after_or_equal:today'
            ],

            'time' => [
                'required',
                'date_format:H:i'
            ],

            'reason' => [
                'required',
                'string',
                'min:3',
                'max:500'
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'doctor_id.required' => 'Le médecin est obligatoire.',
            'date.required' => 'La date est obligatoire.',
            'date.after_or_equal' => 'La date doit être aujourd’hui ou après.',
            'time.date_format' => 'Le format de l’heure est invalide.',
            'reason.required' => 'Le motif est obligatoire.',
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNotificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'string',
                'min:3',
                'max:255'
            ],

            'message' => [
                'required',
                'string',
                'min:3',
                'max:2000'
            ],

            'type' => [
                'required',
                'string',
                'in:appointment,prescription,general'
            ],
        ];
    }
}
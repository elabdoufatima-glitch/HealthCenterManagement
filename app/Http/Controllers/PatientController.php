<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePatientRequest;

class PatientController extends Controller
{
    public function store(StorePatientRequest $request)
    {
        $validatedData = $request->validated();

        return response()->json([
            'success' => true,
            'message' => 'Patient validation successful!',
            'data' => collect($validatedData)
    ->except('password')
    ->all()
        ]);
    }
}
<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDoctorRequest;

class DoctorController extends Controller
{
    public function store(StoreDoctorRequest $request)
    {
        $validatedData = $request->validated();

        return response()->json([
            'success' => true,
            'message' => 'Doctor validation successful!',
           'data' => collect($validatedData)
    ->except('password')
    ->all()
        ]);
    }
}
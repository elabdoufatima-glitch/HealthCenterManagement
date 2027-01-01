<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDoctorAvailabilityRequest;

class DoctorAvailabilityController extends Controller
{
    public function store(StoreDoctorAvailabilityRequest $request)
    {
        $validatedData = $request->validated();

        return response()->json([
            'success' => true,
            'message' => 'Doctor availability validation successful!',
            'data' => $validatedData
        ]);
    }
}
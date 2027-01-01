<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAppointmentRequest;

class AppointmentController extends Controller
{
    public function store(StoreAppointmentRequest $request)
    {
        $validatedData = $request->validated();

        return response()->json([
            'success' => true,
            'message' => 'Validation successful!',
            'data' => $validatedData
        ]);
    }
}

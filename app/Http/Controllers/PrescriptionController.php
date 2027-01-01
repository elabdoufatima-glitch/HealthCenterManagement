<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePrescriptionRequest;

class PrescriptionController extends Controller
{
    public function store(StorePrescriptionRequest $request)
    {
        $validatedData = $request->validated();

        return response()->json([
            'success' => true,
            'message' => 'Prescription validation successful!',
            'data' => $validatedData
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMedicalRecordRequest;

class MedicalRecordController extends Controller
{
    public function store(StoreMedicalRecordRequest $request)
    {
        $validatedData = $request->validated();

        return response()->json([
            'success' => true,
            'message' => 'Medical record validation successful!',
            'data' => $validatedData
        ]);
    }
}
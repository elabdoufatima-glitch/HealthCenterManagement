<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNurseRequest;

class NurseController extends Controller
{
    public function store(StoreNurseRequest $request)
    {
        $validatedData = $request->validated();

        return response()->json([
            'success' => true,
            'message' => 'Nurse validation successful!',
            'data' => collect($validatedData)
    ->except('password')
    ->all()
        ]);
    }
}
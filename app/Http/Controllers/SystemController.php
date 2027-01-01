<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class SystemController extends Controller
{
    public function status(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Health Center Backend is running!',
            'application' => 'Health Center Management',
            'version' => '1.0.0'
        ]);
    }
}

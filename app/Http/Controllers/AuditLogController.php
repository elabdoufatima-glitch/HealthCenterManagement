<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\JsonResponse;

class AuditLogController extends Controller
{
    public function index(): JsonResponse
    {
        $logs = AuditLog::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $logs
        ]);
    }
}
<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNotificationRequest;

class NotificationController extends Controller
{
    public function store(StoreNotificationRequest $request)
    {
        $validatedData = $request->validated();

        return response()->json([
            'success' => true,
            'message' => 'Notification validation successful!',
            'data' => $validatedData
        ]);
    }
}
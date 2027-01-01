
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SystemController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\NurseController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DoctorAvailabilityController;
use App\Http\Controllers\MedicalRecordController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\AuditLogController;

Route::get('/audit-logs', [AuditLogController::class, 'index']);

Route::post('/notifications', [NotificationController::class, 'store']);

Route::post('/prescriptions', [PrescriptionController::class, 'store']);

Route::post('/medical-records', [MedicalRecordController::class, 'store']);

Route::post('/doctor-availabilities', [DoctorAvailabilityController::class, 'store']);

Route::post('/login', [AuthController::class, 'login']);

Route::post('/nurses', [NurseController::class, 'store']);


Route::post('/doctors', [DoctorController::class, 'store']);

Route::post('/patients', [PatientController::class, 'store']);

Route::post('/appointments', [AppointmentController::class, 'store']);

Route::get('/', function () {
    return view('welcome');
});

Route::get('/system/status', [SystemController::class, 'status']);


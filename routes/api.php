<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PatientApiController;
use App\Http\Controllers\Api\AppointmentApiController;
use App\Http\Controllers\Api\DoctorApiController;
use App\Http\Controllers\Api\InvoiceApiController;
use App\Http\Controllers\Api\AuthApiController;

Route::post('/login', [AuthApiController::class, 'login']);
Route::post('/register', [AuthApiController::class, 'register']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    
    Route::post('/logout', [AuthApiController::class, 'logout']);
    
    Route::apiResource('patients', PatientApiController::class);
    Route::post('/patients/{patient}/files', [PatientApiController::class, 'uploadFile']);
    Route::get('/patients/{patient}/medical-history', [PatientApiController::class, 'medicalHistory']);
    
    Route::apiResource('appointments', AppointmentApiController::class);
    Route::get('/appointments/doctor/{doctor}/available-slots', [AppointmentApiController::class, 'availableSlots']);
    Route::post('/appointments/{appointment}/cancel', [AppointmentApiController::class, 'cancel']);
    Route::post('/appointments/{appointment}/reschedule', [AppointmentApiController::class, 'reschedule']);
    
    Route::apiResource('doctors', DoctorApiController::class);
    Route::get('/doctors/{doctor}/schedule', [DoctorApiController::class, 'schedule']);
    Route::get('/doctors/available', [DoctorApiController::class, 'available']);
    
    Route::apiResource('invoices', InvoiceApiController::class);
    Route::post('/invoices/{invoice}/payments', [InvoiceApiController::class, 'addPayment']);
    Route::get('/invoices/{invoice}/pdf', [InvoiceApiController::class, 'downloadPdf']);
    
    Route::get('/dashboard/stats', function () {
        return response()->json([
            'total_patients' => \App\Models\Patient::count(),
            'today_appointments' => \App\Models\Appointment::today()->count(),
            'pending_invoices' => \App\Models\Invoice::where('status', 'pending')->count(),
            'upcoming_surgeries' => \App\Models\Surgery::where('status', 'scheduled')->count(),
        ]);
    });
});

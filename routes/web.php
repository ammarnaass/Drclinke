<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DiagnosisController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\MedicalFileController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\SurgeryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : view('welcome');
})->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('patients', PatientController::class);

    Route::get('patients/{patient}/files', [MedicalFileController::class, 'index'])->name('patients.files.index');
    Route::post('patients/{patient}/files', [MedicalFileController::class, 'store'])->name('patients.files.store');
    Route::get('medical-files/{medicalFile}/download', [MedicalFileController::class, 'download'])->name('medical-files.download');
    Route::delete('medical-files/{medicalFile}', [MedicalFileController::class, 'destroy'])->name('medical-files.destroy');

    Route::post('patients/{patient}/diagnoses', [DiagnosisController::class, 'store'])->name('patients.diagnoses.store');
    Route::delete('diagnoses/{diagnosis}', [DiagnosisController::class, 'destroy'])->name('diagnoses.destroy');

    Route::post('patients/{patient}/prescriptions', [PrescriptionController::class, 'store'])->name('patients.prescriptions.store');
    Route::delete('prescriptions/{prescription}', [PrescriptionController::class, 'destroy'])->name('prescriptions.destroy');

    Route::get('appointments/calendar', [AppointmentController::class, 'calendar'])->name('appointments.calendar');
    Route::get('appointments/feed', [AppointmentController::class, 'feed'])->name('appointments.feed');
    Route::resource('appointments', AppointmentController::class);

    Route::get('surgeries/{surgery}/export', [SurgeryController::class, 'exportPdf'])->name('surgeries.export');
    Route::resource('surgeries', SurgeryController::class);

    Route::post('invoices/{invoice}/payments', [InvoiceController::class, 'storePayment'])->name('invoices.payments.store');
    Route::resource('invoices', InvoiceController::class);

    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/export/pdf', [ReportController::class, 'exportPdf'])->name('reports.export.pdf');
    Route::get('reports/export/csv', [ReportController::class, 'exportCsv'])->name('reports.export.csv');

    Route::resource('staff', StaffController::class);

    Route::get('chat', [ChatController::class, 'index'])->name('chat.index');
    Route::post('chat/{user}', [ChatController::class, 'send'])->name('chat.send');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

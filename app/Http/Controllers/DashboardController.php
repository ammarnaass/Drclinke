<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Surgery;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $patientsCount = Patient::count();

        $appointmentsQuery = Appointment::query()->where('scheduled_start', '>=', now())->where('status', 'scheduled');
        $surgeriesQuery = Surgery::query();
        $invoicesQuery = Invoice::query()->whereNotIn('status', ['void']);

        if ($user->hasRole('Doctor')) {
            $appointmentsQuery->where('doctor_id', $user->id);
            $surgeriesQuery->where('doctor_id', $user->id);
        }

        $upcomingAppointments = $appointmentsQuery->with(['patient', 'doctor'])->orderBy('scheduled_start')->limit(10)->get();

        $surgeriesCount = (clone $surgeriesQuery)->count();
        $upcomingAppointmentsCount = (clone $appointmentsQuery)->count();

        $outstandingBalance = $invoicesQuery
            ->get()
            ->sum(fn (Invoice $invoice) => (float) $invoice->balance_due);

        return view('dashboard', [
            'patientsCount' => $patientsCount,
            'surgeriesCount' => $surgeriesCount,
            'upcomingAppointmentsCount' => $upcomingAppointmentsCount,
            'outstandingBalance' => $outstandingBalance,
            'upcomingAppointments' => $upcomingAppointments,
        ]);
    }
}

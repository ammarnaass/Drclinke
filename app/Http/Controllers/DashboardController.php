<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Appointment;
use App\Models\Surgery;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_patients' => Patient::count(),
            'active_patients' => Patient::where('is_active', true)->count(),
            'total_doctors' => Doctor::count(),
            'available_doctors' => Doctor::where('is_available', true)->count(),
            'today_appointments' => Appointment::today()->count(),
            'upcoming_appointments' => Appointment::upcoming()->count(),
            'pending_surgeries' => Surgery::where('status', 'scheduled')->count(),
            'completed_surgeries' => Surgery::where('status', 'completed')->count(),
            'pending_invoices' => Invoice::where('status', 'pending')->count(),
            'overdue_invoices' => Invoice::where('status', 'overdue')->count(),
            'total_revenue' => Invoice::where('status', 'paid')->sum('total_amount'),
            'pending_revenue' => Invoice::whereIn('status', ['pending', 'partial'])->sum('remaining_amount'),
        ];

        $todayAppointments = Appointment::with(['patient', 'doctor.user'])
            ->today()
            ->orderBy('appointment_date')
            ->limit(10)
            ->get();

        $upcomingSurgeries = Surgery::with(['patient', 'doctor.user'])
            ->where('status', 'scheduled')
            ->orderBy('scheduled_date')
            ->limit(5)
            ->get();

        $recentPatients = Patient::orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $monthlyAppointments = Appointment::select(
                DB::raw('DATE(appointment_date) as date'),
                DB::raw('count(*) as count')
            )
            ->where('appointment_date', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $appointmentsByStatus = Appointment::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        $surgeryTypes = Surgery::select('surgery_type', DB::raw('count(*) as count'))
            ->groupBy('surgery_type')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'stats',
            'todayAppointments',
            'upcomingSurgeries',
            'recentPatients',
            'monthlyAppointments',
            'appointmentsByStatus',
            'surgeryTypes'
        ));
    }
}

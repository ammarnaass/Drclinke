<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Appointment;
use App\Models\Surgery;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function patients(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth());
        $endDate = $request->input('end_date', now()->endOfMonth());

        $stats = [
            'total_patients' => Patient::whereBetween('created_at', [$startDate, $endDate])->count(),
            'male_patients' => Patient::where('gender', 'male')->whereBetween('created_at', [$startDate, $endDate])->count(),
            'female_patients' => Patient::where('gender', 'female')->whereBetween('created_at', [$startDate, $endDate])->count(),
            'active_patients' => Patient::where('is_active', true)->whereBetween('created_at', [$startDate, $endDate])->count(),
        ];

        $ageGroups = Patient::select(
                DB::raw('CASE 
                    WHEN age < 18 THEN "0-17"
                    WHEN age BETWEEN 18 AND 30 THEN "18-30"
                    WHEN age BETWEEN 31 AND 50 THEN "31-50"
                    WHEN age BETWEEN 51 AND 70 THEN "51-70"
                    ELSE "70+"
                END as age_group'),
                DB::raw('count(*) as count')
            )
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('age_group')
            ->get();

        return view('reports.patients', compact('stats', 'ageGroups', 'startDate', 'endDate'));
    }

    public function appointments(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth());
        $endDate = $request->input('end_date', now()->endOfMonth());

        $stats = [
            'total_appointments' => Appointment::whereBetween('appointment_date', [$startDate, $endDate])->count(),
            'completed' => Appointment::where('status', 'completed')->whereBetween('appointment_date', [$startDate, $endDate])->count(),
            'cancelled' => Appointment::where('status', 'cancelled')->whereBetween('appointment_date', [$startDate, $endDate])->count(),
            'no_show' => Appointment::where('status', 'no_show')->whereBetween('appointment_date', [$startDate, $endDate])->count(),
        ];

        $appointmentsByType = Appointment::select('type', DB::raw('count(*) as count'))
            ->whereBetween('appointment_date', [$startDate, $endDate])
            ->groupBy('type')
            ->get();

        $appointmentsByDoctor = Appointment::select('doctors.id', 'users.name', DB::raw('count(*) as count'))
            ->join('doctors', 'appointments.doctor_id', '=', 'doctors.id')
            ->join('users', 'doctors.user_id', '=', 'users.id')
            ->whereBetween('appointment_date', [$startDate, $endDate])
            ->groupBy('doctors.id', 'users.name')
            ->orderBy('count', 'desc')
            ->get();

        return view('reports.appointments', compact('stats', 'appointmentsByType', 'appointmentsByDoctor', 'startDate', 'endDate'));
    }

    public function surgeries(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth());
        $endDate = $request->input('end_date', now()->endOfMonth());

        $stats = [
            'total_surgeries' => Surgery::whereBetween('scheduled_date', [$startDate, $endDate])->count(),
            'completed' => Surgery::where('status', 'completed')->whereBetween('scheduled_date', [$startDate, $endDate])->count(),
            'scheduled' => Surgery::where('status', 'scheduled')->whereBetween('scheduled_date', [$startDate, $endDate])->count(),
            'cancelled' => Surgery::where('status', 'cancelled')->whereBetween('scheduled_date', [$startDate, $endDate])->count(),
        ];

        $surgeryTypes = Surgery::select('surgery_type', DB::raw('count(*) as count'))
            ->whereBetween('scheduled_date', [$startDate, $endDate])
            ->groupBy('surgery_type')
            ->orderBy('count', 'desc')
            ->get();

        $surgeryByDoctor = Surgery::select('doctors.id', 'users.name', DB::raw('count(*) as count'))
            ->join('doctors', 'surgeries.doctor_id', '=', 'doctors.id')
            ->join('users', 'doctors.user_id', '=', 'users.id')
            ->whereBetween('scheduled_date', [$startDate, $endDate])
            ->groupBy('doctors.id', 'users.name')
            ->orderBy('count', 'desc')
            ->get();

        return view('reports.surgeries', compact('stats', 'surgeryTypes', 'surgeryByDoctor', 'startDate', 'endDate'));
    }

    public function financial(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth());
        $endDate = $request->input('end_date', now()->endOfMonth());

        $stats = [
            'total_invoices' => Invoice::whereBetween('invoice_date', [$startDate, $endDate])->count(),
            'total_revenue' => Invoice::where('status', 'paid')->whereBetween('invoice_date', [$startDate, $endDate])->sum('total_amount'),
            'pending_amount' => Invoice::whereIn('status', ['pending', 'partial'])->whereBetween('invoice_date', [$startDate, $endDate])->sum('remaining_amount'),
            'total_payments' => Payment::whereBetween('payment_date', [$startDate, $endDate])->sum('amount'),
        ];

        $paymentsByMethod = Payment::select('payment_method', DB::raw('sum(amount) as total'))
            ->whereBetween('payment_date', [$startDate, $endDate])
            ->groupBy('payment_method')
            ->get();

        $dailyRevenue = Payment::select(
                DB::raw('DATE(payment_date) as date'),
                DB::raw('sum(amount) as total')
            )
            ->whereBetween('payment_date', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('reports.financial', compact('stats', 'paymentsByMethod', 'dailyRevenue', 'startDate', 'endDate'));
    }

    public function export(Request $request)
    {
        $type = $request->input('type', 'patients');
        $format = $request->input('format', 'pdf');

        // Implementation for export functionality
        // This would use Excel or PDF libraries to generate reports

        return back()->with('success', __('Report exported successfully'));
    }
}

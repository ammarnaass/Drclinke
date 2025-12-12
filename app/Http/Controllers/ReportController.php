<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Diagnosis;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Surgery;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Collection;

class ReportController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Patient::class);

        $patientsCount = Patient::count();
        $completedAppointmentsCount = Appointment::where('status', 'completed')->count();
        $completedSurgeriesCount = Surgery::where('recovery_status', 'recovered')->count();

        $topConditions = Diagnosis::query()
            ->selectRaw('condition, COUNT(*) as total')
            ->groupBy('condition')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        $topSurgeries = Surgery::query()
            ->selectRaw('surgery_type, COUNT(*) as total')
            ->groupBy('surgery_type')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        $invoices = Invoice::query()->whereNotIn('status', ['void'])->get();
        $totalBilled = $invoices->sum(fn (Invoice $i) => (float) $i->total);
        $totalOutstanding = $invoices->sum(fn (Invoice $i) => (float) $i->balance_due);

        return view('reports.index', [
            'patientsCount' => $patientsCount,
            'completedAppointmentsCount' => $completedAppointmentsCount,
            'completedSurgeriesCount' => $completedSurgeriesCount,
            'topConditions' => $topConditions,
            'topSurgeries' => $topSurgeries,
            'totalBilled' => $totalBilled,
            'totalOutstanding' => $totalOutstanding,
        ]);
    }

    public function exportPdf()
    {
        $this->authorize('viewAny', Patient::class);

        $data = $this->getExportData();

        $pdf = Pdf::loadView('reports.pdf', $data);

        return $pdf->download('clinic-report-'.now()->format('Ymd').'.pdf');
    }

    public function exportCsv()
    {
        $this->authorize('viewAny', Patient::class);

        $data = $this->getExportData();

        $lines = [
            ['Metric', 'Value'],
            ['Patients', $data['patientsCount']],
            ['Completed Appointments', $data['completedAppointmentsCount']],
            ['Completed Surgeries', $data['completedSurgeriesCount']],
            ['Total Billed', $data['totalBilled']],
            ['Outstanding Balance', $data['totalOutstanding']],
            [],
            ['Top Conditions', 'Count'],
        ];

        foreach ($data['topConditions'] as $row) {
            $lines[] = [$row->condition, $row->total];
        }

        $lines[] = [];
        $lines[] = ['Top Surgeries', 'Count'];

        foreach ($data['topSurgeries'] as $row) {
            $lines[] = [$row->surgery_type, $row->total];
        }

        $content = collect($lines)->map(fn ($l) => implode(',', array_map(fn ($v) => '"'.str_replace('"', '""', (string) $v).'"', $l)))->implode("\n");

        return response($content, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="clinic-report-'.now()->format('Ymd').'.csv"',
        ]);
    }

    protected function getExportData(): array
    {
        $patientsCount = Patient::count();
        $completedAppointmentsCount = Appointment::where('status', 'completed')->count();
        $completedSurgeriesCount = Surgery::where('recovery_status', 'recovered')->count();

        $topConditions = Diagnosis::query()
            ->selectRaw('condition, COUNT(*) as total')
            ->groupBy('condition')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        $topSurgeries = Surgery::query()
            ->selectRaw('surgery_type, COUNT(*) as total')
            ->groupBy('surgery_type')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        $invoices = Invoice::query()->whereNotIn('status', ['void'])->get();
        $totalBilled = $invoices->sum(fn (Invoice $i) => (float) $i->total);
        $totalOutstanding = $invoices->sum(fn (Invoice $i) => (float) $i->balance_due);

        return [
            'patientsCount' => $patientsCount,
            'completedAppointmentsCount' => $completedAppointmentsCount,
            'completedSurgeriesCount' => $completedSurgeriesCount,
            'topConditions' => $topConditions,
            'topSurgeries' => $topSurgeries,
            'totalBilled' => $totalBilled,
            'totalOutstanding' => $totalOutstanding,
        ];
    }
}

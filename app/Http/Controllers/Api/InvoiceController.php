<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class InvoiceController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Invoice::class, 'invoice');
    }

    public function index(Request $request)
    {
        $query = Invoice::query()->with(['patient'])->latest('issue_date');

        if ($status = $request->string('status')->toString()) {
            $query->where('status', $status);
        }

        return $query->paginate(20);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_id' => ['required', 'integer', 'exists:patients,id'],
            'appointment_id' => ['nullable', 'integer', 'exists:appointments,id'],
            'surgery_id' => ['nullable', 'integer', 'exists:surgeries,id'],
            'issue_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date', 'after_or_equal:issue_date'],
            'status' => ['nullable', Rule::in(['draft', 'sent', 'partial', 'paid', 'void'])],
            'subtotal' => ['required', 'numeric', 'min:0'],
            'tax' => ['nullable', 'numeric', 'min:0'],
            'total' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ]);

        $number = 'INV-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));

        $invoice = Invoice::create([
            ...$data,
            'number' => $number,
            'status' => $data['status'] ?? 'draft',
        ]);

        return response()->json($invoice->load('patient'), 201);
    }

    public function show(Invoice $invoice)
    {
        return $invoice->load(['patient', 'appointment', 'surgery', 'payments']);
    }

    public function update(Request $request, Invoice $invoice)
    {
        $data = $request->validate([
            'patient_id' => ['required', 'integer', 'exists:patients,id'],
            'appointment_id' => ['nullable', 'integer', 'exists:appointments,id'],
            'surgery_id' => ['nullable', 'integer', 'exists:surgeries,id'],
            'issue_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date', 'after_or_equal:issue_date'],
            'status' => ['required', Rule::in(['draft', 'sent', 'partial', 'paid', 'void'])],
            'subtotal' => ['required', 'numeric', 'min:0'],
            'tax' => ['nullable', 'numeric', 'min:0'],
            'total' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ]);

        $invoice->update($data);

        return $invoice->load('patient');
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();

        return response()->json(['message' => 'Deleted']);
    }
}

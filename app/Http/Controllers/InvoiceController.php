<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInvoiceRequest;
use App\Http\Requests\StorePaymentRequest;
use App\Http\Requests\UpdateInvoiceRequest;
use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Payment;
use App\Models\Surgery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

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

        $invoices = $query->paginate(20)->withQueryString();

        return view('invoices.index', [
            'invoices' => $invoices,
        ]);
    }

    public function create()
    {
        $patients = Patient::query()->orderBy('full_name')->limit(1000)->get();
        $appointments = Appointment::query()->with(['patient'])->latest('scheduled_start')->limit(1000)->get();
        $surgeries = Surgery::query()->with(['patient'])->latest('surgery_date')->limit(1000)->get();

        return view('invoices.create', [
            'patients' => $patients,
            'appointments' => $appointments,
            'surgeries' => $surgeries,
        ]);
    }

    public function store(StoreInvoiceRequest $request)
    {
        $data = $request->validated();

        $data['number'] = $this->generateInvoiceNumber();
        $data['status'] = $data['status'] ?? 'draft';

        $invoice = Invoice::create($data);

        return redirect()->route('invoices.show', $invoice)->with('success', __('Invoice created successfully.'));
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['patient', 'appointment', 'surgery', 'payments']);

        return view('invoices.show', [
            'invoice' => $invoice,
        ]);
    }

    public function edit(Invoice $invoice)
    {
        $patients = Patient::query()->orderBy('full_name')->limit(1000)->get();
        $appointments = Appointment::query()->with(['patient'])->latest('scheduled_start')->limit(1000)->get();
        $surgeries = Surgery::query()->with(['patient'])->latest('surgery_date')->limit(1000)->get();

        return view('invoices.edit', [
            'invoice' => $invoice,
            'patients' => $patients,
            'appointments' => $appointments,
            'surgeries' => $surgeries,
        ]);
    }

    public function update(UpdateInvoiceRequest $request, Invoice $invoice)
    {
        $invoice->update($request->validated());

        return redirect()->route('invoices.show', $invoice)->with('success', __('Invoice updated successfully.'));
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();

        return redirect()->route('invoices.index')->with('success', __('Invoice deleted successfully.'));
    }

    public function storePayment(StorePaymentRequest $request, Invoice $invoice)
    {
        $this->authorize('update', $invoice);

        $payment = new Payment($request->validated());
        $payment->invoice_id = $invoice->id;
        $payment->received_by = Auth::id();
        $payment->save();

        $invoice->refresh();

        $paid = (float) $invoice->paid_amount;
        $total = (float) $invoice->total;

        if ($paid >= $total && $total > 0) {
            $invoice->update(['status' => 'paid']);
        } elseif ($paid > 0) {
            $invoice->update(['status' => 'partial']);
        }

        return redirect()->route('invoices.show', $invoice)->with('success', __('Payment recorded successfully.'));
    }

    protected function generateInvoiceNumber(): string
    {
        $prefix = 'INV-'.now()->format('Ymd').'-';

        do {
            $number = $prefix.Str::upper(Str::random(6));
        } while (Invoice::where('number', $number)->exists());

        return $number;
    }
}

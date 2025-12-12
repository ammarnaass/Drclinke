<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceApiController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with(['patient', 'items', 'payments'])->paginate(20);
        
        return response()->json([
            'success' => true,
            'data' => $invoices,
        ]);
    }

    public function show(Invoice $invoice)
    {
        return response()->json([
            'success' => true,
            'data' => $invoice->load(['patient', 'items', 'payments']),
        ]);
    }

    public function addPayment(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,card,bank_transfer,insurance,other',
            'payment_date' => 'required|date',
        ]);

        $payment = $invoice->payments()->create([
            'patient_id' => $invoice->patient_id,
            'payment_date' => $validated['payment_date'],
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'],
            'received_by' => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'data' => $payment,
            'message' => 'Payment added successfully',
        ], 201);
    }
}

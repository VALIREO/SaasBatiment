<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PaymentResource;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $companyId = $user->current_company_id;

        if (!$companyId) {
            $firstCompany = $user->companies()->first();
            if ($firstCompany) {
                $companyId = $firstCompany->id;
                $user->update(['current_company_id' => $companyId]);
            }
        }

        if (!$companyId) return PaymentResource::collection(collect());

        $payments = Payment::where('company_id', $companyId)
            ->with(['invoice', 'paymentMethod', 'recordedBy'])
            ->when($request->invoice_id, fn($q) => $q->where('invoice_id', $request->invoice_id))
            ->when($request->from, fn($q) => $q->where('payment_date', '>=', $request->from))
            ->when($request->to, fn($q) => $q->where('payment_date', '<=', $request->to))
            ->orderByDesc('payment_date')
            ->paginate($request->per_page ?? 15);

        return PaymentResource::collection($payments);
    }

    public function store(Request $request): PaymentResource
    {
        $validated = $request->validate([
            'invoice_id'        => 'required|exists:invoices,id',
            'payment_method_id' => 'nullable|exists:payment_methods,id',
            'amount'            => 'required|numeric|min:0.01',
            'payment_date'      => 'required|date',
            'reference'         => 'nullable|string|max:100',
            'notes'             => 'nullable|string',
        ]);

        $invoice = Invoice::findOrFail($validated['invoice_id']);
        abort_if($invoice->company_id !== $request->user()->current_company_id, 403);
        abort_if($invoice->status === Invoice::STATUS_PAID, 422, 'Facture déjà payée.');
        abort_if($invoice->status === Invoice::STATUS_CANCELLED, 422, 'Facture annulée.');

        $user = $request->user();
        $companyId = $user->current_company_id;
        
        if (!$companyId) {
            $firstCompany = $user->companies()->first();
            if ($firstCompany) {
                $companyId = $firstCompany->id;
                $user->update(['current_company_id' => $companyId]);
            }
        }

        abort_if(!$companyId, 422, "Aucune entreprise active sélectionnée.");

        $payment = Payment::create([
            ...$validated,
            'company_id'  => $companyId,
            'recorded_by' => $user->id,
            'status'      => Payment::STATUS_COMPLETED,
        ]);

        return new PaymentResource($payment->load(['invoice', 'paymentMethod']));
    }

    public function destroy(Request $request, Payment $payment)
    {
        abort_if($payment->company_id !== $request->user()->current_company_id, 403);
        $payment->delete();
        return response()->json(['message' => 'Paiement supprimé.']);
    }
}

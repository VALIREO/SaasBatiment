<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\InvoiceResource;
use App\Models\Company;
use App\Models\Invoice;
use App\Mail\InvoiceMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class InvoiceController extends Controller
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

        if (!$companyId) return InvoiceResource::collection(collect());

        $invoices = Invoice::where('company_id', $companyId)
            ->with(['client', 'currency'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->client_id, fn($q) => $q->where('client_id', $request->client_id))
            ->when($request->search, fn($q) => $q->where('invoice_number', 'like', "%{$request->search}%"))
            ->when($request->from, fn($q) => $q->where('issue_date', '>=', $request->from))
            ->when($request->to, fn($q) => $q->where('issue_date', '<=', $request->to))
            ->orderByDesc('issue_date')
            ->paginate($request->per_page ?? 15);

        return InvoiceResource::collection($invoices);
    }

    public function store(Request $request): InvoiceResource
    {
        $validated = $request->validate([
            'client_id'        => 'required|exists:clients,id',
            'currency_id'      => 'required|exists:currencies,id',
            'issue_date'       => 'required|date',
            'due_date'         => 'nullable|date|after_or_equal:issue_date',
            'reference'        => 'nullable|string|max:100',
            'discount_type'    => 'nullable|in:fixed,percentage',
            'discount_percent' => 'nullable|numeric|min:0|max:100',
            'notes'            => 'nullable|string',
            'terms'            => 'nullable|string',
            'items'            => 'required|array|min:1',
            'items.*.description' => 'required|string',
            'items.*.quantity'    => 'required|numeric|min:0.001',
            'items.*.unit_price'  => 'required|numeric|min:0',
            'items.*.tax_id'      => 'nullable|exists:taxes,id',
            'items.*.discount_percent' => 'nullable|numeric|min:0|max:100',
        ]);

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
        $company = Company::findOrFail($companyId);

        if (!$company->canCreateInvoice()) {
            return response()->json([
                'message' => 'Limite de factures mensuelles atteinte pour votre forfait actuel.',
                'code' => 'plan_limit_reached'
            ], 403);
        }

        $invoiceNumber = $company->generateInvoiceNumber();

        $invoice = Invoice::create([
            ...$validated,
            'company_id'     => $companyId,
            'created_by'     => $request->user()->id,
            'invoice_number' => $invoiceNumber,
            'status'         => Invoice::STATUS_DRAFT,
            'subtotal'       => 0,
            'tax_amount'     => 0,
            'total'          => 0,
            'amount_due'     => 0,
        ]);

        foreach ($validated['items'] as $index => $itemData) {
            $item = $invoice->items()->create([
                ...$itemData,
                'sort_order'    => $index,
                'tax_rate'      => 0,
                'tax_amount'    => 0,
                'discount_amount' => 0,
                'total'         => 0,
            ]);
            $item->calculate();
        }

        $invoice->recalculate();
        $company->incrementInvoiceNumber();

        return new InvoiceResource($invoice->load(['client', 'items', 'currency']));
    }

    public function show(Request $request, Invoice $invoice): InvoiceResource
    {
        $this->authorizeCompany($request, $invoice);
        $invoice->load(['client', 'items.product', 'items.tax', 'items.unit', 'payments.paymentMethod', 'currency', 'createdBy']);
        return new InvoiceResource($invoice);
    }

    public function update(Request $request, Invoice $invoice): InvoiceResource
    {
        $this->authorizeCompany($request, $invoice);
        abort_if($invoice->status === Invoice::STATUS_PAID, 422, 'Impossible de modifier une facture payée.');

        $validated = $request->validate([
            'client_id'        => 'sometimes|exists:clients,id',
            'currency_id'      => 'sometimes|exists:currencies,id',
            'issue_date'       => 'sometimes|date',
            'due_date'         => 'nullable|date',
            'reference'        => 'nullable|string|max:100',
            'notes'            => 'nullable|string',
            'terms'            => 'nullable|string',
            'status'           => 'sometimes|in:draft,sent,cancelled',
        ]);

        $invoice->update($validated);
        return new InvoiceResource($invoice->fresh(['client', 'currency']));
    }

    public function destroy(Request $request, Invoice $invoice)
    {
        $this->authorizeCompany($request, $invoice);
        abort_if($invoice->status === Invoice::STATUS_PAID, 422, 'Impossible de supprimer une facture payée.');
        $invoice->delete();
        return response()->json(['message' => 'Facture supprimée.']);
    }

    public function send(Request $request, Invoice $invoice): InvoiceResource
    {
        $this->authorizeCompany($request, $invoice);
        
        // Mark as sent
        if ($invoice->status === Invoice::STATUS_DRAFT) {
            $invoice->update(['status' => Invoice::STATUS_SENT, 'sent_at' => now()]);
        }

        // Send Email
        Mail::to($invoice->client->email)->send(new InvoiceMail($invoice->load(['company', 'client', 'currency'])));

        return new InvoiceResource($invoice);
    }

    private function authorizeCompany(Request $request, Invoice $invoice): void
    {
        abort_if($invoice->company_id !== $request->user()->current_company_id, 403);
    }
}

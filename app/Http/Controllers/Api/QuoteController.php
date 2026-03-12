<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\QuoteResource;
use App\Models\Quote;
use App\Models\Company;
use Illuminate\Http\Request;

class QuoteController extends Controller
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

        if (!$companyId) return QuoteResource::collection(collect());

        $quotes = Quote::where('company_id', $companyId)
            ->with(['client', 'currency'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->orderByDesc('issue_date')
            ->paginate($request->per_page ?? 15);

        return QuoteResource::collection($quotes);
    }

    public function store(Request $request): QuoteResource
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'currency_id' => 'required|exists:currencies,id',
            'issue_date' => 'required|date',
            'expiry_date' => 'nullable|date|after_or_equal:issue_date',
            'reference' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
            'terms' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string',
            'items.*.quantity' => 'required|numeric|min:0.001',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        $user = $request->user();
        $companyId = $user->current_company_id;
        $company = Company::findOrFail($companyId);
        $quoteNumber = $company->generateQuoteNumber();

        $quote = Quote::create([
            ...$validated,
            'company_id' => $companyId,
            'quote_number' => $quoteNumber,
            'status' => 'draft',
            'subtotal' => 0,
            'tax_amount' => 0,
            'total' => 0,
        ]);

        foreach ($validated['items'] as $index => $itemData) {
            $quote->items()->create([
                ...$itemData,
                'sort_order' => $index,
                'tax_amount' => 0,
                'total' => $itemData['quantity'] * $itemData['unit_price'],
            ]);
        }

        $quote->recalculate();
        $company->incrementQuoteNumber();

        return new QuoteResource($quote->load(['client', 'items', 'currency']));
    }

    public function show(Request $request, Quote $quote): QuoteResource
    {
        abort_if($quote->company_id !== $request->user()->current_company_id, 403);
        $quote->load(['client', 'items', 'currency']);
        return new QuoteResource($quote);
    }

    public function destroy(Request $request, Quote $quote)
    {
        abort_if($quote->company_id !== $request->user()->current_company_id, 403);
        $quote->delete();
        return response()->json(['message' => 'Devis supprimé.']);
    }
}

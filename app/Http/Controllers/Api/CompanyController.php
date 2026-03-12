<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Plan;
use App\Models\Currency;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        return response()->json([
            'data' => $request->user()->companies()->with('plan', 'currency')->get()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
        ]);

        $plan = Plan::where('slug', 'free')->first();
        $currency = Currency::where('is_default', true)->first();

        $company = Company::create([
            ...$validated,
            'owner_id' => $request->user()->id,
            'plan_id' => $plan ? $plan->id : 1,
            'currency_id' => $currency ? $currency->id : 1,
            'invoice_prefix' => 'INV',
            'quote_prefix' => 'QUO',
            'is_active' => true,
        ]);

        $request->user()->companies()->attach($company->id, ['role' => 'owner', 'is_active' => true]);
        
        // Auto-switch to the new company
        $request->user()->update(['current_company_id' => $company->id]);

        return response()->json([
            'message' => 'Entreprise créée avec succès',
            'data' => $company
        ], 201);
    }

    public function update(Request $request)
    {
        $companyId = $request->user()->current_company_id;
        abort_if(!$companyId, 422, "Aucune entreprise active.");
        
        $company = Company::findOrFail($companyId);
        abort_if($company->owner_id !== $request->user()->id, 403);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'tax_number' => 'nullable|string',
            'registration_number' => 'nullable|string',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'country' => 'nullable|string|max:2',
            'invoice_prefix' => 'sometimes|string|max:10',
            'quote_prefix' => 'sometimes|string|max:10',
        ]);

        $company->update($validated);

        return response()->json([
            'message' => 'Paramètres de l\'entreprise mis à jour',
            'data' => $company
        ]);
    }

    public function switch(Request $request, Company $company)
    {
        // Vérifier que l'utilisateur appartient à cette entreprise
        if (!$request->user()->companies()->where('company_id', $company->id)->exists()) {
            abort(403, "Vous n'avez pas accès à cette entreprise.");
        }

        $request->user()->update(['current_company_id' => $company->id]);

        return response()->json([
            'message' => "Vous avez basculé sur l'entreprise : {$company->name}",
            'data' => $company
        ]);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TaxResource;
use App\Models\Tax;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TaxController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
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

        if (!$companyId) return TaxResource::collection(collect());

        $taxes = Tax::where('company_id', $companyId)
            ->orderBy('rate')
            ->get();

        return TaxResource::collection($taxes);
    }

    public function store(Request $request): TaxResource
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'rate' => 'required|numeric|min:0',
            'type' => 'required|in:percentage,fixed',
            'description' => 'nullable|string',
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

        $tax = Tax::create([
            ...$validated,
            'company_id' => $companyId,
            'is_active' => true
        ]);

        return new TaxResource($tax);
    }

    public function update(Request $request, Tax $tax): TaxResource
    {
        abort_if($tax->company_id !== $request->user()->current_company_id, 403);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'rate' => 'sometimes|numeric|min:0',
            'type' => 'sometimes|in:percentage,fixed',
            'description' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        $tax->update($validated);
        return new TaxResource($tax);
    }

    public function destroy(Request $request, Tax $tax)
    {
        abort_if($tax->company_id !== $request->user()->current_company_id, 403);
        $tax->delete();
        return response()->json(['message' => 'Taxe supprimée.']);
    }
}

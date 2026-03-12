<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UnitResource;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UnitController extends Controller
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

        if (!$companyId) return UnitResource::collection(collect());

        $units = Unit::where('company_id', $companyId)
            ->orderBy('name')
            ->get();

        return UnitResource::collection($units);
    }

    public function store(Request $request): UnitResource
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'short_name' => 'required|string|max:50',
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

        $unit = Unit::create([
            ...$validated,
            'company_id' => $companyId
        ]);

        return new UnitResource($unit);
    }

    public function update(Request $request, Unit $unit): UnitResource
    {
        abort_if($unit->company_id !== $request->user()->current_company_id, 403);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'short_name' => 'sometimes|string|max:50',
        ]);

        $unit->update($validated);
        return new UnitResource($unit);
    }

    public function destroy(Request $request, Unit $unit)
    {
        abort_if($unit->company_id !== $request->user()->current_company_id, 403);
        $unit->delete();
        return response()->json(['message' => 'Unité supprimée.']);
    }
}

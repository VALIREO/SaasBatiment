<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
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

        if (!$companyId) return ProductResource::collection(collect());

        $products = Product::where('company_id', $companyId)
            ->with(['unit', 'tax'])
            ->when($request->search, fn($q) => $q->where('name', 'like', "%{$request->search}%")
                ->orWhere('reference', 'like', "%{$request->search}%"))
            ->when($request->type, fn($q) => $q->where('type', $request->type))
            ->active()
            ->orderBy('name')
            ->paginate($request->per_page ?? 15);

        return ProductResource::collection($products);
    }

    public function store(Request $request): ProductResource
    {
        $validated = $request->validate([
            'unit_id'     => 'nullable|exists:units,id',
            'tax_id'      => 'nullable|exists:taxes,id',
            'reference'   => 'nullable|string|max:100',
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'type'        => 'required|in:service,product',
            'price'       => 'required|numeric|min:0',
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

        $product = Product::create([
            ...$validated,
            'company_id' => $companyId
        ]);
        return new ProductResource($product->load(['unit', 'tax']));
    }

    public function show(Request $request, Product $product): ProductResource
    {
        abort_if($product->company_id !== $request->user()->current_company_id, 403);
        return new ProductResource($product->load(['unit', 'tax']));
    }

    public function update(Request $request, Product $product): ProductResource
    {
        abort_if($product->company_id !== $request->user()->current_company_id, 403);

        $validated = $request->validate([
            'unit_id'     => 'nullable|exists:units,id',
            'tax_id'      => 'nullable|exists:taxes,id',
            'reference'   => 'nullable|string|max:100',
            'name'        => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'type'        => 'sometimes|in:service,product',
            'price'       => 'sometimes|numeric|min:0',
            'is_active'   => 'boolean',
        ]);

        $product->update($validated);
        return new ProductResource($product->load(['unit', 'tax']));
    }

    public function destroy(Request $request, Product $product)
    {
        abort_if($product->company_id !== $request->user()->current_company_id, 403);
        $product->delete();
        return response()->json(['message' => 'Produit supprimé.']);
    }
}

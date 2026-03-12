<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ClientResource;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ClientController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();
        $companyId = $user->current_company_id;
        
        // Auto-resolve company if missing but user has companies
        if (!$companyId) {
            $firstCompany = $user->companies()->first();
            if ($firstCompany) {
                $companyId = $firstCompany->id;
                $user->update(['current_company_id' => $companyId]);
            }
        }

        if (!$companyId) {
            return ClientResource::collection(collect());
        }

        $clients = Client::where('company_id', $companyId)
            ->when($request->search, fn($q) => $q->where(fn($sq) => 
                $sq->where('name', 'like', "%{$request->search}%")
                   ->orWhere('email', 'like', "%{$request->search}%")
            ))
            ->when($request->type, fn($q) => $q->where('type', $request->type))
            ->when($request->active !== null, fn($q) => $q->where('is_active', $request->boolean('active')))
            ->withCount('invoices')
            ->orderBy('name')
            ->paginate($request->per_page ?? 15);

        return ClientResource::collection($clients);
    }

    public function store(Request $request): ClientResource
    {
        $validated = $request->validate([
            'type'                => 'required|in:company,individual',
            'name'                => 'required|string|max:255',
            'email'               => 'nullable|email|max:255',
            'phone'               => 'nullable|string|max:50',
            'mobile'              => 'nullable|string|max:50',
            'website'             => 'nullable|url|max:255',
            'tax_number'          => 'nullable|string|max:100',
            'registration_number' => 'nullable|string|max:100',
            'address'             => 'nullable|string|max:500',
            'city'                => 'nullable|string|max:100',
            'state'               => 'nullable|string|max:100',
            'postal_code'         => 'nullable|string|max:20',
            'country'             => 'nullable|string|size:2',
            'currency_code'       => 'nullable|string|size:3',
            'payment_terms'       => 'nullable|integer|min:0|max:365',
            'notes'               => 'nullable|string',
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

        abort_if(!$companyId, 422, "Aucune entreprise active sélectionnée. Veuillez créer une entreprise ou contacter l'administrateur.");
        $company = $user->currentCompany;

        if (!$company->canCreateClient()) {
            return response()->json([
                'message' => 'Limite de clients atteinte pour votre forfait actuel.',
                'code' => 'plan_limit_reached'
            ], 403);
        }

        $client = Client::create([
            ...$validated,
            'company_id' => $companyId
        ]);

        return new ClientResource($client);
    }

    public function show(Request $request, Client $client): ClientResource
    {
        $this->authorizeCompany($request, $client);
        $client->loadCount(['invoices', 'quotes']);
        return new ClientResource($client);
    }

    public function update(Request $request, Client $client): ClientResource
    {
        $this->authorizeCompany($request, $client);

        $validated = $request->validate([
            'type'                => 'sometimes|in:company,individual',
            'name'                => 'sometimes|string|max:255',
            'email'               => 'nullable|email|max:255',
            'phone'               => 'nullable|string|max:50',
            'mobile'              => 'nullable|string|max:50',
            'website'             => 'nullable|url|max:255',
            'tax_number'          => 'nullable|string|max:100',
            'registration_number' => 'nullable|string|max:100',
            'address'             => 'nullable|string|max:500',
            'city'                => 'nullable|string|max:100',
            'state'               => 'nullable|string|max:100',
            'postal_code'         => 'nullable|string|max:20',
            'country'             => 'nullable|string|size:2',
            'currency_code'       => 'nullable|string|size:3',
            'payment_terms'       => 'nullable|integer|min:0|max:365',
            'notes'               => 'nullable|string',
            'is_active'           => 'boolean',
        ]);

        $client->update($validated);
        return new ClientResource($client);
    }

    public function destroy(Request $request, Client $client)
    {
        $this->authorizeCompany($request, $client);
        $client->delete();
        return response()->json(['message' => 'Client supprimé avec succès.']);
    }

    private function authorizeCompany(Request $request, Client $client): void
    {
        abort_if($client->company_id !== $request->user()->current_company_id, 403, 'Accès interdit.');
    }
}

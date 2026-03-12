<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Company;
use App\Models\Plan;
use App\Models\Currency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Inscription d'un nouvel utilisateur
     */
    public function register(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'company_name' => 'required|string|max:255',
        ]);

        // 1. Créer l'utilisateur
        $user = User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
        ]);

        // 2. Trouver le plan gratuit et la devise par défaut
        $plan = Plan::where('slug', 'free')->first();
        $currency = Currency::where('is_default', true)->first();

        // 3. Créer l'entreprise
        $company = Company::create([
            'owner_id' => $user->id,
            'plan_id' => $plan ? $plan->id : null,
            'currency_id' => $currency ? $currency->id : null,
            'name' => $validatedData['company_name'],
            'invoice_prefix' => 'FAC',
            'quote_prefix' => 'DEV',
            'is_active' => true,
        ]);

        // 4. Lier l'utilisateur à l'entreprise et la définir comme active
        $user->update(['current_company_id' => $company->id]);
        $company->users()->attach($user->id, ['role' => 'owner', 'is_active' => true]);

        // 5. Générer le token
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Utilisateur inscrit avec succès',
            'user' => $user->load('currentCompany'),
            'access_token' => $token,
            'token_type' => 'Bearer',
        ], 201);
    }

    /**
     * Connexion
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if (!Auth::attempt($request->only('email', 'password'))) {
            throw ValidationException::withMessages([
                'email' => ['Les identifiants fournis sont incorrects.'],
            ]);
        }

        $user = User::where('email', $request->email)->firstOrFail();

        // Ensure current_company_id is set
        if (!$user->current_company_id) {
            $firstCompany = $user->companies()->first();
            if ($firstCompany) {
                $user->update(['current_company_id' => $firstCompany->id]);
            }
        }

        // $user->tokens()->delete();

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Connexion réussie',
            'user' => $user->load('currentCompany'),
            'access_token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    /**
     * Récupérer l'utilisateur connecté
     */
    public function user(Request $request)
    {
        $user = $request->user();
        
        // Self-healing: Ensure a current_company_id is set if the user has companies
        if (!$user->current_company_id) {
            $firstCompany = $user->companies()->first();
            if ($firstCompany) {
                $user->update(['current_company_id' => $firstCompany->id]);
            }
        }
        
        return response()->json($user->load('currentCompany'));
    }

    /**
     * Déconnexion (Révocation du token)
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Déconnexion réussie'
        ]);
    }
}

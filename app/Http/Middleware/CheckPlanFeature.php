<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPlanFeature
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $feature): Response
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $company = $user->currentCompany;
        if (!$company) {
            return response()->json(['message' => 'Aucune entreprise active.'], 422);
        }

        if (!$company->hasFeature($feature)) {
            return response()->json([
                'message' => "Votre abonnement actuel ne permet pas l'accès à cette fonctionnalité ($feature).",
                'code' => 'plan_limit_reached'
            ], 403);
        }

        return $next($request);
    }
}

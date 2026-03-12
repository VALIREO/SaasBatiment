<?php

namespace App\Traits;

trait HasPlanLimits
{
    /**
     * Check if the company can create a new client.
     */
    public function canCreateClient(): bool
    {
        if (!$this->plan) return false;
        
        $limit = $this->plan->max_clients;
        if ($limit === -1) return true;

        return $this->clients()->count() < $limit;
    }

    /**
     * Check if the company can create a new invoice.
     */
    public function canCreateInvoice(): bool
    {
        if (!$this->plan) return false;

        $limit = $this->plan->max_invoices;
        if ($limit === -1) return true;

        // Limite par mois (comportement SaaS classique)
        return $this->invoices()
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count() < $limit;
    }

    /**
     * Check if the company has access to a specific feature.
     */
    public function hasFeature(string $feature): bool
    {
        if (!$this->plan) return false;

        return match ($feature) {
            'recurring'  => $this->plan->has_recurring,
            'quotes'     => $this->plan->has_quotes,
            'api_access' => $this->plan->has_api_access,
            default      => false,
        };
    }

    /**
     * Get usage percentage for a limit.
     */
    public function getUsage(string $type): array
    {
        if (!$this->plan) return ['current' => 0, 'limit' => 0, 'percent' => 0];

        $current = 0;
        $limit = 0;

        if ($type === 'clients') {
            $current = $this->clients()->count();
            $limit = $this->plan->max_clients;
        } elseif ($type === 'invoices') {
            $current = $this->invoices()
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count();
            $limit = $this->plan->max_invoices;
        }

        return [
            'current' => $current,
            'limit'   => $limit,
            'percent' => ($limit > 0) ? min(100, round(($current / $limit) * 100)) : ($limit == -1 ? 0 : 100),
            'unlimited' => $limit == -1
        ];
    }
}

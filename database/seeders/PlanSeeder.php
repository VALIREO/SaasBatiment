<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Plan;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name'           => 'Free',
                'slug'           => 'free',
                'description'    => 'Parfait pour démarrer. Fonctionnalités de base sans engagement.',
                'price_monthly'  => 0,
                'price_yearly'   => 0,
                'max_clients'    => 5,
                'max_invoices'   => 10,
                'max_users'      => 1,
                'has_recurring'  => false,
                'has_quotes'     => false,
                'has_api_access' => false,
                'is_active'      => true,
                'features'       => ['5 clients', '10 factures/mois', 'PDF basique', 'Email'],
            ],
            [
                'name'           => 'Pro',
                'slug'           => 'pro',
                'description'    => 'Pour les PME et indépendants actifs.',
                'price_monthly'  => 99,
                'price_yearly'   => 990,
                'max_clients'    => -1,
                'max_invoices'   => -1,
                'max_users'      => 5,
                'has_recurring'  => true,
                'has_quotes'     => true,
                'has_api_access' => false,
                'is_active'      => true,
                'features'       => ['Clients illimités', 'Factures illimitées', 'Devis', 'Factures récurrentes', 'Multi-devises', '5 utilisateurs'],
            ],
            [
                'name'           => 'Enterprise',
                'slug'           => 'enterprise',
                'description'    => 'Pour les grandes entreprises avec besoins avancés.',
                'price_monthly'  => 299,
                'price_yearly'   => 2990,
                'max_clients'    => -1,
                'max_invoices'   => -1,
                'max_users'      => -1,
                'has_recurring'  => true,
                'has_quotes'     => true,
                'has_api_access' => true,
                'is_active'      => true,
                'features'       => ['Tout Pro', 'Utilisateurs illimités', 'API Access', 'Support prioritaire', 'Export comptable'],
            ],
        ];

        foreach ($plans as $plan) {
            Plan::updateOrCreate(['slug' => $plan['slug']], $plan);
        }
    }
}

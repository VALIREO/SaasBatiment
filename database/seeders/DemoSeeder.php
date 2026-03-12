<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Company;
use App\Models\Plan;
use App\Models\Currency;
use App\Models\Tax;
use App\Models\Unit;
use App\Models\PaymentMethod;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Créer un super admin
        $superAdmin = User::updateOrCreate(
            ['email' => 'admin@invoicesaas.com'],
            [
                'name'           => 'Super Admin',
                'password'       => bcrypt('password'),
                'is_super_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        // 2. Créer un utilisateur demo
        $owner = User::updateOrCreate(
            ['email' => 'demo@invoicesaas.com'],
            [
                'name'           => 'Ahmed Demo',
                'password'       => bcrypt('password'),
                'is_super_admin' => false,
                'email_verified_at' => now(),
            ]
        );

        // 3. Créer une entreprise demo
        $plan     = Plan::where('slug', 'pro')->first();
        $currency = Currency::where('code', 'MAD')->first();

        $company = Company::updateOrCreate(
            ['name' => 'Société Demo SARL'],
            [
                'owner_id'    => $owner->id,
                'plan_id'     => $plan->id,
                'currency_id' => $currency->id,
                'email'       => 'contact@demo-sarl.ma',
                'phone'       => '+212 5 22 00 00 00',
                'tax_number'  => 'MA12345678',
                'address'     => '123, Boulevard Hassan II',
                'city'        => 'Casablanca',
                'country'     => 'MA',
                'invoice_prefix' => 'FAC',
                'quote_prefix'   => 'DEV',
                'payment_terms'  => 30,
                'is_active'      => true,
                'trial_ends_at'  => now()->addDays(14),
            ]
        );

        $owner->update(['current_company_id' => $company->id]);
        $company->users()->syncWithoutDetaching([
            $owner->id => ['role' => 'owner', 'is_active' => true]
        ]);

        // 4. Taxes par défaut
        Tax::updateOrCreate(['company_id' => $company->id, 'name' => 'TVA 20%'],
            ['abbreviation' => 'TVA', 'rate' => 20, 'type' => 'percentage', 'is_default' => true, 'is_active' => true]);
        Tax::updateOrCreate(['company_id' => $company->id, 'name' => 'TVA 14%'],
            ['abbreviation' => 'TVA', 'rate' => 14, 'type' => 'percentage', 'is_default' => false, 'is_active' => true]);
        Tax::updateOrCreate(['company_id' => $company->id, 'name' => 'Sans TVA'],
            ['abbreviation' => 'HT', 'rate' => 0, 'type' => 'percentage', 'is_default' => false, 'is_active' => true]);

        // 5. Unités par défaut
        Unit::updateOrCreate(['company_id' => $company->id, 'name' => 'Heure'],    ['abbreviation' => 'h']);
        Unit::updateOrCreate(['company_id' => $company->id, 'name' => 'Jour'],     ['abbreviation' => 'j']);
        Unit::updateOrCreate(['company_id' => $company->id, 'name' => 'Pièce'],    ['abbreviation' => 'pcs']);
        Unit::updateOrCreate(['company_id' => $company->id, 'name' => 'Forfait'],  ['abbreviation' => 'forf.']);
        Unit::updateOrCreate(['company_id' => $company->id, 'name' => 'Mois'],     ['abbreviation' => 'mois']);

        // 6. Méthodes de paiement par défaut
        PaymentMethod::updateOrCreate(['company_id' => $company->id, 'name' => 'Virement bancaire'],
            ['type' => 'bank_transfer', 'instructions' => 'RIB: 007 780 0012345678901234', 'is_default' => true]);
        PaymentMethod::updateOrCreate(['company_id' => $company->id, 'name' => 'Chèque'],
            ['type' => 'cheque', 'is_default' => false]);
        PaymentMethod::updateOrCreate(['company_id' => $company->id, 'name' => 'Espèces'],
            ['type' => 'cash', 'is_default' => false]);

        $this->command->info('✅ Données demo créées : admin@invoicesaas.com / demo@invoicesaas.com (password: password)');
    }
}

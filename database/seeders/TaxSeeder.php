<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tax;
use App\Models\Company;

class TaxSeeder extends Seeder
{
    public function run(): void
    {
        $companies = Company::all();

        if ($companies->isEmpty()) {
            $this->command->info('Aucune entreprise trouvée. Les taxes ne peuvent pas être générées sans entreprise.');
            return;
        }

        $defaultTaxes = [
            ['name' => 'TVA 20%', 'abbreviation' => 'TVA', 'rate' => 20, 'type' => 'percentage', 'is_default' => true, 'is_active' => true],
            ['name' => 'TVA 14%', 'abbreviation' => 'TVA', 'rate' => 14, 'type' => 'percentage', 'is_default' => false, 'is_active' => true],
            ['name' => 'TVA 10%', 'abbreviation' => 'TVA', 'rate' => 10, 'type' => 'percentage', 'is_default' => false, 'is_active' => true],
            ['name' => 'Sans TVA', 'abbreviation' => 'HT',  'rate' => 0,  'type' => 'percentage', 'is_default' => false, 'is_active' => true],
        ];

        foreach ($companies as $company) {
            foreach ($defaultTaxes as $tax) {
                Tax::firstOrCreate(
                    [
                        'company_id' => $company->id,
                        'name' => $tax['name']
                    ],
                    $tax
                );
            }
        }

        $this->command->info('Taxes de base créées pour toutes les entreprises.');
    }
}

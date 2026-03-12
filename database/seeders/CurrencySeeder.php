<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Currency;

class CurrencySeeder extends Seeder
{
    public function run(): void
    {
        $currencies = [
            ['name' => 'Dirham marocain',       'code' => 'MAD', 'symbol' => 'DH',  'symbol_position' => 'after',  'decimal_places' => 2, 'exchange_rate' => 1,       'is_default' => true],
            ['name' => 'Euro',                  'code' => 'EUR', 'symbol' => '€',   'symbol_position' => 'after',  'decimal_places' => 2, 'exchange_rate' => 10.85,   'is_default' => false],
            ['name' => 'Dollar américain',      'code' => 'USD', 'symbol' => '$',   'symbol_position' => 'before', 'decimal_places' => 2, 'exchange_rate' => 9.98,    'is_default' => false],
            ['name' => 'Livre sterling',        'code' => 'GBP', 'symbol' => '£',   'symbol_position' => 'before', 'decimal_places' => 2, 'exchange_rate' => 12.70,   'is_default' => false],
            ['name' => 'Franc suisse',          'code' => 'CHF', 'symbol' => 'CHF', 'symbol_position' => 'before', 'decimal_places' => 2, 'exchange_rate' => 11.30,   'is_default' => false],
            ['name' => 'Dinar algérien',        'code' => 'DZD', 'symbol' => 'DA',  'symbol_position' => 'after',  'decimal_places' => 2, 'exchange_rate' => 0.074,   'is_default' => false],
            ['name' => 'Dinar tunisien',        'code' => 'TND', 'symbol' => 'DT',  'symbol_position' => 'after',  'decimal_places' => 3, 'exchange_rate' => 3.25,    'is_default' => false],
        ];

        foreach ($currencies as $currency) {
            Currency::updateOrCreate(['code' => $currency['code']], $currency);
        }
    }
}

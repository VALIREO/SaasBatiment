<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'code', 'symbol', 'symbol_position',
        'decimal_places', 'decimal_separator', 'thousands_separator',
        'exchange_rate', 'is_default', 'is_active',
    ];

    protected $casts = [
        'exchange_rate' => 'decimal:6',
        'is_default'    => 'boolean',
        'is_active'     => 'boolean',
    ];

    // Relations
    public function companies()
    {
        return $this->hasMany(Company::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    // Helpers
    public function format(float $amount): string
    {
        $formatted = number_format($amount, $this->decimal_places, $this->decimal_separator, $this->thousands_separator);
        return $this->symbol_position === 'before'
            ? $this->symbol . ' ' . $formatted
            : $formatted . ' ' . $this->symbol;
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public static function getDefault(): self
    {
        return static::where('is_default', true)->firstOrFail();
    }
}

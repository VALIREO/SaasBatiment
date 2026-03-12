<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'description', 'price_monthly', 'price_yearly',
        'max_clients', 'max_invoices', 'max_users',
        'has_recurring', 'has_quotes', 'has_api_access',
        'is_active', 'features',
    ];

    protected $casts = [
        'price_monthly'   => 'decimal:2',
        'price_yearly'    => 'decimal:2',
        'has_recurring'   => 'boolean',
        'has_quotes'      => 'boolean',
        'has_api_access'  => 'boolean',
        'is_active'       => 'boolean',
        'features'        => 'array',
    ];

    // Relations
    public function companies()
    {
        return $this->hasMany(Company::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}

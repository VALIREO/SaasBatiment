<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id', 'name', 'type', 'instructions',
        'is_default', 'is_active',
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'is_active'  => 'boolean',
    ];

    public function company()  { return $this->belongsTo(Company::class); }
    public function payments() { return $this->hasMany(Payment::class); }

    public function scopeActive($query) { return $query->where('is_active', true); }
}

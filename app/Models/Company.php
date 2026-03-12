<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Traits\HasPlanLimits;

class Company extends Model
{
    use HasFactory, SoftDeletes, HasPlanLimits;

    protected $fillable = [
        'owner_id', 'plan_id', 'currency_id', 'name', 'email', 'phone',
        'website', 'tax_number', 'registration_number', 'address', 'city',
        'state', 'postal_code', 'country', 'logo', 'invoice_prefix',
        'invoice_next_number', 'quote_prefix', 'quote_next_number',
        'payment_terms', 'invoice_footer', 'timezone', 'date_format',
        'is_active', 'trial_ends_at',
    ];

    protected $casts = [
        'is_active'      => 'boolean',
        'trial_ends_at'  => 'datetime',
    ];

    // Relations
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'company_user')
            ->withPivot('role', 'is_active')
            ->withTimestamps();
    }

    public function clients()
    {
        return $this->hasMany(Client::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function quotes()
    {
        return $this->hasMany(Quote::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function taxes()
    {
        return $this->hasMany(Tax::class);
    }

    public function units()
    {
        return $this->hasMany(Unit::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function paymentMethods()
    {
        return $this->hasMany(PaymentMethod::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function recurringInvoices()
    {
        return $this->hasMany(RecurringInvoice::class);
    }

    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    // Helpers
    public function generateInvoiceNumber(): string
    {
        $number = str_pad($this->invoice_next_number, 4, '0', STR_PAD_LEFT);
        return $this->invoice_prefix . '-' . date('Y') . '-' . $number;
    }

    public function generateQuoteNumber(): string
    {
        $number = str_pad($this->quote_next_number, 4, '0', STR_PAD_LEFT);
        return $this->quote_prefix . '-' . date('Y') . '-' . $number;
    }

    public function incrementInvoiceNumber(): void
    {
        $this->increment('invoice_next_number');
    }

    public function incrementQuoteNumber(): void
    {
        $this->increment('quote_next_number');
    }

    public function isOnTrial(): bool
    {
        return $this->trial_ends_at && $this->trial_ends_at->isFuture();
    }
}

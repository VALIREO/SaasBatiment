<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id', 'company_id', 'payment_method_id', 'recorded_by',
        'amount', 'exchange_rate', 'currency_code', 'payment_date',
        'reference', 'status', 'notes',
    ];

    protected $casts = [
        'amount'        => 'decimal:2',
        'exchange_rate' => 'decimal:6',
        'payment_date'  => 'date',
    ];

    const STATUS_COMPLETED = 'completed';
    const STATUS_PENDING   = 'pending';
    const STATUS_FAILED    = 'failed';
    const STATUS_REFUNDED  = 'refunded';

    // Relations
    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class)->withTrashed();
    }

    public function recordedBy()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    // Hooks
    protected static function booted(): void
    {
        static::created(function (Payment $payment) {
            $payment->invoice->updatePaymentStatus();
        });

        static::deleted(function (Payment $payment) {
            $payment->invoice->updatePaymentStatus();
        });
    }
}

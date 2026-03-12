<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'company_id', 'client_id', 'currency_id', 'created_by',
        'invoice_number', 'status', 'issue_date', 'due_date', 'reference',
        'subtotal', 'discount_amount', 'discount_type', 'discount_percent',
        'tax_amount', 'total', 'amount_paid', 'amount_due', 'exchange_rate',
        'notes', 'terms', 'footer', 'sent_at', 'viewed_at', 'paid_at',
    ];

    protected $casts = [
        'issue_date'  => 'date',
        'due_date'    => 'date',
        'subtotal'    => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'discount_percent' => 'decimal:2',
        'tax_amount'  => 'decimal:2',
        'total'       => 'decimal:2',
        'amount_paid' => 'decimal:2',
        'amount_due'  => 'decimal:2',
        'sent_at'     => 'datetime',
        'viewed_at'   => 'datetime',
        'paid_at'     => 'datetime',
    ];

    const STATUS_DRAFT    = 'draft';
    const STATUS_SENT     = 'sent';
    const STATUS_VIEWED   = 'viewed';
    const STATUS_PARTIAL  = 'partial';
    const STATUS_PAID     = 'paid';
    const STATUS_OVERDUE  = 'overdue';
    const STATUS_CANCELLED = 'cancelled';

    // Relations
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items()
    {
        return $this->hasMany(InvoiceItem::class)->orderBy('sort_order');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function creditNotes()
    {
        return $this->hasMany(CreditNote::class);
    }

    // Scopes
    public function scopeForCompany($query, int $companyId)
    {
        return $query->where('company_id', $companyId);
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', self::STATUS_SENT)
            ->orWhere('status', self::STATUS_PARTIAL)
            ->where('due_date', '<', now());
    }

    // Helpers
    public function isPaid(): bool
    {
        return $this->status === self::STATUS_PAID;
    }

    public function isOverdue(): bool
    {
        return in_array($this->status, [self::STATUS_SENT, self::STATUS_PARTIAL, self::STATUS_PARTIAL])
            && $this->due_date
            && $this->due_date->isPast();
    }

    public function recalculate(): void
    {
        $this->subtotal      = $this->items->sum('total') + $this->items->sum('discount_amount');
        $this->tax_amount    = $this->items->sum('tax_amount');
        $this->discount_amount = $this->items->sum('discount_amount');
        $this->total         = $this->items->sum('total') + $this->tax_amount;
        $this->amount_due    = $this->total - $this->amount_paid;
        $this->save();
    }

    public function updatePaymentStatus(): void
    {
        $paid = $this->payments()->where('status', 'completed')->sum('amount');
        $this->amount_paid = $paid;
        $this->amount_due  = $this->total - $paid;

        if ($paid >= $this->total) {
            $this->status   = self::STATUS_PAID;
            $this->paid_at  = now();
        } elseif ($paid > 0) {
            $this->status = self::STATUS_PARTIAL;
        }

        $this->save();
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Quote extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'company_id', 'client_id', 'currency_id', 'created_by', 'invoice_id',
        'quote_number', 'status', 'issue_date', 'expiry_date',
        'subtotal', 'discount_amount', 'discount_type', 'discount_percent',
        'tax_amount', 'total', 'notes', 'terms',
        'sent_at', 'viewed_at', 'accepted_at', 'rejected_at',
    ];

    protected $casts = [
        'issue_date'    => 'date',
        'expiry_date'   => 'date',
        'subtotal'      => 'decimal:2',
        'discount_amount'  => 'decimal:2',
        'discount_percent' => 'decimal:2',
        'tax_amount'    => 'decimal:2',
        'total'         => 'decimal:2',
        'sent_at'       => 'datetime',
        'viewed_at'     => 'datetime',
        'accepted_at'   => 'datetime',
        'rejected_at'   => 'datetime',
    ];

    const STATUS_DRAFT     = 'draft';
    const STATUS_SENT      = 'sent';
    const STATUS_VIEWED    = 'viewed';
    const STATUS_ACCEPTED  = 'accepted';
    const STATUS_REJECTED  = 'rejected';
    const STATUS_EXPIRED   = 'expired';
    const STATUS_CANCELLED = 'cancelled';

    // Relations
    public function company()    { return $this->belongsTo(Company::class); }
    public function client()     { return $this->belongsTo(Client::class); }
    public function currency()   { return $this->belongsTo(Currency::class); }
    public function createdBy()  { return $this->belongsTo(User::class, 'created_by'); }
    public function invoice()    { return $this->belongsTo(Invoice::class); }

    public function items()
    {
        return $this->hasMany(QuoteItem::class)->orderBy('sort_order');
    }

    // Helpers
    public function isExpired(): bool
    {
        return $this->expiry_date && $this->expiry_date->isPast()
            && !in_array($this->status, [self::STATUS_ACCEPTED, self::STATUS_REJECTED, self::STATUS_CANCELLED]);
    }

    public function convertToInvoice(): Invoice
    {
        $company = $this->company;

        $invoice = Invoice::create([
            'company_id'     => $this->company_id,
            'client_id'      => $this->client_id,
            'currency_id'    => $this->currency_id,
            'created_by'     => auth()->id(),
            'invoice_number' => $company->generateInvoiceNumber(),
            'status'         => Invoice::STATUS_DRAFT,
            'issue_date'     => now()->toDateString(),
            'due_date'       => now()->addDays($company->payment_terms)->toDateString(),
            'subtotal'       => $this->subtotal,
            'discount_amount'=> $this->discount_amount,
            'discount_percent'=> $this->discount_percent,
            'tax_amount'     => $this->tax_amount,
            'total'          => $this->total,
            'amount_due'     => $this->total,
            'notes'          => $this->notes,
            'terms'          => $this->terms,
        ]);

        foreach ($this->items as $item) {
            $invoice->items()->create($item->only([
                'product_id', 'tax_id', 'unit_id', 'description', 'details',
                'quantity', 'unit_price', 'discount_percent', 'discount_amount',
                'tax_rate', 'tax_amount', 'total', 'sort_order',
            ]));
        }

        $company->incrementInvoiceNumber();
        $this->update(['invoice_id' => $invoice->id, 'status' => self::STATUS_ACCEPTED]);

        return $invoice;
    }
}

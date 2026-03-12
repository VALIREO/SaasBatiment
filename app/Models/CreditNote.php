<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CreditNote extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'company_id', 'client_id', 'invoice_id', 'currency_id', 'created_by',
        'credit_note_number', 'status', 'issue_date',
        'subtotal', 'tax_amount', 'total', 'amount_applied', 'amount_remaining',
        'reason', 'notes',
    ];

    protected $casts = [
        'issue_date'      => 'date',
        'subtotal'        => 'decimal:2',
        'tax_amount'      => 'decimal:2',
        'total'           => 'decimal:2',
        'amount_applied'  => 'decimal:2',
        'amount_remaining'=> 'decimal:2',
    ];

    public function company()   { return $this->belongsTo(Company::class); }
    public function client()    { return $this->belongsTo(Client::class); }
    public function invoice()   { return $this->belongsTo(Invoice::class)->withTrashed(); }
    public function currency()  { return $this->belongsTo(Currency::class); }
    public function createdBy() { return $this->belongsTo(User::class, 'created_by'); }

    public function items()
    {
        return $this->hasMany(CreditNoteItem::class);
    }
}

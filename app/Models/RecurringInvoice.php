<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecurringInvoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id', 'client_id', 'invoice_id', 'name', 'status',
        'frequency', 'frequency_value', 'start_date', 'next_invoice_date',
        'end_date', 'max_occurrences', 'total_sent', 'payment_terms',
        'auto_send', 'template',
    ];

    protected $casts = [
        'start_date'        => 'date',
        'next_invoice_date' => 'date',
        'end_date'          => 'date',
        'auto_send'         => 'boolean',
        'template'          => 'array',
    ];

    const FREQ_WEEKLY    = 'weekly';
    const FREQ_MONTHLY   = 'monthly';
    const FREQ_QUARTERLY = 'quarterly';
    const FREQ_YEARLY    = 'yearly';

    public function company() { return $this->belongsTo(Company::class); }
    public function client()  { return $this->belongsTo(Client::class); }
    public function invoice() { return $this->belongsTo(Invoice::class)->withTrashed(); }

    public function computeNextDate(): \Carbon\Carbon
    {
        return match($this->frequency) {
            self::FREQ_WEEKLY    => $this->next_invoice_date->addWeeks($this->frequency_value),
            self::FREQ_MONTHLY   => $this->next_invoice_date->addMonths($this->frequency_value),
            self::FREQ_QUARTERLY => $this->next_invoice_date->addMonths(3 * $this->frequency_value),
            self::FREQ_YEARLY    => $this->next_invoice_date->addYears($this->frequency_value),
        };
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuoteItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'quote_id', 'product_id', 'tax_id', 'unit_id',
        'description', 'details', 'quantity', 'unit_price',
        'discount_percent', 'discount_amount', 'tax_rate',
        'tax_amount', 'total', 'sort_order',
    ];

    protected $casts = [
        'quantity'         => 'decimal:3',
        'unit_price'       => 'decimal:2',
        'discount_percent' => 'decimal:2',
        'discount_amount'  => 'decimal:2',
        'tax_rate'         => 'decimal:2',
        'tax_amount'       => 'decimal:2',
        'total'            => 'decimal:2',
    ];

    public function quote()   { return $this->belongsTo(Quote::class); }
    public function product() { return $this->belongsTo(Product::class)->withTrashed(); }
    public function tax()     { return $this->belongsTo(Tax::class); }
    public function unit()    { return $this->belongsTo(Unit::class); }
}

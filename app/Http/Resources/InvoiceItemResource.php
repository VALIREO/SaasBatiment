<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InvoiceItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'description'      => $this->description,
            'details'          => $this->details,
            'quantity'         => $this->quantity,
            'unit_price'       => $this->unit_price,
            'discount_percent' => $this->discount_percent,
            'discount_amount'  => $this->discount_amount,
            'tax_rate'         => $this->tax_rate,
            'tax_amount'       => $this->tax_amount,
            'total'            => $this->total,
            'sort_order'       => $this->sort_order,
            'product'          => $this->whenLoaded('product', fn() => [
                'id'   => $this->product->id,
                'name' => $this->product->name,
            ]),
            'unit'             => $this->whenLoaded('unit', fn() => [
                'id'           => $this->unit->id,
                'name'         => $this->unit->name,
                'abbreviation' => $this->unit->abbreviation,
            ]),
            'tax'              => $this->whenLoaded('tax', fn() => [
                'id'   => $this->tax->id,
                'name' => $this->tax->name,
                'rate' => $this->tax->rate,
            ]),
        ];
    }
}

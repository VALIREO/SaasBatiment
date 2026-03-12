<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'amount'        => $this->amount,
            'currency_code' => $this->currency_code,
            'payment_date'  => $this->payment_date?->format('Y-m-d'),
            'reference'     => $this->reference,
            'status'        => $this->status,
            'notes'         => $this->notes,
            'invoice'       => $this->whenLoaded('invoice', fn() => [
                'id'             => $this->invoice->id,
                'invoice_number' => $this->invoice->invoice_number,
                'total'          => $this->invoice->total,
            ]),
            'payment_method' => $this->whenLoaded('paymentMethod', fn() => [
                'id'   => $this->paymentMethod->id,
                'name' => $this->paymentMethod->name,
                'type' => $this->paymentMethod->type,
            ]),
            'recorded_by'   => $this->whenLoaded('recordedBy', fn() => [
                'id'   => $this->recordedBy->id,
                'name' => $this->recordedBy->name,
            ]),
            'created_at'    => $this->created_at,
        ];
    }
}

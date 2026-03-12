<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InvoiceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'invoice_number'   => $this->invoice_number,
            'status'           => $this->status,
            'status_label'     => $this->getStatusLabel(),
            'issue_date'       => $this->issue_date?->format('Y-m-d'),
            'due_date'         => $this->due_date?->format('Y-m-d'),
            'reference'        => $this->reference,
            'subtotal'         => $this->subtotal,
            'discount_amount'  => $this->discount_amount,
            'discount_percent' => $this->discount_percent,
            'tax_amount'       => $this->tax_amount,
            'total'            => $this->total,
            'amount_paid'      => $this->amount_paid,
            'amount_due'       => $this->amount_due,
            'notes'            => $this->notes,
            'terms'            => $this->terms,
            'sent_at'          => $this->sent_at,
            'viewed_at'        => $this->viewed_at,
            'paid_at'          => $this->paid_at,
            'is_overdue'       => $this->isOverdue(),
            // Relations
            'client'           => new ClientResource($this->whenLoaded('client')),
            'currency'         => new CurrencyResource($this->whenLoaded('currency')),
            'items'            => InvoiceItemResource::collection($this->whenLoaded('items')),
            'payments'         => PaymentResource::collection($this->whenLoaded('payments')),
            'created_by'       => $this->whenLoaded('createdBy', fn() => [
                'id'   => $this->createdBy->id,
                'name' => $this->createdBy->name,
            ]),
            'created_at'       => $this->created_at,
            'updated_at'       => $this->updated_at,
        ];
    }

    private function getStatusLabel(): string
    {
        return match($this->status) {
            'draft'     => 'Brouillon',
            'sent'      => 'Envoyée',
            'viewed'    => 'Vue',
            'partial'   => 'Paiement partiel',
            'paid'      => 'Payée',
            'overdue'   => 'En retard',
            'cancelled' => 'Annulée',
            default     => ucfirst($this->status),
        };
    }
}

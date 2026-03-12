<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClientResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                  => $this->id,
            'type'                => $this->type,
            'name'                => $this->name,
            'email'               => $this->email,
            'phone'               => $this->phone,
            'mobile'              => $this->mobile,
            'website'             => $this->website,
            'tax_number'          => $this->tax_number,
            'registration_number' => $this->registration_number,
            'address'             => $this->address,
            'city'                => $this->city,
            'state'               => $this->state,
            'postal_code'         => $this->postal_code,
            'country'             => $this->country,
            'currency_code'       => $this->currency_code,
            'payment_terms'       => $this->payment_terms,
            'notes'               => $this->notes,
            'is_active'           => $this->is_active,
            'outstanding_balance' => $this->whenLoaded('invoices', fn() => $this->getOutstandingBalance()),
            'invoices_count'      => $this->whenCounted('invoices'),
            'quotes_count'        => $this->whenCounted('quotes'),
            'created_at'          => $this->created_at,
            'updated_at'          => $this->updated_at,
        ];
    }
}

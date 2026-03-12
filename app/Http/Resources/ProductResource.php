<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'reference'   => $this->reference,
            'name'        => $this->name,
            'description' => $this->description,
            'type'        => $this->type,
            'price'       => $this->price,
            'is_active'   => $this->is_active,
            'unit'        => $this->whenLoaded('unit', fn() => [
                'id'           => $this->unit->id,
                'name'         => $this->unit->name,
                'abbreviation' => $this->unit->abbreviation,
            ]),
            'tax'         => $this->whenLoaded('tax', fn() => [
                'id'   => $this->tax->id,
                'name' => $this->tax->name,
                'rate' => $this->tax->rate,
            ]),
            'created_at'  => $this->created_at,
        ];
    }
}

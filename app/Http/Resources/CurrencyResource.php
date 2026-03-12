<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CurrencyResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                 => $this->id,
            'name'               => $this->name,
            'code'               => $this->code,
            'symbol'             => $this->symbol,
            'symbol_position'    => $this->symbol_position,
            'decimal_places'     => $this->decimal_places,
            'decimal_separator'  => $this->decimal_separator,
            'thousands_separator'=> $this->thousands_separator,
            'exchange_rate'      => $this->exchange_rate,
            'is_default'         => $this->is_default,
        ];
    }
}

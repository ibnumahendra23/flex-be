<?php

namespace App\Http\Resources\Dashboard;

use App\Enums\InvoiceStatusEnum;
use App\Http\Resources\BaseResource;
use Illuminate\Http\Request;

class InvoiceResource extends BaseResource
{
    public function toArray(Request $request): array
    {

        return [
            'id' => $this->id,
            'invoice_number' => $this->invoice_number,
            'payment_date' => $this->payment_date?->format('Y-m-d'),
            'expiration_date' => $this->payment_date?->format('Y-m-d'),
            'total_inc_vat' => $this->total_inc_vat,
            'status' => $this->status,
            'leads' => $this->leads,
            'items' => $this->items,
            'address' => $this->address,
        ];
    }
}

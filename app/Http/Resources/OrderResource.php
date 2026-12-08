<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'number' => $this->number,
            'status' => $this->status,

            'payment' => [
                'method' => $this->payment_method,
                'status' => $this->payment_status,
            ],

            'amounts' => [
                'total' => $this->total,
                'shipping' => $this->shipping,
                'tax' => $this->tax,
                'discount' => $this->discount,
            ],

            'customer' => [
                'id' => $this->user?->id,
                'name' => $this->user?->name,
            ],

            'items' => $this->items->map(function ($item) {
                return [
                    'product_id' => $item->product_id,
                    'name' => $item->product_name,
                    'price' => $item->price,
                    'quantity' => $item->quantity,
                    'options' => $item->options,
                ];
            }),

            'billing_address' => $this->billingAddress,
            'shipping_address' => $this->shippingAddress,

            'created_at' => $this->created_at,
        ];
    }
}

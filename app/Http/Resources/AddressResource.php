<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AddressResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {

        return [
            'id' => $this->id,
            'order_id' => $this->order_id,
            'type' => $this->type,

            'name' => $this->name,
            'email' => $this->email,
            'phone_number' => $this->phone_number,

            'street_address' => $this->street_address,
            'city' => $this->city,
            'postal_code' => $this->postal_code,
            'state' => $this->state,

            'country' => [
                'code' => $this->country,
                'name' => $this->country_name,
            ],
        ];
    }
}

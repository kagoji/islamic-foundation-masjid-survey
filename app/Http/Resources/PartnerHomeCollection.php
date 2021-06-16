<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PartnerHomeCollection extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            "id"=> strval($this->id),
            "type" => 'upcoming tasks',
            "attributes" => [
                "order_details" => $this->orders_category_partner_id ? ($this->category_name) : $this->service_pricing_title,
                "service_location" => $this->order_address,
                "service_date" => $this->order_date,
                "service_time" => $this->order_time,
                "created_at" =>$this->created_at
            ],
//            "relationships" => []
        ];

    }
}

<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PromotionCollection extends JsonResource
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
            "id"=> strval($this->service_pricing_item_id),
            "type" => 'special task promotions',
            "attributes" => [
                "name" => $this->service_pricing_title,
                "description" => $this->service_pricing_description,
                'unit'=> $this->service_pricing_currency_unit == 'euro' ? 'EUR' : 'USD',
                "price" => number_format((float)$this->service_pricing_unit_cost_amount, 2,'.', ''),
                "created_at" =>$this->created_at
            ],
            "relationships" =>  [
                'id' => strval($this->service_pricing_partner_id),
                'type'=>'partner',
                'attributes'=>
                    [
                        "name" =>$this->partner_name,
                        "address" => $this->address,
                        "duration" => $this->duration,
                        ]
            ],
        ];

    }
}

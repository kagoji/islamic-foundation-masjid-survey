<?php

namespace App\Http\Resources;

use App\ServicePartnerMeta;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderOfferDetailsCollection extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {

        $arrayData= [
            "id"=> strval($this->id),
            "type" => "offer",
            "attributes" => [
                "currency" => 'EUR',
                "price" => number_format((float)$this->orders_items_cost, 2, '.', ''),
                "hour" => $this->orders_items_hour,
                "status" => $this->offer_status,
            ]
        ];


        return $arrayData;
    }
}

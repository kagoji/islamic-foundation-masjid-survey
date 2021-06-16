<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class NegotiationListCollection extends JsonResource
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
            "type" => 'negotiations',
            "attributes" => [
                "order_id" => $this->service_order_id,
                "order_detail_request_id" => $this->service_order_request_item_id,
                "orders_items_hour" => $this->orders_items_hour,
                "orders_items_cost" => $this->orders_items_cost,
                "remarks" => $this->remarks,
                "offer_status" => $this->offer_status,
                "created_at" =>$this->created_at
            ],
            "relationships" => [
                "partner" => [
                    "id"=> strval($this->partner_id),
                    "type" => "partner",
                    "attributes" => [
                        "name" => $this->partner_name,
                        "image" => isset($this->partner_image) ? \App\Image::imageObjArr($this->partner_image) : [],
                    ],
                ],
                "customer" => [
                    "id"=> strval($this->customer_id),
                    "type" => "customer",
                    "attributes" => [
                        "name" => $this->customer_name,
                        "image" => isset($this->customer_image) ? \App\Image::imageObjArr($this->customer_image) : '',
                    ],
                ]
            ]
        ];

    }
}

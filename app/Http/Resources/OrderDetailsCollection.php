<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderDetailsCollection extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
//        print_r($this); die();
        $arrayData = [
            "id"=> strval($this->service_orders_id),
            "type" => "order",
            "attributes" => [
                "order_details_id" => strval($this->id),
                "order_details" => ($this->message),
                "additional_comment" => isset($this->additional_comment) ? $this->additional_comment : '',
                "service_location" => $this->order_delivered_location,
                "service_date" => $this->service_date,
                "service_time" => $this->service_time,
                "service_duration" => $this->service_order_working_hour,
                "is_urgent" => $this->urgent,
                "price" => $this->service_order_grand_total,
                "currency" => $this->service_pricing_currency_unit == 'euro' ? 'EUR' : 'USD',
                "order_status" => \App\ServiceOrder::orderStatusSet($this),
                "payment_status" => $this->service_order_payment_status,
                "payment_method" => $this->service_order_payment_method,
                "image" => ImageCollection::collection(\App\Image::where('imageable_id', $this->service_orders_id)
                    ->where('imageable_type', 'App\ServiceOrder')
                    ->get()),
                "created_at" =>$this->created_at
            ]];

        if($this->service_items_id){
            $arrayData['relationships'] = [
                "special_task" => [
                    "id"=> strval($this->service_items_id),
                    "type" => "special_task",
                    "attributes" => [
                        "name" => $this->service_pricing_title,
                        "image" => isset($this->service_image) ? \App\Image::imageObjArr($this->service_image) : [],
                    ],
                ]
            ];
        } else {
            $arrayData['relationships'] = [
                "task" => [
                    "id"=> strval($this->orders_items_category_id),
                    "type" => "task",
                    "attributes" => [
                        "name" => $this->category_name,
                        "image" => isset($this->category_image) ? \App\Image::imageObjArr($this->category_image) : [],
                    ],
                ]
            ];
        }
        $arrayData['relationships'][ "partner"] = [
            "id"=> strval($this->service_order_partner_id),
            "type" => "partner",
            "attributes" => [
                "name" => $this->partner_name,
                "image" => isset($this->category_image) ? \App\Image::imageObjArr($this->partner_image) : [],
            ]
        ];
        $arrayData['relationships'][ "customer"] = [
            "id"=> strval($this->service_order_customer_id),
            "type" => "customer",
            "attributes" => [
                "name" => $this->customer_name,
                "image" => isset($this->customer_image) ? \App\Image::imageObjArr($this->customer_image) : [],
            ],
        ];

        return $arrayData;
    }
}

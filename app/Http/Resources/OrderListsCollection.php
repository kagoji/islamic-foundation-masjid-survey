<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderListsCollection extends JsonResource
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
        if($this->order_request_id){
            $arrayData = [
                "id"=> strval($this->order_request_service_orders_id),
                "type" => "Requested Order",
                "attributes" => [
                    "requested_order_details_id" => strval($this->order_request_id),
                    "order_details" => ($this->message),
                    "additional_comment" => isset($this->additional_comment) ? $this->additional_comment : '',
                    "service_location" => $this->order_request_delivered_location,
                    "service_date" => $this->order_request_service_date,
                    "service_time" => $this->order_request_service_time,
                    "service_duration" => $this->order_request_working_hour,
                    "is_urgent" => $this->order_request_is_urgent,
                    "price" => $this->service_order_grand_total,
                    "currency" => $this->service_pricing_currency_unit == 'euro' ? 'EUR' : 'USD',
                    "order_status" => $this->service_order_status,
                    "order_deliver_status" => $this->service_order_deliver_status,
                    "payment_status" => $this->service_order_payment_status,
                    "payment_method" => $this->service_order_payment_method,
                    "created_at" =>$this->created_at
                ]];
        } else if($this->id) {
            $arrayData = [
                "id"=> strval($this->service_orders_id),
                "type" => ($this->service_order_status =='accepted' && $this->service_order_deliver_status == "completed" ? "Completed Order" : "Active Order"),
                "attributes" => [
                    "order_details_id" => strval($this->id),
                    "order_details" => ($this->message),
                    "service_location" => $this->order_delivered_location,
                    "service_date" => $this->service_date,
                    "service_time" => $this->service_time,
                    "service_duration" => $this->service_order_working_hour,
                    "is_urgent" => $this->urgent,
                    "price" => $this->service_order_grand_total,
                    "currency" => $this->service_pricing_currency_unit == 'euro' ? 'EUR' : 'USD',
                    "order_status" => $this->service_order_status,
                    "order_deliver_status" => $this->service_order_deliver_status,
                    "payment_status" => $this->service_order_payment_status,
                    "payment_method" => $this->service_order_payment_method,
                    "created_at" =>$this->created_at
                ]];
        }


        if($this->service_items_id){
            $arrayData['relationships'] = [
                "special_task" => [
                    "id"=> strval($this->service_items_id),
                    "type" => "special_task",
                    "attributes" => [
                        "name" => $this->service_pricing_title,
//                        "image" => isset($this->service_image) ? url('/service_images/service_item_images').'/' . $this->service_image : '',
                    ],
                ]
            ];
        } else {
            $arrayData['relationships'] = [
                "task" => [
                    "id"=> $this->orders_items_category_id ? strval($this->orders_items_category_id) : strval($this->order_request_category_id),
                    "type" => "task",
                    "attributes" => [
                        "name" => $this->category_name ? $this->category_name : $this->order_request_category_name,
//                        "image" => isset($this->category_image) ? url('/service_images/category_images').'/' . $this->category_image : '',
                    ],
                ]
            ];
        }
//        $arrayData['relationships'][ "partner"] = [
//            "id"=> strval($this->service_order_partner_id),
//            "type" => "partner",
//            "attributes" => [
//                "name" => $this->partner_name,
//            ]
//        ];
//        $arrayData['relationships'][ "customer"] = [
//            "id"=> strval($this->service_order_customer_id),
//            "type" => "customer",
//            "attributes" => [
//                "name" => $this->customer_name,
//            ],
//        ];

        return $arrayData;
    }
}

<?php

namespace App\Http\Resources;

use App\ServiceCustomerMeta;
use App\ServicePartnerMeta;
use Illuminate\Http\Resources\Json\JsonResource;

class PartnerCurrentOrderDetailsCollection extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $arrayData = [
            "id"=> strval($this->id),
            "type" => "Order Details",
            "attributes" => [
                "order_details_id" => strval($this->order_details_id),
//                "task_id" => $this->orders_items_category_id,
                "order_details" => $this->orders_category_partner_id ? ($this->category_name) : $this->service_pricing_title,
                "task_details" => $this->message,
                "comment" => $this->additional_comment,
                "service_location" => $this->order_address,
                "service_delivery_location" => $this->service_order_customer_delivery_address,
                "service_date" => $this->order_date,
                "service_time" => $this->order_time,
                "price" => number_format((float)$this->service_order_grand_total, 2, '.', ''),
                "currency" => 'EUR',
                "duration" => isset($this->service_order_working_hour) ? $this->service_order_working_hour : '0',
                "order_status" => \App\ServiceOrder::orderStatusSet($this),
                "order_deliver_status" => $this->service_order_deliver_status,
                "payment_status" => $this->service_order_payment_status,
                "payment_method" => $this->service_order_payment_method,
                'order_items_status' => $this->order_items_status,
                "images" => ImageCollection::collection(\App\Image::where('imageable_type', 'App\ServiceOrder')
                    ->where('imageable_id', $this->id)->get()
                ),
                "created_at" =>$this->created_at,
            ],
            "relationships" => [
                [
                    "id"=> strval($this->orders_items_category_id),
                    "type" => "task",
                    "attributes" => [
                        'name' => ($this->category_name),
                        'image' => $this->category_image ? \App\Image::imageObjArr($this->category_image) : [],
                        "enable_end_location" => isset($this->enable_end_location) ? $this->enable_end_location : 0,
                    ]
                ],
                [
                    "id"=> strval($this->customer_id),
                    "type" => "customer",
                    "attributes" => [
                        'name' => ($this->customer_first_name),
                        'image' => $this->customer_profile_image ? \App\Image::imageObjArr($this->customer_profile_image) : [],
                        "included" =>  PartnerMetaCollection::collection(ServiceCustomerMeta::where('customer_id',$this->customer_id)
                            ->whereNotIn('meta_key',['gallery', 'review_rating'])
                            ->get())
                    ]
                ]
            ]
        ];
//
        if($this->service_items_id){
            $arrayData['attributes']['deal_id'] = $this->service_items_id;
        } else {
            $arrayData['attributes']['task_id'] = $this->orders_items_category_id;
        }

        if($this->offer_id){
            $arrayData['relationships'][2] = [
                "id"=> strval($this->offer_id),
                "type" => "offer",
                "attributes" => [
                    "currency" => 'EUR',
                     'price' => number_format((float)$this->offer_price, 2, '.', ''),
                ]
            ];
        }


        return $arrayData;
    }
}

<?php

namespace App\Http\Resources;

use App\ServicePartnerMeta;
use Illuminate\Http\Resources\Json\JsonResource;

class CurrentOrderDetailsCollection extends JsonResource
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
                "duration" => $this->service_order_working_hour,
                "currency" => 'EUR',
                "order_status" => \App\ServiceOrder::orderStatusSet($this),
                "order_deliver_status" => $this->service_order_deliver_status,
                "payment_status" => $this->service_order_payment_status,
                "payment_method" => $this->service_order_payment_method,
                'order_items_status' => $this->order_items_status,
                "images" => ImageCollection::collection(\App\Image::where('imageable_type', 'App\ServiceOrder')
                    ->where('imageable_id', $this->id)->get()
                ),
                "is_deal" => $this->service_items_id ? 1 : 0,
                "created_at" =>$this->created_at,
            ],
            "relationships" => [
                [
                    "id"=> strval($this->orders_items_category_id),
                    "type" => "task",
                    "attributes" => [
                        'name' => ($this->category_name),
//                        'image' => $this->category_image
                        "image" => isset($this->category_image) ? \App\Image::imageObjArr($this->category_image)  : [],
                        "enable_end_location" => isset($this->enable_end_location) ? $this->enable_end_location : 0,
                    ]
                ],
                [
                    "id"=> strval($this->partner_user_id),
                    "type" => "partner",
                    "attributes" => [
                        'name' => ($this->partner_name),
//                        "partner_id"=> strval($this->partner_id),
//                        'image' => $this->partner_image,
                        'image' => isset($this->partner_image) ? \App\Image::imageObjArr($this->partner_image)  : [],
                        "included" =>  PartnerMetaCollection::collection(ServicePartnerMeta::where('partner_id',$this->partner_id)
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
        } else {
            $arrayData['relationships'][2] = [
                "id"=> strval($this->offer_id),
                "type" => "offer",
                "attributes" => [
                    "currency" => 'EUR',
                    'price' => number_format((float)$this->service_order_grand_total, 2, '.', ''),
                ]
            ];
        }


        return $arrayData;
    }
}

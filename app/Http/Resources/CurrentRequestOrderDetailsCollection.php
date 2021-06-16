<?php

namespace App\Http\Resources;

use App\ServicePartnerMeta;
use Illuminate\Http\Resources\Json\JsonResource;

class CurrentRequestOrderDetailsCollection extends JsonResource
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
                "requested_order_details_id" => strval($this->request_order_details_id),
                "task_id" => $this->orders_items_category_id,
                "order_details" => ($this->category_name),
                "task_details" => $this->message,
                "comment" => $this->additional_comment,
                "service_location" => $this->request_order_address,
                "service_delivery_location" => $this->service_order_customer_delivery_address,
                "service_date" => $this->request_order_date,
                "service_time" => $this->request_order_time,
                "order_status" => \App\ServiceOrder::orderStatusSet($this),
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
//                        "image" => $this->category_image,
                        "image" => isset($this->category_image) ? \App\Image::imageObjArr($this->category_image)  : '',
                        "enable_end_location" => isset($this->enable_end_location) ? $this->enable_end_location : 0,
                    ]
                ]
            ]
        ];


        $arrayData["partners"] = CurrentRequestOrderPartnerDetailsCollection::collection(
            \App\ServiceOrderRequestItem::leftJoin('service_partner_info', 'service_partner_info.id', '=', 'service_order_request_items.service_order_partner_id')
                ->leftJoin('images as partner_images', function($join)
                {
                    $join->on('service_partner_info.id', '=', 'partner_images.imageable_id');
                    $join->where('partner_images.imageable_type', '=', 'App\ServicePartner');
                })
                ->where('service_order_request_items.service_orders_id', $this->id)
                ->select('service_order_request_items.*',
                    'partner_images.image_name as partner_image',
                    'service_partner_info.partner_name', 'service_partner_info.partner_user_id'
                )
                ->get()
        )
        ;

        return $arrayData;
    }
}

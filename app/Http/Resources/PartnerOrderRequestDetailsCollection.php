<?php

namespace App\Http\Resources;

use App\ServiceCustomerMeta;
use Illuminate\Http\Resources\Json\JsonResource;

class PartnerOrderRequestDetailsCollection extends JsonResource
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
            "id"=> $this->service_items_id ? strval($this->id) : strval($this->service_orders_id),
            "type" => "order",
            "attributes" => [
                "order_details_id" => $this->service_items_id ? strval($this->order_details_id) : strval($this->id),
                "order_details" => $this->service_items_id ? $this->service_pricing_title : ($this->category_name),
                "task_details" => $this->message,
                "comment" => $this->additional_comment,
                "service_location" => $this->order_delivered_location,
                "service_delivery_location" => $this->service_order_customer_delivery_address,
                "service_date" => $this->service_date,
                "service_time" => $this->service_time,
                "price" => isset($this->orders_items_cost) && $this->orders_items_cost ? number_format((float)$this->orders_items_cost, 2, '.', '') : number_format((float)$this->service_order_grand_total, 2, '.', ''),
                "currency" => 'EUR',
                "duration" => $this->orders_items_hour,
                "is_urgent" => $this->urgent,
                "status" => $this->order_request_status == 'rejected' ? 'rejected' : ($this->negotiation_id ? 'offer_made' : ($this->service_items_id ? 'offer_made' : 'awaiting_response')),
                "images" => ImageCollection::collection(\App\Image::where('imageable_type', 'App\ServiceOrder')
                    ->where('imageable_id', $this->service_orders_id)->get()
                ),
                "is_invalid" => isset($this->is_invalid) && $this->is_invalid ? $this->is_invalid : 0,
                "created_at" =>$this->created_at,
            ]];

        if($this->service_items_id){
            $dela_images = \App\Image::where('imageable_type', 'App\ServiceItem')
                ->where('imageable_id', $this->service_items_id)->first();
            $arrayData['relationships']["tasks"] = [
                "id"=> strval($this->service_items_id),
                "type" => "deal",
                "attributes" => [
                    "name" => $this->service_pricing_title,
//                    "image" => isset($dela_images->id) ? $dela_images->image_name : '',
                    "image" => isset($dela_images->id) ? \App\Image::imageObjArr($dela_images->image_name)  : '',
                ],

            ];
        } else {
            $arrayData['relationships']["tasks"] = [
                "id"=> strval($this->orders_items_category_id),
                "type" => "task",
                "attributes" => [
                    "name" => $this->category_name,
//                    "image" => isset($this->category_image) ? $this->category_image : '',
                    "image" => isset($this->category_image) ? \App\Image::imageObjArr($this->category_image)  : '',
                    "enable_end_location" => isset($this->enable_end_location) ? $this->enable_end_location : 0,

                ],

            ];
        }
        $metaData = ServiceCustomerMeta::where('customer_id', $this->service_order_customer_id)
            ->whereNotIn('meta_key', ['review_rating', 'gallery'])
            ->get()->toArray();
        $arrMeta = [];
        if (!empty($metaData)) {
            foreach ($metaData as $data) {
                $arrMeta[$data['meta_key']] = $data['meta_value'];
            }
        }
        $arrayData['relationships']['customer'] = [
            "id"=> strval($this->service_order_customer_id),
            "type" => "customer",
            "attributes" => [
                "name" => $this->customer_name,
                "image" => isset($this->customer_image) ? \App\Image::imageObjArr($this->customer_image) : [],
                "included" =>  $arrMeta,
            ],
        ];



        return $arrayData;
    }
}

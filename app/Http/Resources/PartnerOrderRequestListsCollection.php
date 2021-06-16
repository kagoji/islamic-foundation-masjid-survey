<?php

namespace App\Http\Resources;

use App\ServiceCustomerMeta;
use Illuminate\Http\Resources\Json\JsonResource;

class PartnerOrderRequestListsCollection extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
//        $metaData = PartnerMetaCollection::collection(ServiceCustomerMeta::where('customer_id',$this->service_order_customer_id)
//            ->whereNotIn('meta_key',['review_rating', 'gallery'])
//            ->get());
        $metaData = ServiceCustomerMeta::where('customer_id', $this->service_order_customer_id)
            ->whereNotIn('meta_key', ['review_rating', 'gallery'])
            ->get()->toArray();
        $arrMeta = [];
        if (!empty($metaData)) {
            foreach ($metaData as $data) {
                $arrMeta[$data['meta_key']] = $data['meta_value'];
            }
        }
        if($this->orders_category_partner_id){
            $arrayData = [
                "id" => strval($this->service_orders_id),
                "type" => "invited orders",
                "attributes" => [
                    "order_request_details_id" => strval($this->id),
                    "service_location" => $this->order_delivered_location,
                    "service_delivery_location" => $this->service_order_customer_delivery_address,
                    "service_date" => $this->service_date,
                    "service_time" => $this->service_time,
                    "service_duration" => $this->service_order_working_hour,
                    "service_price" => number_format((float)$this->service_order_grand_total, 2, '.', ''),
                    "currency" => 'EUR',
                    "order_status" => $this->order_request_status == 'rejected' ? 'rejected' : ($this->negotiation_id ? 'offer_made' : 'awaiting_response'),
                    "images" => ImageCollection::collection(\App\Image::where('imageable_type', 'App\ServiceOrder')
                        ->where('imageable_id', $this->service_orders_id)->get()
                    ),
                    "is_invalid" => isset($this->is_invalid) && $this->is_invalid ? $this->is_invalid : 0,
                    "created_at" => $this->created_at
                ]];
            $arrayData['relationships'] = [
                [
                    "id" => strval($this->orders_items_category_id),
                    "type" => "task",
                    "attributes" => [
                        "name" => $this->category_name,
                        "image" => isset($this->category_image) ? \App\Image::imageObjArr($this->category_image) : [],
                        "enable_end_location" => isset($this->enable_end_location) ? $this->enable_end_location : 0,
                        "created_at" => $this->created_at
                    ],
                ],
                [
                    "id" => strval($this->service_order_customer_id),
                    "type" => "customer",
                    "attributes" => [
                        "name" => $this->customer_name,
                        "image" => isset($this->customer_image) ? \App\Image::imageObjArr($this->customer_image) : [],
                        "created_at" => $this->created_at
                    ],
                    "included" => $arrMeta
                ]
            ];
        } else {
            $dela_images = \App\Image::where('imageable_type', 'App\ServiceItem')
                            ->where('imageable_id', $this->service_items_id)->first();
            $arrayData = [
                "id" => strval($this->order_id),
                "type" => "invited orders",
                "attributes" => [
                    "order_request_details_id" => strval($this->order_details_id),
                    "service_location" => $this->order_address,
                    "service_delivery_location" => $this->service_order_customer_delivery_address,
                    "service_date" => $this->order_date,
                    "service_time" => $this->order_time,
                    "service_duration" => $this->order_duration,
                    "service_price" => number_format((float)$this->service_order_grand_total, 2, '.', ''),
                    "currency" => 'EUR',
                    "order_status" => 'offer_made',
                    "images" => ImageCollection::collection(\App\Image::where('imageable_type', 'App\ServiceOrder')
                        ->where('imageable_id', $this->service_orders_id)->get()
                    ),
                    "is_invalid" => isset($this->is_invalid) && $this->is_invalid ? $this->is_invalid : 0,
                    "created_at" => $this->created_at
                ]];
            $arrayData['relationships'] = [
                [
                    "id" => strval($this->service_items_id),
                    "type" => "deals",
                    "attributes" => [
                        "name" => $this->service_pricing_title,
                        "image" => isset($dela_images->id) ? \App\Image::imageObjArr($dela_images->image_name) : [],
//                            ImageCollection::collection(\App\Image::where('imageable_type', 'App\ServiceItem')
//                            ->where('imageable_id', $this->service_items_id)->get()
//                        ),
                        "created_at" => $this->created_at
                    ],
                ],
                [
                    "id" => strval($this->service_order_customer_id),
                    "type" => "customer",
                    "attributes" => [
                        "name" => $this->customer_name,
                        "image" => isset($this->customer_image) ? \App\Image::imageObjArr($this->customer_image) : '',
                        "created_at" => $this->created_at
                    ],
                    "included" => $arrMeta
                ]
            ];
        }

        return $arrayData;
    }
}

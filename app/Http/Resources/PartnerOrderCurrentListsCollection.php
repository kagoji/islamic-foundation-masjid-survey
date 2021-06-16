<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PartnerOrderCurrentListsCollection extends JsonResource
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
            "type" => "Current Order",
            "attributes" => [
                "order_details_id" => strval($this->order_details_id),
                "order_details" => ($this->service_pricing_title) ? $this->service_pricing_title : $this->cat_category_name,
                "provider_name" => $this->partner_name,
                "service_location" => $this->order_address,
                "service_delivery_location" => $this->service_order_customer_delivery_address,
                "service_date" => $this->order_date,
                "service_time" => $this->order_time,
                "currency" => 'EUR',
                "price" => number_format((float)$this->service_order_grand_total, 2,'.', ''),
                "work_hour" => $this->service_order_working_hour,
                "order_status" => \App\ServiceOrder::orderStatusSet($this),
                "order_deliver_status" => $this->service_order_deliver_status,
                "payment_status" => $this->service_order_payment_status,
                "payment_method" => $this->service_order_payment_method,
                'order_items_status' => $this->order_items_status,
                "created_at" =>$this->created_at
            ]];
        $customer_name = $this->customer_name ? explode(' ', $this->customer_name) : '';
        $arrayData['relationships'] = [
            "customer" => [
                "id"=> strval($this->service_order_customer_id),
                "type" => "customer",
                "attributes" => [
                    "name" => isset($customer_name[0]) ? $customer_name[0] : '',
                    "image" => isset($this->customer_profile_image) ? \App\Image::imageObjArr($this->customer_profile_image) : [],
                ],
            ]
        ];

        return $arrayData;
    }
}

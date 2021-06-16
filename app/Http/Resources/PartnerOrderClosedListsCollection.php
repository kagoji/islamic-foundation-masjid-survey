<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PartnerOrderClosedListsCollection extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        if($this->orders_category_partner_id){
            $arrayData = [
                "id"=> strval($this->id),
                "type" => "Finished Order",
                "attributes" => [
                    "order_details_id" => strval($this->order_details_id),
                    "order_details" => ($this->category_name),
                    "provider_name" => $this->partner_name,
                    "service_location" => $this->order_address,
                    "service_date" => $this->order_date,
                    "service_time" => $this->order_time,
                    "order_status" => $this->service_order_deliver_status == 'completed' ? 'completed' : ($this->service_order_status ? $this->service_order_status : ''),
                    "payment_status" => $this->service_order_payment_status,
                    "created_at" =>$this->created_at
                ]];
        } else {
            $arrayData = [
                "id"=> strval($this->id),
                "type" => "Finished Order",
                "attributes" => [
                    "order_details_id" => strval($this->order_details_id),
                    "order_details" => ($this->service_pricing_title),
                    "service_location" => $this->order_address,
                    "service_date" => $this->order_date,
                    "service_time" => $this->order_time,
                    "price" => number_format((float)$this->service_order_grand_total, 2,'.',''),
                    "currency" => $this->service_pricing_currency_unit == 'euro' ? 'EUR' : 'USD',
                    "order_status" => $this->service_order_deliver_status == 'completed' ? 'completed' : ($this->service_order_status ? $this->service_order_status : ''),
                    "payment_status" => $this->service_order_payment_status,
                    "created_at" =>$this->created_at
                ]];
        }

        $customer_name = $this->customer_name ? explode(' ', $this->customer_name) : '';
        $arrayData['relationships'] = [
            "customer" => [
                "id"=> strval($this->service_order_customer_id),
                "type" => "customer",
                "attributes" => [
                    "name" => isset($customer_name[0]) ? $customer_name[0] : '',
                    "image" => isset($this->customer_profile_image) ? \App\Image::imageObjArr($this->customer_profile_image) : '',
                ],
            ]
        ];

        return $arrayData;
    }
}

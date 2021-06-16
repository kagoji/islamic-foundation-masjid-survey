<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderCurrentListsCollection extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        if($this->request_order_details_id){
            $arrayData = [
                "id"=> strval($this->id),
                "type" => "Current Order",
                "attributes" => [
//                    "requested_order_details_id" => strval($this->request_order_details_id),
                    "order_details" => ($this->category_name),
                    "service_location" => $this->request_order_address,
                    "service_delivery_location" => $this->service_order_customer_delivery_address,
                    "service_date" => $this->request_order_date,
                    "service_time" => $this->request_order_time,
//                    "price" => $this->service_order_grand_total,
                    "order_status" => $this->negotiation_id ? 'awaiting_offers' : $this->service_order_status,
                    "order_deliver_status" => $this->service_order_deliver_status,
                    "payment_status" => $this->service_order_payment_status,
                    "order_request_status" => $this->order_request_status,
                    "total_invited_partner" => $this->order_request_count,
                    "created_at" =>$this->created_at
                ]];
        } else {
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
                    "price" => number_format((float)$this->service_order_grand_total, 2,'.', ''),
                    "currency" => 'EUR',
                    "work_hour" => $this->service_order_working_hour,
//                    "currency" => $this->service_pricing_currency_unit == 'euro' ? 'EUR' : 'USD',
                    "order_status" => \App\ServiceOrder::orderStatusSet($this),
                    "order_deliver_status" => $this->service_order_deliver_status,
                    "payment_status" => $this->service_order_payment_status,
                    "payment_method" => $this->service_order_payment_method,
                    'order_items_status' => $this->order_items_status,
                    "created_at" =>$this->created_at
                ]];
        }

        return $arrayData;
    }
}

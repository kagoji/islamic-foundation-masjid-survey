<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderClosedListsCollection extends JsonResource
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
                    "service_delivery_location" => $this->service_order_customer_delivery_address,
                    "service_date" => $this->order_date,
                    "service_time" => $this->order_time,
                    "order_status" => $this->service_order_deliver_status == 'completed' ? 'completed' : ($this->service_order_status ? $this->service_order_status : ''),
                    "payment_status" => $this->service_order_payment_status,
                    "created_at" =>$this->created_at
                ]];
        } else if($this->request_order_details_id){
            $arrayData = [
                "id"=> strval($this->id),
                "type" => "Finished Order",
                "attributes" => [
                    "order_details" => ($this->request_category_name),
                    "service_location" => $this->request_order_address,
                    "service_delivery_location" => $this->service_order_customer_delivery_address,
                    "service_date" => $this->request_order_date,
                    "service_time" => $this->request_order_time,
                    "price" => number_format((float) $this->service_order_grand_total, 2,'.',  ''),
                    "currency" => $this->service_pricing_currency_unit == 'euro' ? 'EUR' : 'USD',
                    "order_status" => $this->service_order_deliver_status == 'completed' ? 'completed' : ($this->service_order_status ? $this->service_order_status : ''),
                    "payment_status" => $this->service_order_payment_status,
                    "total_invited_partner" => $this->order_request_count,
                    "created_at" =>$this->created_at
                ]];
        } else {
            $arrayData = [
                "id"=> strval($this->id),
                "type" => "Finished Order",
                "attributes" => [
                    "order_details_id" => strval($this->order_details_id),
                    "order_details" => ($this->service_pricing_title),
                    "provider_name" => isset($this->partner_name) ? $this->partner_name : '',
                    "service_location" => $this->order_address,
                    "service_delivery_location" => $this->service_order_customer_delivery_address,
                    "service_date" => $this->order_date,
                    "service_time" => $this->order_time,
                    "price" => number_format((float)$this->service_order_grand_total, 2,'.',''),
                    "currency" => $this->service_pricing_currency_unit == 'euro' ? 'EUR' : 'USD',
                    "order_status" => $this->service_order_deliver_status == 'completed' ? 'completed' : ($this->service_order_status ? $this->service_order_status : ''),
                    "payment_status" => $this->service_order_payment_status,
                    "created_at" =>$this->created_at
                ]];
        }

        return $arrayData;
    }
}

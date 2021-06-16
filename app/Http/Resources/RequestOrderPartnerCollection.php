<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RequestOrderPartnerCollection extends JsonResource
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
            "type" => "Request Order Partner lists",
            "attributes" => [
                "requested_order_details_id" => strval($this->request_order_details_id),
                "order_details" => ($this->category_name),
                "provider_name" => ($this->partner_name),
                "service_location" => $this->request_order_address,
                "service_date" => $this->request_order_date,
                "service_time" => $this->request_order_time,
                "order_status" => $this->service_order_status,
                "order_deliver_status" => $this->service_order_deliver_status,
                "created_at" =>$this->created_at
            ]];


        return $arrayData;
    }
}

<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CouponCustomerListCollection extends JsonResource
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
            "id"=> strval($this->customer_id),
            "type" => "Coupon Customer",
            "attributes" => [
					'user_id'		=> $this->customer->customer_user_id,
					'name'			=> $this->customer->customer_name
			],
        ];
		return $arrayData;
    }
} 

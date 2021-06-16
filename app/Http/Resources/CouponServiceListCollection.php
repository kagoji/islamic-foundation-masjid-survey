<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CouponServiceListCollection extends JsonResource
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
            "id"=> strval($this->service_id),
            "type" => "Coupon Service",
            "attributes" => [
				'name' => $this->service->category_name
			],
        ];
		return $arrayData;
    }
} 

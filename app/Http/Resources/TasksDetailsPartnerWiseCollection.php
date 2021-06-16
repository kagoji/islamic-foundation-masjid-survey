<?php

namespace App\Http\Resources;

use App\ServicePartnerMeta;
use Illuminate\Http\Resources\Json\JsonResource;

class TasksDetailsPartnerWiseCollection extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            "id"=> strval($this->category_id),
            "type" => "task partner details",
            "attributes" => [
                "name" => $this->category_name,
                "hourly_price" => number_format((float)$this->partner_categories_fee, 2,'.', ''),
                "currency" => $this->partner_categories_currency == 'euro' ? 'EUR' : 'USD',
                "license" => $this->license,
                "license_images" => isset($this->license_image) && $this->license_image ? \App\Image::imageObjArr($this->license_image) : [],
                "created_at" =>$this->created_at
            ]
        ];

    }
}

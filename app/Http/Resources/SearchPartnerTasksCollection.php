<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SearchPartnerTasksCollection extends JsonResource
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
            "id"=> strval($this->id),
            "type" => 'tasks',
            "attributes" => [
                "name" => $this->category_name,
                "description" => $this->description,
                "image" => isset($this->image_name) ? \App\Image::imageObjArr($this->image_name) : [],
                "min_price" => number_format((float)$this->partner_categories_fee, 2, '.', ''),
                "currency" => $this->partner_categories_currency = 'euro' ? 'EUR' : 'USD',
                "license" => $this->license,
                "license_image" => isset($this->license_image) ? \App\Image::imageObjArr($this->license_image) : [],
                "enable_end_location" => isset($this->enable_end_location) ? $this->enable_end_location : 0,
                "created_at" =>$this->created_at
            ],
        ];

    }
}

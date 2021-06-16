<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CategoryCollection extends JsonResource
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
            "type" => $this->type,
            "attributes" => [
                "name" => $this->category_name,
                "description" => $this->description,
                "image" => isset($this->image_name) ? \App\Image::imageObjArr($this->image_name) : '',
                "tasker_count" => $this->partner_count,
                "min_price" => number_format((float)$this->partner_categories_fee, 2, '.', ''),
                "currency" => 'EUR',
                "license" => $this->license,
                "enable_end_location" => isset($this->enable_end_location) ? $this->enable_end_location : 0,
                "created_at" =>$this->created_at
            ],
//            "relationships" => []
        ];

    }
}

<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PartnerReviewCollection extends JsonResource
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
            "type" => 'Reviews',
            "attributes" => [
                "customer_name" => $this->customer_name,
                "review" => $this->review,
                "rating" => $this->meta_value,
                "image" => $this->image_name ? \App\Image::imageObjArr($this->image_name) : [],
                "created_at" =>$this->created_at
            ],
//            "relationships" => []
        ];

    }
}

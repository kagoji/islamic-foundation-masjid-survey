<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CustomerReviewCollection extends JsonResource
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
            "type" => 'Reviews',
            "attributes" => [
                "partner_name" => $this->partner_name,
                "review" => $this->review,
                "rating" => $this->meta_value,
                "image" => $this->image_name ? \App\Image::imageObjArr($this->image_name) : [],
                "created_at" =>$this->created_at
            ],
//            "relationships" => []
        ];

    }
}

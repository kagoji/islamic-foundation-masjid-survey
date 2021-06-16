<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PartnerGalleryCollection extends JsonResource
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
            "type" => 'Gallery',
            "attributes" => [
                "image" => \App\Image::imageObjArr($this->meta_value),
                "title" => $this->review,
                "created_at" =>$this->created_at
            ],
//            "relationships" => []
        ];

    }
}

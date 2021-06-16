<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PartnerSearchCollection extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $partner_images = \App\Image::where('imageable_id', $this->id)
            ->where('imageable_type', 'App\ServicePartner')->first();
        return [
            "id"=> strval($this->partner_user_id),
            "type" => 'partner',
            "attributes" => [
                "name" => $this->partner_name,
                "created_at" =>$this->created_at,
                "images" => isset($partner_images->id) ? \App\Image::imageObjArr($partner_images->image_name) : [],
            ],
            "links" => url('/api/v2/customer/partner-profile',$this->partner_user_id)
        ];

    }
}

<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

class CustomerUpdateProfileCollection extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $name = $this->customer_name ? explode(" ",$this->customer_name) : [];
        return [
            "id"=> strval($this->customer_user_id),
            "type" => 'customer',
            "attributes" => [
                "first_name" => isset($name[0]) ? $name[0] : "",
                "last_name" => isset($name[1]) ? $name[1] : "",
                "email" => $this->customer_email,
                "mobile" => $this->customer_mobile_number,
//                "bio" => $this->bio,
                "profile_image"=> $this->customer_profile_image ? \App\Image::imageObjArr($this->customer_profile_image) : [],
                "updated_at" =>$this->updated_at,
            ]
        ];
    }
}

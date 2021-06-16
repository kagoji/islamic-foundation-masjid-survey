<?php

namespace App\Http\Resources;

use App\ServicePartnerMeta;
use Illuminate\Http\Resources\Json\JsonResource;

class PartnerProfileCollection extends JsonResource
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
            "id"=> strval($this->id),
            "type" => "partner",
            "attributes" => [
                "user_id" => strval($this->partner_user_id),
                "name" => $this->partner_name,
                "email" => $this->partner_email,
                "address" => $this->partner_address,
                "type" => $this->partner_business_type,
                "status" => $this->partner_status,
                "subscription" => $this->partner_subscription_package,
                "partner_images" => isset($partner_images->id) ? \App\Image::imageObjArr($partner_images->image_name) : [],
                "created_at" =>$this->created_at
            ],
            "included" =>  PartnerMetaCollection::collection(ServicePartnerMeta::where('partner_id',$this->id)
                ->whereNotIn('meta_key',['gallery', 'review_rating'])
                ->get())
        ];
    }
}


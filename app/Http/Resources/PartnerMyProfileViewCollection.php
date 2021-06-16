<?php

namespace App\Http\Resources;

use App\ServicePartnerMeta;
use Illuminate\Http\Resources\Json\JsonResource;

class PartnerMyProfileViewCollection extends JsonResource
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
        if($this->partner_business_type=='personal'){
            return [
                "id"=> strval($this->id),
                "type" => "partner",
                "attributes" => [
                    "user_id" => strval($this->partner_user_id),
                    "type" => $this->partner_business_type,
                    "first_name" => $this->contact_first_name,
                    "last_name" => $this->contact_last_name,
                    "email" => $this->partner_email,
                    "address" => $this->partner_address,
                    "personal_code" => $this->partner_personal_code,
                    "mobile_number" => $this->partner_mobile_number,
                    "partner_images" => isset($partner_images->id) ? \App\Image::imageObjArr($partner_images->image_name) : [],
                    "status" => $this->partner_status,
                    "created_at" =>$this->created_at
                ],
                "included" =>  PartnerMetaCollection::collection(ServicePartnerMeta::where('partner_id',$this->id)
                    ->whereNotIn('meta_key',['gallery', 'review_rating'])
                    ->get())
            ];
        }else{
            return [
                "id"=> strval($this->id),
                "type" => "partner",
                "attributes" => [
                    "user_id" => strval($this->partner_user_id),
                    "type" => $this->partner_business_type,
                    "business_name" => $this->partner_business_name,
                    "registration_code" => $this->partner_license,
                    "vat_number" => $this->partner_txa_no,
                    "business_phone_number" => $this->partner_mobile_number,
                    "address" => $this->partner_address,
                    "contact_first_name" => $this->contact_first_name,
                    "contact_last_name" => $this->contact_last_name,
                    "basis_legal_representation" => $this->basis_legal_representation,
                    "partner_images" => isset($partner_images->id) ? \App\Image::imageObjArr($partner_images->image_name) : [],
                    "status" => $this->partner_status,
                    "created_at" =>$this->created_at
                ],
                "included" =>  PartnerMetaCollection::collection(ServicePartnerMeta::where('partner_id',$this->id)
                    ->whereNotIn('meta_key',['gallery', 'review_rating'])
                    ->get())
            ];
        }
    }
}


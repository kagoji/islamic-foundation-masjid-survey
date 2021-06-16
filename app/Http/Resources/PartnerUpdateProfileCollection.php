<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PartnerUpdateProfileCollection extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {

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
                    "status" => $this->partner_status,
                    "profile_update" => $this->partner_profile_update_status,
                    "created_at" =>$this->created_at
                ],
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
                    "status" => $this->partner_status,
                    "profile_update" => $this->partner_profile_update_status,
                    "created_at" =>$this->created_at
                ],
            ];
        }


    }
}

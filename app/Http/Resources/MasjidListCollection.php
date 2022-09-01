<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MasjidListCollection extends JsonResource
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
            "masjid_registration_no" => $this->masjid_registration_no, 
            "masjid_division_name" => $this->masjid_division_name, 
            "masjid_district_name" => $this->masjid_district_name, 
            "masjid_upazila_name" => $this->masjid_upazila_name, 
            "masjid_union_name" => $this->masjid_union_name, 
            "masjid_name" => isset($this->masjid_name_bn)?$this->masjid_name_bn:$this->masjid_name, 
            "masjid_lat" => $this->masjid_lat, 
            "masjid_lon" => $this->masjid_lon, 
            "masjid_image" => !empty($this->masjid_image)?asset($this->masjid_image):'',
            "is_survey_complete" => isset($this->is_survey_complete)?$this->is_survey_complete:0, 
        ];
    }
}

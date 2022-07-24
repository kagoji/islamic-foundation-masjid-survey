<?php

namespace App\Http\Resources;

use App\Model\Upazila;
use Illuminate\Http\Resources\Json\JsonResource;

class DistrictListListCollection extends JsonResource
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
            "district_name" => $this->district_name, 
            "district_bn_name" => $this->district_bn_name, 
            "district_code" => $this->district_code,
            //"upazilas" => UpazilaListCollection::collection(Upazila::where('district_id',$this->id)->orderBy('upazila_code','asc')->get()),
        ];
    }
}

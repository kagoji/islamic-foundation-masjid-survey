<?php

namespace App\Http\Resources;

use App\Model\District;
use Illuminate\Http\Resources\Json\JsonResource;

class LocationListCollection extends JsonResource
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
            "division_name" => $this->division_name, 
            "division_bn_name" => $this->division_bn_name, 
            "division_code" => $this->division_code,
            //"districts" => DistrictListListCollection::collection(District::where('division_id',$this->id)->orderBy('district_code','asc')->get()),
        ];
    }
}

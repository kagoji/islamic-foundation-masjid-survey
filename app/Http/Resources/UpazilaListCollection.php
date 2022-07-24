<?php

namespace App\Http\Resources;

use App\Model\Union;
use Illuminate\Http\Resources\Json\JsonResource;


class UpazilaListCollection extends JsonResource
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
            "upazila_name" => $this->upazila_name, 
            "upazila_bn_name" => $this->upazila_bn_name, 
            "upazila_code" => $this->upazila_code,
            //"unions" => UnionListCollection::collection(Union::where('upazilla_id',$this->id)->orderBy('unions_code','asc')->get()),
        ];
    }
}

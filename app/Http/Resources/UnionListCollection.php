<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UnionListCollection extends JsonResource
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
            "union_name" => $this->union_name, 
            "unions_bn_name" => $this->unions_bn_name, 
            "unions_code" => str_pad($this->unions_code, 3, '0', STR_PAD_LEFT),
        ];
    }
}

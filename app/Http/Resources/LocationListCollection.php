<?php

namespace App\Http\Resources;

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
            "type" => "Ad Location",
            "attributes" => [
				"name" 			=> $this->name,
                "details" 		=> $this->page_title,
                'maximum_ad_no' => $this->total_ad_number,
            ],
          // "Ads" => AdListCollection::collection(\App\Ad::with('plan','image','partner','createdBy','parentAd')->where('id',$this->id)->where('status','active')->orderBy('created_at','desc')->get())
        ];
    }
}

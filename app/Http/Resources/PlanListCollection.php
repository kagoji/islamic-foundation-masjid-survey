<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PlanListCollection extends JsonResource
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
            "type" => "Ad Plan",
            "attributes" => [
                "title" 			=> $this->title,
                "details" 			=> (is_null($this->details))?"":$this->details,
                "ad_showcase_type" 	=> $this->ad_showcase_type,
                "ad_location_id" 	=> (string)$this->page_to_show_id,
                "created_at" 		=> $this->created_at
            ],
			"relationships" => [
                [
                    "id"=> strval($this->page_to_show_id),
                    "type" => "Ad Plan Location",
                    "attributes" => [
                        'name' 			=> $this->ad_page->page_title,
						'maximum_ad_no' => $this->ad_page->total_ad_number,
                    ]
                ]
            ]
        ];				
    }
}

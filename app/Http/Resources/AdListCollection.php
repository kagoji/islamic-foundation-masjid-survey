<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AdListCollection extends JsonResource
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
            "type" => "Ad",
            "attributes" => [
                "title" 			=> (!is_null($this->parent_id))?"Extension of - ". $this->title:$this->title,
                "details" 			=> (is_null($this->details))?"":$this->details,
                "redirect_url" 		=> (isset($this->redirect_url))?$this->redirect_url:"",
				 "image" 			=> (isset($this->image->image_name))? \App\Image::imageObjArr($this->image->image_name) : [],
                //"display_from_date" => $this->display_from,
				//"display_till_date" => (is_null($this->display_till))?"":$this->display_till,
				//"price_plan_id" 	=> (string)$this->plan->page_to_show_id,
                //"images" 			=> ImageCollection::collection(\App\Image::where('imageable_type', 'App\Ad')->where('imageable_id', $this->id)->get()),
                //"created_at" 		=> $this->created_at,
            ],
           // "relationships" => PlanListCollection::collection(\App\AdPricePlan::with('ad_page')->where('status','active')->orderBy('created_at','desc')->get())
        ];

    }
}

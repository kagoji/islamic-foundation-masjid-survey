<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SubCategoryCollection extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $min_price_obj = \App\CategoryPartners::where('category_id', $this->id)->select('partner_categories_fee')->first();
        return [
            "id"=> strval($this->id),
            "type" => "tasks",
            "attributes" => [
                "name" => $this->category_name,
                "description" => $this->description,
                "image" => isset($this->image_name) ? \App\Image::imageObjArr($this->image_name) : [],
                "tasker_count" => \App\CategoryPartners::leftJoin('service_partner_info', 'categories_partners.partner_id', '=', 'service_partner_info.id')->where('categories_partners.category_id', $this->id)->where('service_partner_info.partner_status', 'active')->whereNull('service_partner_info.deleted_at')->count(),
                "min_price" => number_format((float) isset($min_price_obj->partner_categories_fee) ? $min_price_obj->partner_categories_fee : 0, 2, '.', ''),
                "currency" => "EUR",
                "enable_end_location" => isset($this->enable_end_location) ? $this->enable_end_location : 0,
                "license" => $this->license,
                "created_at" =>$this->created_at
            ],
//            "relationships" => []
        ];

    }
}

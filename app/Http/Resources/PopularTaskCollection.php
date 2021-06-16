<?php

namespace App\Http\Resources;

use App\ServicePartnerMeta;
use Illuminate\Http\Resources\Json\JsonResource;

class PopularTaskCollection extends JsonResource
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
            "type" => "tasks",
            "attributes" => [
                "name" => strval($this->category_name),
                "description" => $this->description,
//                "image" => isset($this->category_image) ? $this->category_image : '',
                "image" => isset($this->category_image) ? \App\Image::imageObjArr($this->category_image)  : [],
                "tasker_count"=> \App\CategoryPartners::leftJoin('service_partner_info', 'categories_partners.partner_id', '=', 'service_partner_info.id')->where('categories_partners.category_id', $this->id)->where('service_partner_info.partner_status', 'active')->whereNull('service_partner_info.deleted_at')->count(),
                "enable_end_location" => isset($this->enable_end_location) ? $this->enable_end_location : 0,
            ],
            "links" =>url('api/v2/tasks/cat-'.$this->id.'/partner-lists?page=1&limit=10')
        ];
    }
}

<?php

namespace App\Http\Resources;

use App\ServicePartnerMeta;
use Illuminate\Http\Resources\Json\JsonResource;

class TasksPartnerCollection extends JsonResource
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
            "id"=> strval($this->partner_id),
            "type" => "partner",
            "attributes" => [
                "name" => $this->partner_name,
                "short_note" => $this->short_note,
                "address" => $this->partner_address,
                "price" => number_format((float)$this->partner_categories_fee, 2,'.', ''),
                "currency" => $this->partner_categories_currency == 'euro' ? 'EUR' : 'USD',
                "image" => isset($this->partner_image) ? \App\Image::imageObjArr($this->partner_image) : [],
                "created_at" =>$this->created_at,
                "included" => collect(ServicePartnerMeta::where('partner_id',$this->partner_id)->get())->mapToGroups(function ($item, $key) {
                    return [$item['meta_key'] => $item['meta_value']];
                })
            ],
            "relationships" => [
                "tasks" => [
                    "id"=> strval($this->category_id),
                    "type" => "tasks",
                    "attributes" => [
                        "name" => $this->category_name,
                        "image" => isset($this->category_image) ? \App\Image::imageObjArr($this->category_image) : '',
                        "enable_end_location" => isset($this->enable_end_location) ? $this->enable_end_location : 0,
                        "created_at" =>$this->created_at
                    ],
                ]
            ]
        ];

    }
}

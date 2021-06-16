<?php

namespace App\Http\Resources;

use App\ServiceCustomerMeta;
use App\ServicePartnerMeta;
use Illuminate\Http\Resources\Json\JsonResource;

class TasksPartnerModifyCollection extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $metaData = ServicePartnerMeta::where('partner_id', $this->partner_id)
            ->whereNotIn('meta_key', ['review_rating', 'gallery'])
            ->get()->toArray();
        $arrMeta = [];
        if (!empty($metaData)) {
            foreach ($metaData as $data) {
                $arrMeta[$data['meta_key']] = $data['meta_value'];
            }
        }
        return [
            "id"=> strval($this->partner_user_id),
            "type" => "partner",
            "attributes" => [
                "name" => $this->partner_name,
                "short_note" => $this->short_note,
                "address" => $this->partner_address,
                "price" => number_format((float)$this->partner_categories_fee, 2,'.', ''),
                "currency" => $this->partner_categories_currency == 'euro' ? 'EUR' : 'USD',
                "image" => isset($this->partner_image) ? \App\Image::imageObjArr($this->partner_image) : [],
                "created_at" =>$this->created_at,
                "included" => $arrMeta,
            ],
            "relationships" => [
                "tasks" => [
                    "id"=> strval($this->category_id),
                    "type" => "tasks",
                    "attributes" => [
                        "name" => $this->category_name,
                        "enable_end_location" => isset($this->enable_end_location) ? $this->enable_end_location : 0,
                        "image" => isset($this->category_image) ? \App\Image::imageObjArr($this->category_image) : '',
                        "created_at" =>$this->created_at
                    ],
                ]
            ]
        ];

    }
}

<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PartnerTasksCollection extends JsonResource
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
            "id"=> strval($this->category_id),
            "type" => "tasks",
            "attributes" => [
                "partner_category_id" => strval($this->id),
                "price" => number_format((float)$this->partner_categories_fee, 2, '.', ''),
                "currency" => $this->partner_categories_currency == 'euro' ? 'EUR' : 'USD',
                "license" => $this->license,
                "enable_end_location" => isset($this->enable_end_location) ? $this->enable_end_location : 0,
                "created_at" =>$this->created_at
            ],
//            "relationships" => [
//                "tasks" => [
//                    "id"=> strval($this->partner_id),
//                    "type" => "partners",
//                ]
//            ]
        ];

    }
}

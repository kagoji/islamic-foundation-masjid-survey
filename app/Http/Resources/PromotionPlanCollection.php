<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PromotionPlanCollection extends JsonResource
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
            "type" => 'Promotion Plan',
            "attributes" => [
                "title" => $this->title,
                "days" => $this->days,
                "currency" => 'EUR',
                "price" => $this->price,
                "created_at" =>$this->created_at
            ],
        ];

    }
}

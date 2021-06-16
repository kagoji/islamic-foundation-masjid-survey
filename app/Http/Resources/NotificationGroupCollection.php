<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class NotificationGroupCollection extends JsonResource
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
            "type" => 'notifications',
            "attributes" => [
                "notification_type" => $this->notify_order_id == -1 ? 'DoneApp' : ($this->category_name ? $this->category_name : $this->service_pricing_title),
                "order_id" => $this->notify_order_id,
                "image" => isset($this->image_name) ? \App\Image::imageObjArr($this->image_name) : '',
                "created_at" =>$this->created_at
            ],
//            "relationships" => []
        ];

    }
}

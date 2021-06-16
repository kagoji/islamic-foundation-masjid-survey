<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class NotificationListCollection extends JsonResource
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
            "type" => 'notifications list',
            "attributes" => [
                "user_id" => strval($this->user_id),
                "notification_type" => $this->notify_type,
                "title" => $this->notify_title,
                "body" => $this->notify_data,
                "redirect_api" => $this->notify_redirect_api,
                "seen_status" => $this->read,
                'order_id' => isset($this->notify_order_id)?$this->notify_order_id:null,
                'task_id' => isset($this->notify_category_id)?$this->notify_category_id:null,
                'deal_id' => isset($this->notify_service_item_id)?$this->notify_service_item_id:null,
                "created_at" =>$this->created_at
            ],
        ];

    }
}

<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class NotificationSettingsCollection extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $arrayData= [
            [
                'id' => strval($this->id),
                'type'=>'email',
                'attributes'=>[
                    "task_update" => $this->is_task_update_email_notify,
                    "message" => $this->is_message_email_notify,
                    "offers_promotion" => $this->is_offers_promotion_email_notify,
                ]
            ],
            [
                'id' => strval($this->id),
                'type'=>'push',
                'attributes'=>[
                    "task_update" => $this->is_task_update_push_notify,
                    "message" => $this->is_message_push_notify,
                    "offers_promotion" => $this->is_offers_promotion_push_notify,
                ]
            ]
        ]
        ;
        return $arrayData;
    }
}

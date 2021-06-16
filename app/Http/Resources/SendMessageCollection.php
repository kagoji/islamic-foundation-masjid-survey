<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SendMessageCollection extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $getPartnerUserObj = \App\ServicePartner::where('id', $this->partner_id)->first();
        $partner_id = isset($getPartnerUserObj->partner_user_id) ? $getPartnerUserObj->partner_user_id : "";
        return [
            "id"=> strval($this->id),
            "type" => isset($this->type) ? $this->type : 'sent message',
            "attributes" => [
                "sender_id" => $this->sent_from == 'partner' ? $partner_id : ($this->sent_from == 'customer' ? $this->customer_id : ''),
                "receiver_id" => $this->sent_from == 'partner' ? $this->customer_id : ($this->sent_from == 'customer' ? $partner_id : ''),
                "sent_from" => $this->sent_from,
                "messages" => isset($this->messages) ? $this->messages : '',
                "status" => $this->seen == 0 ? 'not seen' : 'seen',
                "created_at" =>$this->created_at
            ]
        ];

    }
}

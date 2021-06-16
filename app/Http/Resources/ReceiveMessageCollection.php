<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ReceiveMessageCollection extends JsonResource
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
                "status" => $this->seen == 0 ? 'seen' : 'not seen',
                "created_at" =>$this->created_at
            ],
            "relationships" => [
                [
                    "id"=> strval($partner_id),
                    "type" => "partner",
                    "attributes" => [
                        'name' => ($this->partner_name)
                    ]
                ],
                [
                    "id"=> strval($this->customer_id),
                    "type" => "customer",
                    "attributes" => [
                        'name' => ($this->customer_name)
                    ]
                ]
            ]
        ];

    }
}

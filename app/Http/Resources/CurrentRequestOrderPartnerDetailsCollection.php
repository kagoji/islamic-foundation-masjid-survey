<?php

namespace App\Http\Resources;

use App\ServicePartnerMeta;
use Illuminate\Http\Resources\Json\JsonResource;
use Stripe\Order;

class CurrentRequestOrderPartnerDetailsCollection extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $request_status = \App\ServiceOrderRequestItem::where('service_order_partner_id', $this->service_order_partner_id)
            ->where('service_orders_id', $this->service_orders_id)
            ->first();


        $getMessage = \App\ServiceMessage::where('order_id', $this->service_orders_id)->where('partner_id', $this->service_order_partner_id)
//            ->where('customer_id', $this->service_order_customer_id)
            ->limit(1)->first();

        $metaData = ServicePartnerMeta::where('partner_id', $this->service_order_partner_id)
            ->whereNotIn('meta_key', ['review_rating', 'gallery'])
            ->get()->toArray();
        $arrMeta = [];
        if (!empty($metaData)) {
            foreach ($metaData as $data) {
                $arrMeta[$data['meta_key']] = $data['meta_value'];
            }
        }
        $arrayData = [
            "id"=> strval($this->partner_user_id),
            "type" => "partner",
            "attributes" => [
                'name' => ($this->partner_name),
//                "partner_id"=> strval($this->service_order_partner_id),
                'image' => $this->partner_image ? \App\Image::imageObjArr($this->partner_image) : [],
                'request_status' => isset($request_status['order_request_status']) ? $request_status['order_request_status'] : '',
                "included" =>  $arrMeta,
            ]
        ];

//        $arrayData['request_status'] = [
//            "id"=> isset($request_status['id']) ? strval($request_status['id']) : '',
//            "type" => "status",
//            "attributes" => [
//                'status' => isset($request_status['order_request_status']) ? $request_status['order_request_status'] : '',
//            ]
//        ];

        $arrayData['offers'] = OrderOfferDetailsCollection::collection(
            \App\ServiceOrderRequestPriceOffer::where('service_order_request_item_id', $this->id)
                ->where('service_order_id', $this->service_orders_id)
                ->where('partner_id', $this->service_order_partner_id)
                ->groupBy('service_order_request_price_offer.partner_id')
                ->orderBy('service_order_request_price_offer.id', 'desc')
                ->get()
        );

        if(!empty($getMessage)){
            $arrayData['messages'] = [
                "id"=> strval($getMessage->id),
                "type" => "messages",
                "attributes" => [
                    "status" =>  isset($getMessage->id) ? 'message_sent' : 'pending',
                ]
            ];
        } else {
            $arrayData['messages'] = [];
        }

        return $arrayData;
    }
}

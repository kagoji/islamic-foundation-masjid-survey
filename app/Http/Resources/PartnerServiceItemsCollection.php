<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PartnerServiceItemsCollection extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $promotionDtl = \App\ServiceItemPromote::where('service_item_id', $this->service_pricing_item_id)
            ->whereNotNull('service_item_promotion.promotion_payment_id')
            ->first();
        $today = date('Y-m-d');
        $today=date('Y-m-d', strtotime($today));
        $toDate = isset($promotionDtl->start_date) ? date('Y-m-d', strtotime($promotionDtl->start_date)) : '';
        $fromDate = isset($promotionDtl->end_date) ? date('Y-m-d', strtotime($promotionDtl->end_date)) : '';
        $promotion_status = '';
//        print_r($promotionDtl);
        if (!isset($promotionDtl->id)) {
            $promotion_status = 'not_promoted';
        } else if (isset($promotionDtl->id) && ($today >= $toDate) && ($today <= $fromDate)) {
            $promotion_status = 'promoted';
        } else {
            $promotion_status = 'promotion_finished';
        }
        return [
            'id' => strval($this->service_pricing_item_id),
            'type'=>'special tasks',
            'data'=>[
                'title'=>$this->service_pricing_title,
                'description'=>$this->service_pricing_description,
                'currency'=> $this->service_pricing_currency_unit == 'euro' ? 'EUR' : 'USD',
                "price" => number_format($this->service_pricing_unit_cost_amount, 2, '.', ''),
                "frequency" => $this->frequency_name,
                "special_task_address" => $this->address,
                "special_task_duration" => $this->duration,
                "offer_from" => $this->offer_from,
                "offer_to" => $this->offer_to,
                "status" => $this->status,
                "promotion_status" => $promotion_status,
                "images" => ImageCollection::collection(\App\Image::where('imageable_type', 'App\ServiceItem')
                    ->where('imageable_id', $this->service_pricing_item_id)->get()
                ),
            ],
            'relationships'=>[
                'id' => strval($this->service_pricing_category_id),
                'type'=>'tasks',
                'attributes'=>
                    [
                        "name" =>$this->category_name,
                        "image" => $this->category_image ? \App\Image::imageObjArr($this->category_image) : '',
                        "category_id" => $this->parent_id
                    ]
            ]
        ];
    }
}

<?php

namespace App\Http\Resources;

use App\ServiceCustomerMeta;
use App\ServicePartnerMeta;
use Illuminate\Http\Resources\Json\JsonResource;

class ServiceItemsCustomerCollection extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $metaData = ServicePartnerMeta::where('partner_id', $this->service_pricing_partner_id)
            ->whereNotIn('meta_key', ['review_rating', 'gallery'])
            ->get()->toArray();
        $arrMeta = [];
        if (!empty($metaData)) {
            foreach ($metaData as $data) {
                $arrMeta[$data['meta_key']] = $data['meta_value'];
            }
        }
        return [
            'id' => strval($this->service_pricing_item_id),
            'type'=>'special_tasks',
            'attributes'=>[
                'title'=>$this->service_pricing_title,
                'description'=>$this->service_pricing_description,
                'currency_unit'=> $this->service_pricing_currency_unit == 'euro' ? 'EUR': 'USD',
//                "commission_price" => $this->service_commission_price,
//                "tax_price" => $this->service_tax_price,
                "pricing_unit_cost_amount" => number_format((float)$this->service_pricing_unit_cost_amount, 2, '.', ''),
                "frequency" => $this->frequency_name,
                "special_task_address" => $this->special_task_address,
                "special_task_duration" => $this->special_task_duration,
                "offer_from" => $this->offer_from,
                "offer_to" => $this->offer_to,
                "status" => $this->status,
//                "image" => $this->service_image,
                "images" => ImageCollection::collection(\App\Image::where('imageable_type', 'App\ServiceItem')
                    ->where('imageable_id', $this->service_pricing_item_id)->get()
                ),
            ],
            'relationships'=>[
                [
                    'id' => strval($this->partner_user_id),
                    'type'=>'partner',
                    'attributes'=>
                        [
                            "name" =>$this->partner_name,
                            "address" => $this->partner_address,
                            "email" => $this->partner_email,
                            "image" => \App\Image::imageObjArr($this->partner_image),
                            "included" => $arrMeta,
                        ]
                ],
                [
                    'id' => strval($this->service_pricing_category_id),
                    'type'=>'tasks',
                    'attributes'=>
                        [
                            "name" =>$this->category_name,
                            "image" => \App\Image::imageObjArr($this->category_image),
                            "category_id" => $this->parent_id
                        ]
                ]
            ]
        ];
    }
}

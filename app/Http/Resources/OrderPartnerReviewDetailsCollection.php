<?php

namespace App\Http\Resources;

use App\Customer;
use App\ServiceCustomerMeta;
use App\ServicePartnerMeta;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderPartnerReviewDetailsCollection extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $metaData = ServiceCustomerMeta::where('customer_id', $this->customer_id)
            ->whereNotIn('meta_key', ['review_rating', 'gallery'])
            ->get()->toArray();
        $customer_details = Customer::where('customer_user_id', $this->customer_id)->first();
        $arrMeta = [];
        if (!empty($metaData)) {
            foreach ($metaData as $data) {
                $arrMeta[$data['meta_key']] = $data['meta_value'];
            }
        }

        $images = json_decode($this->images, true);
        $imgSizeArr = [];
        if(!empty($images)){
            foreach($images as $key => $img){
                $imgSizeArr[$key] = \App\Image::imageObjArr($img);
            }
        }


        return [
            'id' => strval($this->id),
            'type'=>'order reviews',
            'attributes'=>[
                "order_id" => strval($this->order_id),
                "status" => ($this->status),
                "images" => $imgSizeArr,
            ],
            "relationships" => [
                [
                    "id"=> strval($this->customer_id),
                    "type" => "partner",
                    "attributes" => [
                        'name' => ($customer_details->customer_name),
                        'image' => $customer_details->customer_profile_image,
                        "included" =>  $arrMeta
                    ]
                ]
            ]
        ];
    }
}

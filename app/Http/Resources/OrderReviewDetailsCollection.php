<?php

namespace App\Http\Resources;

use App\ServiceCustomerMeta;
use App\ServicePartner;
use App\ServicePartnerMeta;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderReviewDetailsCollection extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $metaData = ServicePartnerMeta::where('partner_id', $this->partner_id)
            ->whereNotIn('meta_key', ['review_rating', 'gallery'])
            ->get()->toArray();
        $partner_details = ServicePartner::leftJoin('images as partner_images', function($join)
            {
                $join->on('service_partner_info.id', '=', 'partner_images.imageable_id');
                $join->where('partner_images.imageable_type', '=', 'App\ServicePartner');
            })
            ->where('service_partner_info.id', $this->partner_id)->first();
        $arrMeta = [];
        if (!empty($metaData)) {
            foreach ($metaData as $data) {
                $arrMeta[$data['meta_key']] = $data['meta_value'];
            }
        }
        $review_images = json_decode($this->images, true);
        $imgurl = [];
        if(!empty($review_images)){
            foreach($review_images as $key => $img){
                $imgurl[$key] = \App\Image::imageObjArr($img);
            }
        }
        return [
            'id' => strval($this->id),
            'type'=>'order reviews',
            'attributes'=>[
                "order_id" => strval($this->order_id),
//                'title'=>$this->image_name,
                "images" => $imgurl,//json_decode($this->images, true),
            ],
            "relationships" => [
                [
                    "id"=> strval($this->partner_id),
                    "type" => "partner",
                    "attributes" => [
                        'name' => ($partner_details->partner_name),
                        'image' => $partner_details->partner_image ? \App\Image::imageObjArr($partner_details->partner_image) : [],
                        "included" =>  $arrMeta
                    ]
                ]
            ]
        ];
    }
}

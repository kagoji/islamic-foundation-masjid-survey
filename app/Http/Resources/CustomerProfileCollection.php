<?php

namespace App\Http\Resources;

use App\ServiceCustomerMeta;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerProfileCollection extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $name = $this->customer_name ? explode(" ",$this->customer_name) : [];
        return [
            "id"=> strval($this->customer_user_id),
            "type" => 'customer',
            "attributes" => [
                "first_name" => isset($name[0]) ? $name[0] : "",
                "last_name" => isset($name[1]) ? $name[1] : "",
                "email" => $this->customer_email,
                "mobile" => $this->customer_mobile_number,
                "bio" => $this->bio,
                "address" => [
                    $this->customer_address
                ],
//                "customer_image" => $this->customer_profile_image,
                "customer_image" => $this->customer_profile_image ? \App\Image::imageObjArr($this->customer_profile_image) : [],
                "created_at" =>$this->created_at,
                "included" =>  PartnerMetaCollection::collection(ServiceCustomerMeta::where('customer_id',$this->customer_user_id)
                    ->whereNotIn('meta_key',['review_rating'])
                    ->get()),
                "reviews" => CustomerReviewCollection::collection(
                    \App\ServiceCustomerMeta::where('customer_id',$this->customer_user_id)
                        ->leftJoin('service_partner_info', 'service_partner_info.id', '=', 'customers_meta.partner_id')
                        ->leftJoin('images as partner_images', function($join)
                        {
                            $join->on('service_partner_info.id', '=', 'partner_images.imageable_id');
                            $join->where('partner_images.imageable_type', '=', 'App\ServicePartner');
                        })
                        ->whereIn('meta_key',['review_rating'])
                        ->get()
                )
            ],
        ];

    }
}

<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CouponListCollection extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
         $arrayData = [
            "id"=> strval($this->id),
            "type" => "Coupon",
            "attributes" => [
					//"redirect_url" 			=> $this->redirect_url,
					'coupon_number'			=> $this->coupon_number,		
					'title' 				=> $this->title,	
					'details' 				=> (is_null($this->details))?"":$this->details,
					'coupon_type' 			=> $this->coupon_type,			
					'amount'				=> (string)$this->amount,
					'min_order_amount' 		=> (string)$this->min_order_amount,
					'start_date' 			=> $this->start_date,
					'end_date'				=> $this->end_date,		
					'selective_customer'	=> (string)$this->selective_customer,
					'selective_service'		=> (string)$this->selective_service,
					'redeem_type'			=> $this->redeem_type,
					'coupon_usage_limit'	=> $this->coupon_usage_limit,
					'provider_type'			=> $this->provider_type,
					'status'				=> $this->status,
					//'total_consume' 		=> (string) (count($this->coupon_consume)-1),
            ],
           // "relationships" => PlanListCollection::collection(\App\AdPricePlan::with('ad_page')->where('status','active')->orderBy('created_at','desc')->get())
        ];
		if($this->selective_customer == 1){
			$coupon_customer					= \App\CouponCustomer::with('customer')->where('coupon_id',$this->id)->where('status','Active')->limit(10)->offset(0 * 10)->get();
			if($coupon_customer->count()>0){
				$arrayData['selected_customers'] 	= CouponCustomerListCollection::collection($coupon_customer);
			}
		}
		if($this->selective_service == 1){
			$coupon_service						= \App\CouponService::with('service')->where('coupon_id',$this->id)->where('status','Active')->limit(10)->offset(0 * 10)->get();
			if($coupon_service->count()>0){
				$arrayData['selected_services'] 	= CouponServiceListCollection::collection($coupon_service);
			}
		}
		return $arrayData;
    }
}
 
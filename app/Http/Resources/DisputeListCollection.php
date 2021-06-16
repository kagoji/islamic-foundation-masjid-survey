<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DisputeListCollection extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request){
		$order_details = \App\ServiceOrderItem::with('item_categery')->where('service_orders_id', $this->order_id)->first();

		$customer = \App\Customer::where('customer_user_id', $this->customer->customer_user_id)->first();
		$customer_name = $customer->customer_name ? explode(" ",$customer->customer_name) : [];

		$partner = \App\ServicePartner::/*whereHas('image')-> with('image')->*/where('id',$this->partner_id)->first();
		// dd( $partner->image);die;
		$arrayData = [
            "id"=> strval($this->id),
            "type" => $this->claim_by_type." Dispute",
            "attributes" => [
					'ticket_number'			=> $this->ticket_number,
					'title'					=> $this->title,
					'order_id'				=> (string)$this->order_id,
					'customer_id'			=> (string)$this->customer_id,
					'partner_id'			=> (string)$this->partner_id,
					'ticket_status'			=> $this->ticket_status,
					'created_at'			=> $this->created_at,
					'status'				=> $this->status,
            ],
			"relationships" => [

				collect([
					"id"=> $this->order_id,
					"type" => "Order",
					"attributes" => [
						"order_details_id"	=> $order_details->id,
						"order_details"		=> $order_details->item_categery->category_name,
						"provider_name" 	=> $partner->partner_name,
					],
				]),
				collect([
					"id"=> $customer->id,
					"type" => "Customer",
					"attributes" => [
						"user_id"	=> $customer->customer_user_id,
						"first_name"=> isset($customer_name[0]) ? $customer_name[0] : "",
						"last_name" => isset($customer_name[1]) ? $customer_name[1] : "",
						"email" 	=> (is_null($customer->customer_email))?"":$customer->customer_email,
						"mobile" 	=> (is_null($customer->customer_mobile_number))?"":$customer->customer_mobile_number,
						"profile_image"	=> (is_null($customer->customer_profile_image))?"": \App\Image::imageObjArr($customer->customer_profile_image),


					],
				]),
				collect([
					"id"=> $partner->id,
					"type" => "Partner",
					"attributes" => [
						"user_id" 	=> $partner->partner_user_id,
						"name" 		=> $partner->partner_name,
						"address" 	=> (is_null($partner->partner_address))?"":$partner->partner_address,
						"mobile" 	=> (is_null($partner->partner_mobile_number))?"":$partner->partner_mobile_number,
						"email" 	=> (is_null($partner->partner_email))?"":$partner->partner_email,
						"type" 		=> (is_null($partner->partner_business_type))?"":$partner->partner_business_type,
						"image"		=> (!isset($partner->image->image_name) || is_null($partner->image->image_name))?"": \App\Image::imageObjArr($partner->image->image_name),
						"status" 	=> $partner->partner_status,
					],
				]),
			],
        ];
		return $arrayData;
    }
}

<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DisputeMessageListCollection extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request){
		if( $this->message_sender_type=='Customer'){
			$sender 		= \App\Customer::where('id', $this->sender_id)->first();
			$sender_name 	= $sender->customer_name;
		}
		else if( $this->message_sender_type=='Partner'){
			$sender 		= \App\ServicePartner::where('id',$this->sender_id)->first();
			$sender_name 	= $sender->partner_name;
		}
		else{
			$sender_name 		= "Admin";
		}
		
         $arrayData = [
            "id"=> strval($this->id),
            "type" => $this->message_sender_type." message",
            "attributes" => [
					'message'			=> $this->message,		
					'message_time' 		=> Date(' m:H d-m-Y', strToTime($this->created_at)),	
					'sender_type' 		=> $this->message_sender_type,			
					'sender_id'			=> (string)$this->sender_id,
					'sender_name'		=> $sender_name,
            ],
			/*"relationships" => [
				collect([
					"id"	=> $this->message_user->id,
					"type" 	=> $this->message_sender_type." User",
					"attributes" => [
						"name" 		=> $this->message_user->name,
					//	"last_name" => isset($customer->name[1]) ? $customer->name[1] : "",
						"email" 	=> 		$this->message_user->customer_email,
						"mobile" 	=> $this->message_user->customer_mobile_number,
					],
				])
			],*/
            "attachments" => DisputeMessageAttachmentListCollection::collection(\App\DisputeFile::where('dispute_detail_id',$this->id)->orderBy('created_at','desc')->get())
        ];
		return $arrayData;
    }
}
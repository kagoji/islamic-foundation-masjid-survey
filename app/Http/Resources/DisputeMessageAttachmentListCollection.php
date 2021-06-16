<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DisputeMessageAttachmentListCollection extends JsonResource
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
            'type'	=> (in_array($this->attachment_type, ['jpg', 'jpeg', 'svg', 'png']))?"image":"file",
            "attributes" => [
					'name'	=> $this->attachment,
					//'type'	=> (in_array($this->attachment_type, ['jpg', 'jpeg', 'svg', 'png']))?"image":"file",
			],
        ];
		return $arrayData;
    }
} 

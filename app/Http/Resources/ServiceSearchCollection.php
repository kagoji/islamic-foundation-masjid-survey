<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ServiceSearchCollection extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        if($this->category_name){

        }
        return [
            "id"=> strval($this->id),
            "type" => 'task',
            "attributes" => [
                "name" => $this->category_name,
                "description" => $this->description,
                "image" => isset($this->category_image) ? \App\Image::imageObjArr($this->category_image) : [],
                "created_at" =>$this->created_at
            ],
            "links" =>url('api/v2/tasks/cat-'.$this->id.'/partner-lists?page=1&limit=10')
        ];

    }
}

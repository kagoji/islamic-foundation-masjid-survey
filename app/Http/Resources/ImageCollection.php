<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ImageCollection extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $filePath = pathinfo($this->image_name);
        return [
            'id' => strval($this->id),
            'type'=>'image',
            'attributes'=>[
//                'title'=>$this->image_name,
                "url" => $this->image_name,
                "thumbnail_url" => !empty($filePath) && isset($filePath['extension']) ? $filePath['dirname'] . '/' . $filePath['filename'] . '-thumbnail.'. $filePath['extension'] : '',
                "medium_url" => !empty($filePath) && isset($filePath['extension']) ? $filePath['dirname'] . '/' . $filePath['filename'] . '-medium.'. $filePath['extension'] : '',
            ]
        ];
    }
}

<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\DB;

class CategoryWithoutPaginationCollection extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            "id"=> strval($this->id),
            "type" => 'category',
            "attributes" => [
                "name" => $this->category_name,
                "description" => $this->description,
                "image" => isset($this->image_name) ? \App\Image::imageObjArr($this->image_name) : [],
               "total_services" => \App\ServicesCategory::where('services_categories.parent_id', $this->id)
                   ->count(),
                "created_at" =>$this->created_at
            ],
            "relationships" => [
                "services" => SubCategoryCollection::collection(
                    \App\ServicesCategory::where('services_categories.parent_id', $this->id)
                        ->leftJoin('images', function($join)
                        {
                            $join->on('services_categories.id', '=', 'images.imageable_id');
                            $join->where('images.imageable_type', '=', 'App\ServicesCategory');
                        })
                        ->select('services_categories.*', 'images.image_name')
                        ->orderBy('services_categories.order')
                        ->get()
                )
            ]
        ];

    }
}

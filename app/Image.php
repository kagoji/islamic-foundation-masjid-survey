<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    //
    protected $fillable = ['image_name','imageable_id','imageable_type'];

    public function imageable(){
        return $this->morphTo();
    }

    public static function imageObjArr($image_url){
        $filePath = pathinfo($image_url);
        return [
                "url" => $image_url,
                "thumbnail_url" => !empty($filePath) && isset($filePath['extension']) ? $filePath['dirname'] . '/' . $filePath['filename'] . '-thumbnail.'. $filePath['extension'] : '',
                "medium_url" => !empty($filePath) && isset($filePath['extension']) ? $filePath['dirname'] . '/' . $filePath['filename'] . '-medium.'. $filePath['extension'] : '',
            ];
    }

    public static function thumbnailUrl($image_url){
        $filePath = pathinfo($image_url);
        return !empty($filePath) && isset($filePath['extension']) ? $filePath['dirname'] . '/' . $filePath['filename'] . '-thumbnail.'. $filePath['extension'] : '';
    }
}

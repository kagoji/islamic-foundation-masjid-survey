<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Image;

class MasjidProfile extends Model
{
    use SoftDeletes;
    protected $table = 'masjid_profiles';
    protected $guarded = [];

    /**
     * Upload Masjid Image.
     *
     * @param string $img_location, $slug, $img_ext
     * @return path.
     */
    public static function uploadMasjidImage($img_location,$img_ext)
    {

        try {
            $filename  = 'masjid-profile-'.time().'-'.rand(1111111,9999999).'.'.$img_ext;
            if (!file_exists('images/masjid/')) {
                mkdir('images/masjid/', 0777, true);
            }
            $path2 = 'images/masjid/' . $filename;
            //Image::make($img_location)->resize(150, 150)->save($path2);
            Image::make($img_location)->save($path2);
            return $path2;
        } catch(\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return false;
        }
    }
}

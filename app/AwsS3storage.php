<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;
use Image;


class AwsS3storage extends Model
{
    /**
     * Partner Registration and create token
     *
     * @param [file] image
     * @param  [string] directory
     * @return [string] full_path
     */

    public static function uploadImageAwsS3Old($image,$directory_name){

        try{

            if($image->getSize() < 5242880){
                $name= time();
                $filePath = $directory_name.'/' . $name;
                Storage::disk('s3')->put($filePath, file_get_contents($image));
                $aws_object_base_path = Config::get('aws.object_base_path');
                $path = $aws_object_base_path.$filePath;
                \App\System::CustomLogWritter("aws","aws_s3_image",$path);
                return $path;

            } else {
                \App\System::ErrorLogWrite('Image size more then 5MB. Current image size is '.$image->getSize().'KB');
                return 1;
            }

        }catch(\Exception $e){

            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);

            return 1;
        }

    }

    //base64 image
    public static function uploadBaseImageAwsS3($image,$directory_name){

        try{

            $size = (int) (strlen(rtrim($image, '=')) * 3 / 4);
            if($size < 5242880){
                $image_64 = $image; //your base64 encoded data

                $extension = explode('/', explode(':', substr($image_64, 0, strpos($image_64, ';')))[1])[1];   // .jpg .png .pdf
                $replace = substr($image_64, 0, strpos($image_64, ',')+1);

// find substring fro replace here eg: data:image/png;base64,
                $image = str_replace($replace, '', $image_64);
                $image = str_replace(' ', '+', $image);
                $name = time().'.'.$extension;
                $filePath = $directory_name.'/' . $name;
                Storage::disk('s3')->put($filePath, (base64_decode($image)));
                $aws_object_base_path = Config::get('aws.object_base_path');
                $path = $aws_object_base_path.$filePath;
                \App\System::CustomLogWritter("aws","aws_s3_image",$path);
                return $path;
            } else {
                \App\System::ErrorLogWrite('Image size more then 5MB. Current image size is '.$size.'KB');
                return 1;
            }

        }catch(\Exception $e){

            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);

            return 1;
        }
    }

    public static function uploadMultiBase64ImageAwsS3($image,$directory_name){

        try{

            $size = (int) (strlen(rtrim($image, '=')) * 3 / 4);
            if($size < 5242880){
                $image_64 = $image; //your base64 encoded data

                $extension = explode('/', explode(':', substr($image_64, 0, strpos($image_64, ';')))[1])[1];   // .jpg .png .pdf
                $replace = substr($image_64, 0, strpos($image_64, ',')+1);

// find substring fro replace here eg: data:image/png;base64,
                $image = str_replace($replace, '', $image_64);
                $image = str_replace(' ', '+', $image);
                $time = time();
                $img = Image::make(base64_decode($image));

                #thumbnail
                $name = $time.'-thumbnail.'.$extension;
                $filePath = $directory_name.'/' . $name;
                Storage::disk('s3')->put($filePath, ($img->resize(120,120)->stream($extension,100)));
                $aws_object_base_path = Config::get('aws.object_base_path');
                $path_thumbail = $aws_object_base_path.$filePath;
                \App\System::CustomLogWritter("aws","aws_s3_image",$path_thumbail);

                #medium
                $name = $time.'-medium.'.$extension;
                $filePath = $directory_name.'/' . $name;
                Storage::disk('s3')->put($filePath, ($img->resize(512,288)->stream($extension,100)));
                $aws_object_base_path = Config::get('aws.object_base_path');
                $path_medium = $aws_object_base_path.$filePath;
                \App\System::CustomLogWritter("aws","aws_s3_image",$path_medium);

                #normal
                $name = $time.'.'.$extension;
                $filePath = $directory_name.'/' . $name;
                Storage::disk('s3')->put($filePath, (base64_decode($image)));
                $aws_object_base_path = Config::get('aws.object_base_path');
                $path = $aws_object_base_path.$filePath;
                \App\System::CustomLogWritter("aws","aws_s3_image",$path);

                return $path;


            } else {
                \App\System::ErrorLogWrite('Image size more then 5MB. Current image size is '.$size.'KB');
                return 1;
            }

        }catch(\Exception $e){

            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);

            return 1;
        }
    }

    /**
     * Image file extension change.
     *
     * @param string $img_location, $slug, $img_ext
     * @return image_path.
     */
    public static function changeImagePath($img_url,$replace_sub_name)
    {

        try{
            $check = explode('.',$img_url);
            $find = end($check);
            return str_replace('.'.$find, "-".$replace_sub_name.'.'.$find, $img_url);

        } catch(\Exception $e) {

            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);

            return -1;
        }
    }

    public static function uploadImageAwsS3($image,$directory_name){

        try{

            if($image->getSize() < 5242880){
                /*$name= time();
                $filePath = $directory_name.'/' . $name.$image->getClientOriginalExtension();
                Storage::disk('s3')->put($filePath, file_get_contents($image));
                $aws_object_base_path = Config::get('aws.object_base_path');
                $path = $aws_object_base_path.$filePath;
                \App\System::CustomLogWritter("aws","aws_s3_image",$path);*/

                $time = time();
                $extension= $image->getClientOriginalExtension();
                $img = Image::make($image);
                #thumbnail
                $name = $time.'-thumbnail.'.$extension;
                $filePath = $directory_name.'/' . $name;
                Storage::disk('s3')->put($filePath, ($img->resize(120,120)->stream($extension,100)));
                $aws_object_base_path = Config::get('aws.object_base_path');
                $path_thumbail = $aws_object_base_path.$filePath;
                \App\System::CustomLogWritter("aws","aws_s3_image",$path_thumbail);

                #medium
                $name = $time.'-medium.'.$extension;
                $filePath = $directory_name.'/' . $name;
                Storage::disk('s3')->put($filePath, ($img->resize(512,288)->stream($extension,100)));
                $aws_object_base_path = Config::get('aws.object_base_path');
                $path_medium = $aws_object_base_path.$filePath;
                \App\System::CustomLogWritter("aws","aws_s3_image",$path_medium);

                #normal
                $name = $time.'.'.$extension;
                $filePath = $directory_name.'/' . $name;
                Storage::disk('s3')->put($filePath, file_get_contents($image));
                $aws_object_base_path = Config::get('aws.object_base_path');
                $path = $aws_object_base_path.$filePath;
                \App\System::CustomLogWritter("aws","aws_s3_image",$path);



                return $path;

            } else {
                \App\System::ErrorLogWrite('Image size more then 5MB. Current image size is '.$image->getSize().'KB');
                return 1;
            }

        }catch(\Exception $e){

            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);

            return 1;
        }

    }
}

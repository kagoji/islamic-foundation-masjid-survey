<?php

use App\System;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CommonInfoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        try{

            DB::beginTransaction();

            #GetJsonData
            $divisions_data = file_get_contents(base_path('resources/json/divisions.json'));
            $districts_data = file_get_contents(base_path('resources/json/districts.json'));
            $upazilas_data = file_get_contents(base_path('resources/json/upazilas.json'));
            $unions_data = file_get_contents(base_path('resources/json/unions.json'));

            $divisions_list = json_decode($divisions_data);
            $districts_list = json_decode($districts_data);
            $upazilas_list = json_decode($upazilas_data);
            $unions_list = json_decode($unions_data);

            if(isset($divisions_list) && count($divisions_list)>0) {

                $now = date('Y-m-d H:i:s');
                #DivisionADD
                foreach ($divisions_list as $division) {

                    $division_add = new \App\Model\Division();
                    $division_add->division_name = $division->name;
                    $division_add->division_code = str_pad($division->id, 2, '0', STR_PAD_LEFT);
                    $division_add->division_bn_name = $division->bn_name;
                    $division_add->save();
                }

                echo "\e[32mSeeding:\e[0m Divisions list Added\r\n";

            }else throw new Exception('Divisions list missing');




            if(isset($districts_list) && count($districts_list)>0) {

                $now = date('Y-m-d H:i:s');
                #DistrictLADD
                foreach ($districts_list as $districts) {

                    //print_r($districts);

                    $counter = \App\Model\District::where('division_id',$districts->division_id)->count();

                    $district_add = new \App\Model\District();
                    $district_add->division_id = $districts->division_id;
                    $district_add->district_name = $districts->name;
                    $district_add->district_bn_name = $districts->bn_name;
                    $district_add->district_lat = $districts->lat;
                    $district_add->district_lon = $districts->lon;
                    $district_add->district_code = str_pad(($counter+1), 2, '0', STR_PAD_LEFT);
                    $district_add->save();
                }

                echo "\e[32mSeeding:\e[0m Districts list Added\r\n";

            }else throw new Exception('Districts list missing');

            if(isset($upazilas_list) && count($upazilas_list)>0) {

                #UpazilasADD
                foreach ($upazilas_list as $upazilas) {

                    $counter = \App\Model\Upazila::where('district_id',$upazilas->district_id)->count();

                    $upazilas_add = new \App\Model\Upazila();
                    $upazilas_add->district_id = $upazilas->district_id;
                    $upazilas_add->upazila_name = $upazilas->name;
                    $upazilas_add->upazila_bn_name = $upazilas->bn_name;
                    $upazilas_add->upazila_code = str_pad(($counter+1), 2, '0', STR_PAD_LEFT);
                    $upazilas_add->save();
                }

                echo "\e[32mSeeding:\e[0m Upazila List Added\r\n";

            }else throw new Exception('Upazila list missing');

            if(isset($unions_list) && count($unions_list)>0) {

                #UnionsADD
                foreach ($unions_list as $unions) {

                    $counter = \App\Model\Union::where('upazilla_id',$unions->upazilla_id)->count();

                    $unions_add = new \App\Model\Union();
                    $unions_add->upazilla_id = $unions->upazilla_id;
                    $unions_add->union_name = $unions->name;
                    $unions_add->unions_bn_name = $unions->bn_name;
                    $unions_add->unions_code = str_pad(($counter+1), 2, '0', STR_PAD_LEFT);
                    $unions_add->save();
                }

                echo "\e[32mSeeding:\e[0m Union List Added\r\n";

            }else throw new Exception('Union list missing');

            DB::commit();
            echo "\e[32mSeeding:\e[0m CommonInfo Added successfully.\r\n";

        }catch (\Exception $e) {

            DB::rollback();
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            echo "\e[32mSeeding:\e[0m ".$e->getMessage()."\r\n";

        }

    }
}

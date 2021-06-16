<?php

use Illuminate\Database\Seeder;

class CommonInfoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        #GetJsonData
        $districts_data = file_get_contents(base_path('resources/json/bd-districts.json'));
        $upazilas_data = file_get_contents(base_path('resources/json/bd-upazilas.json'));
        $districts_list = json_decode($districts_data);
        $upazilas_list = json_decode($upazilas_data);

        if(isset($districts_list->districts) && count($districts_list->districts)>0) {

            $now = date('Y-m-d H:i:s');
            #DistrictLADD
            foreach ($districts_list->districts as $districts) {

                $district_add = new \App\Model\District();
                $district_add->district_name = $districts->name;
                $district_add->district_bn_name = $districts->bn_name;
                $district_add->district_code = str_pad($districts->id, 2, '0', STR_PAD_LEFT);
                $district_add->save();
            }

            echo "\e[32mSeeding:\e[0m Districts list Added\r\n";
        }

        if(isset($upazilas_list->upazilas) && count($upazilas_list->upazilas)>0) {

            #UpazilasADD
            foreach ($upazilas_list->upazilas as $upazilas) {
                $upazilas_add = new \App\Model\Upazila();
                $upazilas_add->district_id = $upazilas->district_id;
                $upazilas_add->upazila_name = $upazilas->name;
                $upazilas_add->upazila_bn_name = $upazilas->bn_name;
                $upazilas_add->upazila_code = str_pad($upazilas->id, 3, '0', STR_PAD_LEFT);
                $upazilas_add->save();
            }

            echo "\e[32mSeeding:\e[0m Upazila List Added\r\n";
        }

    }
}

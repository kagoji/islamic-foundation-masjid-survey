<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDivisionalinfoColumnInMasjidProfilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('masjid_profiles', function (Blueprint $table) {
            $table->bigInteger('masjid_division_id')->after('masjid_registration_no');
            $table->string('masjid_division_name')->after('masjid_division_id');
            $table->bigInteger('masjid_union_id')->after('masjid_upazila_name');
            $table->string('masjid_union_name')->after('masjid_union_id');
            $table->string('masjid_lat')->after('masjid_union_name')->nullable();
            $table->string('masjid_lon')->after('masjid_lat')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('masjid_profiles', function (Blueprint $table) {
            //
        });
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddsColumnInMasjidProfilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('masjid_profiles', function (Blueprint $table) {
            $table->string('masjid_info_provider_mobile')->after('masjid_info_provider_name')->nullable();
            $table->string('masjid_info_provider_nid')->after('masjid_info_provider_name')->nullable();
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

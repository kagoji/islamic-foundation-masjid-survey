<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddProviderColumnInMasjidProfilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('masjid_profiles', function (Blueprint $table) {
            $table->string('masjid_info_provider_name', 500)->after('profile_creator_name')->nullable();
            $table->string('masjid_info_provider_address', 2000)->after('profile_creator_name')->nullable();            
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

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddsNewColumnInMasjidProfilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('masjid_profiles', function (Blueprint $table) {
            $table->string('masjid_bank_acc_name')->after('masjid_info_provider_mobile')->nullable();
            $table->string('masjid_bank_acc_number')->after('masjid_bank_acc_name')->nullable();
            $table->string('masjid_bank_name')->after('masjid_bank_acc_number')->nullable();
            $table->string('masjid_bank_branch_name')->after('masjid_bank_name')->nullable();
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

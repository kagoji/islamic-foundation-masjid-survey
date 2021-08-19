<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateMasjidProfileTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('masjid_profiles', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('masjid_registration_no');
            $table->bigInteger('masjid_district_id');
            $table->string('masjid_district_name');
            $table->bigInteger('masjid_upazila_id');
            $table->string('masjid_upazila_name');
            $table->string('masjid_name')->nullable();
            $table->text('masjid_image')->nullable();
            $table->bigInteger('profile_created_by')->nullable();
            $table->string('profile_creator_name')->nullable();
            $table->integer('masjid_status')->default(1);
            $table->softDeletes();
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('masjid_profiles');
    }
}

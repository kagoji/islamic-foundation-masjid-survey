<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMoreColumnInMasjidProfileTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('masjid_profiles', function (Blueprint $table) {
            $table->string('masjid_name_bn')->after('masjid_name')->nullable();
            $table->tinyInteger('review_by_upzila_supervisor')->after('is_survey_complete')->default(0);
            $table->tinyInteger('review_by_district_supervisor')->after('review_by_upzila_supervisor')->default(0);
            $table->tinyInteger('review_upzila_by')->after('review_by_district_supervisor')->nullable();
            $table->tinyInteger('review_district_by')->after('review_upzila_by')->nullable();
            $table->timestamp('review_by_upzila_at')->after('review_district_by')->nullable();
            $table->tinyInteger('review_by_district_at')->after('review_by_upzila_at')->nullable();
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

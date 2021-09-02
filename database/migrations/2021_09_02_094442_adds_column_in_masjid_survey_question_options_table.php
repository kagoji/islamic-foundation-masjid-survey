<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddsColumnInMasjidSurveyQuestionOptionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('masjid_survey_question_options', function (Blueprint $table) {
            $table->bigInteger('survey_questions_option_position')->after('option_value_type')->default(0);
            $table->integer('survey_questions_option_position_status')->after('option_value_type')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('masjid_survey_question_options', function (Blueprint $table) {
            //
        });
    }
}

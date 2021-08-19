<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateMasjidSurveyQuestionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('masjid_survey_questions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('survey_questions_title');
            $table->enum('survey_questions_option_type',['plaintext','option']);
            $table->enum('survey_questions_type',['masjid_profile','masjid_staff','masjid_committee','masjid_imam','masjid_muazzin','masjid_khatib']);
            $table->integer('masjid_survey_questions_status')->default(1);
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
        Schema::dropIfExists('masjid_survey_questions');
    }
}

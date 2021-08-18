<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateMasjidSurveyQuestionAnswerTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('masjid_survey_question_answers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('answer_masjid_profile_id');
            $table->string('answer_masjid_reg_no');
            $table->bigInteger('answer_question_id');
            $table->string('answer_question_title');
            $table->enum('answer_questions_type',['masjid_profile','masjid_staff','masjid_committee','masjid_khatib','masjid_imam','masjid_muazzin'])->default('masjid_profile');
            $table->bigInteger('answer_option_id');
            $table->string('answer_option_name');
            $table->string('survey_question_answer');
            $table->softDeletes();
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));
        });
    }

    /**
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('masjid_survey_question_answers');
    }
}

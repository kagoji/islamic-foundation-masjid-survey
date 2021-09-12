<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class ChangeColoumnValueInQustionAndOptionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("ALTER TABLE masjid_survey_questions MODIFY COLUMN survey_questions_option_type ENUM('plaintext', 'option', 'multiple')");
        DB::statement("ALTER TABLE masjid_survey_question_options MODIFY COLUMN option_value_type ENUM('plain', 'radio', 'checkbox')");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("ALTER TABLE masjid_survey_questions MODIFY COLUMN survey_questions_option_type ENUM('plaintext', 'option')");
        DB::statement("ALTER TABLE masjid_survey_question_options MODIFY COLUMN option_value_type ENUM('plain', 'radio')");
    }
}

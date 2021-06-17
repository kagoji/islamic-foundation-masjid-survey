<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasjidSurveyQuestionOption extends Model
{
    use SoftDeletes;
    protected $table = 'masjid_survey_question_options';
    protected $guarded = [];
}

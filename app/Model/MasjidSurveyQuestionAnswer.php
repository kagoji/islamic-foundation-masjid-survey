<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasjidSurveyQuestionAnswer extends Model
{
    use SoftDeletes;
    protected $table = 'masjid_survey_question_answers';
    protected $guarded = [];
}

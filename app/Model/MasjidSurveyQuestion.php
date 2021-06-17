<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasjidSurveyQuestion extends Model
{
    use SoftDeletes;
    protected $table = 'masjid_survey_questions';
    protected $guarded = [];
}

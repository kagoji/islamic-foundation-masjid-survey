<?php

namespace App\Model;

use App\System;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasjidSurveyQuestionAnswer extends Model
{
    use SoftDeletes;
    protected $table = 'masjid_survey_question_answers';
    protected $guarded = [];

    /**
     * Get Masjid Survey Question
     * @return [array]
     */
    public static function getSurveyQuestionAnswerReport($all_question_with_option)
    {

        try {
            $all_report = [];
            if (count($all_question_with_option) > 0) {
                $all_question = collect($all_question_with_option)->groupBy('survey_questions_id')->toArray();

                foreach ($all_question as $node => $question_set) {
                    $question_title_option = [];
                    $option_data = [];
                    foreach ($question_set as $key => $question) {
                        $temp_data = [];
                        if ($key == 0) {
                            $question_title_option['survey_questions_title'] = $question['survey_questions_title'];
                            $question_title_option['survey_questions_option_type'] = $question['survey_questions_option_type'];
                            $question_title_option['survey_questions_total_answered'] = MasjidSurveyQuestionAnswer::where('answer_question_id', $question['survey_questions_id'])->count();
                        }
                        $temp_data['survey_questions_option'] = $question['survey_questions_option'];
                        $temp_data['question_id'] = $question['question_id']; //19-08-2021
                        $temp_data['question_option_id'] = $question['question_option_id'];
                        $temp_data['question_option_count'] = MasjidSurveyQuestionAnswer::where('answer_option_id', $question['question_option_id'])->count();
                        $temp_data['question_option_percent']= ($temp_data['question_option_count']!=0)?round((($temp_data['question_option_count'] / $question_title_option['survey_questions_total_answered'])*100), 2):0;
                        $option_data[] = $temp_data;

                    }

                    $question_title_option['survey_questions_option_list'] = $option_data;

                    $all_report[] = $question_title_option;

                }
            }

            return $all_report;

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return $message;
        }
    }

    /**
     * Get Multiple Type Question Answer Count
     * @return [integer]
     */
    public static function getMultipleTypeQuestionAnswerCount($masjid_registration_no,$quuestion_id){
        $count = \App\Model\MasjidSurveyQuestionAnswer::where('answer_masjid_reg_no',$masjid_registration_no)->where('answer_question_id',$quuestion_id)->count();
        return $count;
    }
}

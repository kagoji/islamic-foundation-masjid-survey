<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Masjid extends Model
{
    /**
    * Masjid Question And Answer Collection
    *
    * @param string $img_location, $slug, $img_ext
    * @return user profile image.
    */

    public static function masjidQuestionAndAnswerCollection($question_collection,$answer_list){
        $collection_question_answer=[];
        if(isset($question_collection) && count($question_collection)>0){
            foreach($question_collection as $node => $question_set){
                $q_data=[];
                $option_data=[];
                foreach($question_set as $key => $question){
                    $option=[];
                        $answered_option_id = \App\System::MultiArraySerach($question->question_option_id,'answer_option_id',$answer_list);
                    if($key==0){
                        $q_data['survey_questions_id']=$question->survey_questions_id;
                        $q_data['survey_questions_title']=$question->survey_questions_title;
                        $q_data['survey_questions_type']=$question->survey_questions_type;
                        $q_data['survey_questions_option_type']=$question->survey_questions_option_type;
                    }

                    if(($answered_option_id!=-1)&&isset($answer_list[$answered_option_id]['survey_question_answer'])){
                        #GetAnswer
                        $q_data['survey_answer']['answer_option_id'] =($answered_option_id!=-1)&&isset($answer_list[$answered_option_id]['answer_option_id'])?$answer_list[$answered_option_id]['answer_option_id']:'';
                        $q_data['survey_answer']['answer_option_name'] =($answered_option_id!=-1)&&isset($answer_list[$answered_option_id]['answer_option_name'])?$answer_list[$answered_option_id]['answer_option_name']:'';
                        $q_data['survey_answer']['survey_question_answer'] =($answered_option_id!=-1)&&isset($answer_list[$answered_option_id]['survey_question_answer'])?$answer_list[$answered_option_id]['survey_question_answer']:'';
                   
                    }
                     
                    $option['question_option_id']=$question->question_option_id;
                    $option['option_value_type']=$question->option_value_type;
                    $option['questions_option']=$question->survey_questions_option;
                    $option_data[]= $option;
                  
                    
                }
                $q_data['survey_option'] = $option_data;
                $collection_question_answer[]=$q_data;
            }

        }
        return $collection_question_answer;
    }
}

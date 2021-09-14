<?php

namespace App\Model;

use App\System;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasjidSurveyQuestion extends Model
{
    use SoftDeletes;
    protected $table = 'masjid_survey_questions';
   // protected $guarded = [];

    protected $fillable = [
        'answer_masjid_profile_id',
        'answer_masjid_reg_no',
        'answer_question_id',
        'answer_question_title',
        'answer_option_id',
        'answer_option_name',
        'survey_question_answer',
    ];


    /**
     * Get Masjid Survey Question
     * @return [array]
     */


    public static function getMasjidQuestionAnswer($masjid_question_collection,$all_survey_question_answer,$masjid_info){
        try{

            $all_question_answer =[];

            if(isset($masjid_question_collection) && count($masjid_question_collection)>0){
                \DB::beginTransaction();
                foreach($masjid_question_collection as $node => $question_set){

                    foreach($question_set as $key => $question){

                        $question_answer_data=[];

                        #Answer With Plain With Only Plain Text
                        if(isset($question->survey_questions_option_type) && ($question->survey_questions_option_type=='plaintext')){

                            $question_answer_data['answer_masjid_profile_id']=isset($masjid_info->id)&&!empty($masjid_info->id)?$masjid_info->id:'';
                            $question_answer_data['answer_masjid_reg_no']=isset($masjid_info->masjid_registration_no)&&!empty($masjid_info->masjid_registration_no)?$masjid_info->masjid_registration_no:'';


                            $question_answer_data['answer_question_id']=isset($question->survey_questions_id)&&!empty($question->survey_questions_id)?$question->survey_questions_id:'';
                            $question_answer_data['answer_question_title']=isset($question->survey_questions_title)&&!empty($question->survey_questions_title)?$question->survey_questions_title:'';
                            $question_answer_data['answer_questions_type']=isset($question->survey_questions_type)&&!empty($question->survey_questions_type)?$question->survey_questions_type:'';
                            $question_answer_data['answer_option_id']=isset($question->question_option_id)&&!empty($question->question_option_id)?$question->question_option_id:'';
                            $question_answer_data['answer_option_name']=isset($question->survey_questions_option)&&!empty($question->survey_questions_option)?$question->survey_questions_option:'';
                            $question_answer_data['survey_question_answer']=isset($all_survey_question_answer['survey_question_answer'][$question_answer_data['answer_question_id']][$question_answer_data['answer_option_id']])&&!empty($all_survey_question_answer['survey_question_answer'][$question_answer_data['answer_question_id']][$question_answer_data['answer_option_id']])?$all_survey_question_answer['survey_question_answer'][$question_answer_data['answer_question_id']][$question_answer_data['answer_option_id']]:'';


                            #Existence Check Answer IN DB
                            if(!empty($question_answer_data['survey_question_answer'])){
                                $check_answer_id = MasjidSurveyQuestionAnswer::where(function ($q) use($question_answer_data){
                                   $q->where('answer_masjid_profile_id',$question_answer_data['answer_masjid_profile_id']);
                                   $q->where('answer_question_id',$question_answer_data['answer_question_id']);
                                   $q->where('answer_option_id',$question_answer_data['answer_option_id']);
                                })->first();

                                if(isset($check_answer_id->id)){
                                    MasjidSurveyQuestionAnswer::where('id',$check_answer_id->id)->update($question_answer_data);
                                    $question_answer_data['question_answer_id'] = $check_answer_id->id;
                                    System::EventLogWrite('Update QuestionAnswer By:'.\Auth::user()->id.'|Role:'.\Auth::user()->user_type,json_encode($question_answer_data));
                                }else{
                                    MasjidSurveyQuestionAnswer::insert($question_answer_data);
                                    System::EventLogWrite('Update QuestionAnswer By:'.\Auth::user()->id.'|Role:'.\Auth::user()->user_type,json_encode($question_answer_data));
                                }
                            }
                        #Answer With Plain With Multiple
                        }elseif(isset($question->survey_questions_option_type) && ($question->survey_questions_option_type=='multiple')){



                            $question_answer_data['answer_masjid_profile_id']=isset($masjid_info->id)&&!empty($masjid_info->id)?$masjid_info->id:'';
                            $question_answer_data['answer_masjid_reg_no']=isset($masjid_info->masjid_registration_no)&&!empty($masjid_info->masjid_registration_no)?$masjid_info->masjid_registration_no:'';


                            $question_answer_data['answer_question_id']=isset($question->survey_questions_id)&&!empty($question->survey_questions_id)?$question->survey_questions_id:'';
                            $question_answer_data['answer_question_title']=isset($question->survey_questions_title)&&!empty($question->survey_questions_title)?$question->survey_questions_title:'';
                            $question_answer_data['answer_questions_type']=isset($question->survey_questions_type)&&!empty($question->survey_questions_type)?$question->survey_questions_type:'';
                            $question_answer_data['answer_option_id']=isset($question->question_option_id)&&!empty($question->question_option_id)?$question->question_option_id:'';
                            $question_answer_data['answer_option_name']=isset($question->survey_questions_option)&&!empty($question->survey_questions_option)?$question->survey_questions_option:'';
                            $question_answer_data['survey_question_answer']=isset($all_survey_question_answer['survey_question_answer'][$question_answer_data['answer_question_id']][$question_answer_data['answer_option_id']])&&!empty($all_survey_question_answer['survey_question_answer'][$question_answer_data['answer_question_id']][$question_answer_data['answer_option_id']])?$all_survey_question_answer['survey_question_answer'][$question_answer_data['answer_question_id']][$question_answer_data['answer_option_id']]:'';


                                $check_answer_id = MasjidSurveyQuestionAnswer::where(function ($q) use($question_answer_data){
                                   $q->where('answer_masjid_profile_id',$question_answer_data['answer_masjid_profile_id']);
                                   $q->where('answer_question_id',$question_answer_data['answer_question_id']);
                                   $q->where('answer_option_id',$question_answer_data['answer_option_id']);
                                })->first();

                                if(isset($check_answer_id->id)){

                                    if(!empty($question_answer_data['survey_question_answer'])){
                                        MasjidSurveyQuestionAnswer::where('id',$check_answer_id->id)->update($question_answer_data);
                                        $question_answer_data['question_answer_id'] = $check_answer_id->id;
                                        System::EventLogWrite('Update QuestionAnswer By:'.\Auth::user()->id.'|Role:'.\Auth::user()->user_type,json_encode($question_answer_data));
                                    }else{
                                        MasjidSurveyQuestionAnswer::where('id',$check_answer_id->id)->delete();
                                        $question_answer_data['question_answer_id'] = $check_answer_id->id;
                                        System::EventLogWrite('Delete QuestionAnswer By:'.\Auth::user()->id.'|Role:'.\Auth::user()->user_type,json_encode($question_answer_data));
                                    }


                                }else{

                                    if(!empty($question_answer_data['survey_question_answer'])){
                                        MasjidSurveyQuestionAnswer::insert($question_answer_data);
                                        System::EventLogWrite('Insert QuestionAnswer By:'.\Auth::user()->id.'|Role:'.\Auth::user()->user_type,json_encode($question_answer_data));
                                    }
                                }


                        }else{

                            #Answer With Plain With Option && Plain Text
                            #Answer Option with Plain Text
                            if(isset($question->option_value_type) && ($question->option_value_type=='plain')&& ($question->is_others!=1)){

                                $question_answer_data['answer_masjid_profile_id']=isset($masjid_info->id)&&!empty($masjid_info->id)?$masjid_info->id:'';
                                $question_answer_data['answer_masjid_reg_no']=isset($masjid_info->masjid_registration_no)&&!empty($masjid_info->masjid_registration_no)?$masjid_info->masjid_registration_no:'';


                                $question_answer_data['answer_question_id']=isset($question->survey_questions_id)&&!empty($question->survey_questions_id)?$question->survey_questions_id:'';
                                $question_answer_data['answer_question_title']=isset($question->survey_questions_title)&&!empty($question->survey_questions_title)?$question->survey_questions_title:'';
                                $question_answer_data['answer_questions_type']=isset($question->survey_questions_type)&&!empty($question->survey_questions_type)?$question->survey_questions_type:'';

                                $question_answer_data['answer_option_id']=isset($question->question_option_id)&&!empty($question->question_option_id)?$question->question_option_id:'';
                                $question_answer_data['answer_option_name']=isset($question->survey_questions_option)&&!empty($question->survey_questions_option)?$question->survey_questions_option:'';
                                $question_answer_data['survey_question_answer']=isset($all_survey_question_answer['survey_question_answer'][$question_answer_data['answer_question_id']][$question_answer_data['answer_option_id']])&&!empty($all_survey_question_answer['survey_question_answer'][$question_answer_data['answer_question_id']][$question_answer_data['answer_option_id']])?$all_survey_question_answer['survey_question_answer'][$question_answer_data['answer_question_id']][$question_answer_data['answer_option_id']]:'';


                                #Existence Check Answer IN DB
                                if(!empty($question_answer_data['survey_question_answer'])){
                                    $check_answer_id = MasjidSurveyQuestionAnswer::where(function ($q) use($question_answer_data){
                                        $q->where('answer_masjid_profile_id',$question_answer_data['answer_masjid_profile_id']);
                                        $q->where('answer_question_id',$question_answer_data['answer_question_id']);
                                        $q->where('answer_option_id',$question_answer_data['answer_option_id']);
                                    })->first();

                                    if(isset($check_answer_id->id)){
                                        MasjidSurveyQuestionAnswer::where('id',$check_answer_id->id)->update($question_answer_data);
                                        $question_answer_data['question_answer_id'] = $check_answer_id->id;
                                        System::EventLogWrite('Update QuestionAnswer By:'.\Auth::user()->id.'|Role:'.\Auth::user()->user_type,json_encode($question_answer_data));
                                    }else{
                                        MasjidSurveyQuestionAnswer::insert($question_answer_data);
                                        System::EventLogWrite('Inser QuestionAnswer By:'.\Auth::user()->id.'|Role:'.\Auth::user()->user_type,json_encode($question_answer_data));
                                    }
                                }



                            }else{
                                #Answer Option with Only Selected Option

                                $question_key = 'survey_question_answer_with_option_'.$question->survey_questions_id;
                                $question_option_input = isset($all_survey_question_answer[$question_key])?$all_survey_question_answer[$question_key]:'';
                                $temp = explode('_', $question_option_input);
                                $option_key = end($temp);



                                if($option_key==$question->question_option_id){

                                    $question_answer_data['answer_masjid_profile_id']=isset($masjid_info->id)&&!empty($masjid_info->id)?$masjid_info->id:'';
                                    $question_answer_data['answer_masjid_reg_no']=isset($masjid_info->masjid_registration_no)&&!empty($masjid_info->masjid_registration_no)?$masjid_info->masjid_registration_no:'';

                                    $question_answer_data['answer_question_id']=isset($question->survey_questions_id)&&!empty($question->survey_questions_id)?$question->survey_questions_id:'';
                                    $question_answer_data['answer_question_title']=isset($question->survey_questions_title)&&!empty($question->survey_questions_title)?$question->survey_questions_title:'';
                                    $question_answer_data['answer_questions_type']=isset($question->survey_questions_type)&&!empty($question->survey_questions_type)?$question->survey_questions_type:'';
                                    $question_answer_data['answer_option_id']=isset($question->question_option_id)&&!empty($question->question_option_id)?$question->question_option_id:'';
                                    $question_answer_data['answer_option_name']=isset($question->survey_questions_option)&&!empty($question->survey_questions_option)?$question->survey_questions_option:'';


                                    #Check Answer is others or not
                                    if($question->is_others==1){
                                        $question_answer_data['survey_question_answer']=isset($all_survey_question_answer['survey_question_answer'][$question_answer_data['answer_question_id']][$question_answer_data['answer_option_id']])&&!empty($all_survey_question_answer['survey_question_answer'][$question_answer_data['answer_question_id']][$question_answer_data['answer_option_id']])?$all_survey_question_answer['survey_question_answer'][$question_answer_data['answer_question_id']][$question_answer_data['answer_option_id']]:'';
                                    }else{
                                        $question_answer_data['survey_question_answer'] = isset($temp[0]) ? $temp[0] : '';
                                    }

                                    #Existence Check Answer IN DB
                                    if(!empty($question_answer_data['survey_question_answer'])){

                                        $check_answer_id = MasjidSurveyQuestionAnswer::where(function ($q) use($question_answer_data){
                                            $q->where('answer_masjid_profile_id',$question_answer_data['answer_masjid_profile_id']);
                                            $q->where('answer_question_id',$question_answer_data['answer_question_id']);
                                        })->get()->last();

                                        if(isset($check_answer_id->id)){
                                            MasjidSurveyQuestionAnswer::where('id',$check_answer_id->id)->update($question_answer_data);
                                            $question_answer_data['question_answer_id'] = $check_answer_id->id;
                                            System::EventLogWrite('Update QuestionAnswer By:'.\Auth::user()->id.'|Role:'.\Auth::user()->user_type,json_encode($question_answer_data));
                                        }else{
                                            MasjidSurveyQuestionAnswer::insert($question_answer_data);
                                            System::EventLogWrite('Insert QuestionAnswer By:'.\Auth::user()->id.'|Role:'.\Auth::user()->user_type,json_encode($question_answer_data));
                                        }
                                    }

                                }
                            }

                        }
                        if(count($question_answer_data)>=3){
                            $all_question_answer[]=$question_answer_data;

                        }

                    }
                }
                \DB::commit();

            }

            return $all_question_answer;

        }catch (\Exception $e) {
            \DB::rollback();
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return $message;
        }
    }
}



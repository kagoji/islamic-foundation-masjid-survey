<?php

namespace App\Model;

use App\System;
use Illuminate\Support\Facades\DB;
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
                $ans_data=[];
                foreach($question_set as $key => $question){
                    $option=[];
                    $answer=[];
                        $answered_option_id = \App\System::MultiArraySerach($question->question_option_id,'answer_option_id',$answer_list);
                    if($key==0){
                        $q_data['survey_questions_id']=$question->survey_questions_id;
                        $q_data['survey_questions_title']=$question->survey_questions_title;
                        $q_data['survey_questions_type']=$question->survey_questions_type;
                        $q_data['survey_questions_option_type']=$question->survey_questions_option_type;
                    }

                    if(($answered_option_id!=-1)&&isset($answer_list[$answered_option_id]['survey_question_answer'])){
                        #GetAnswer
                        $answer['answer_option_id'] =($answered_option_id!=-1)&&isset($answer_list[$answered_option_id]['answer_option_id'])?$answer_list[$answered_option_id]['answer_option_id']:'';
                        $answer['answer_option_name'] =($answered_option_id!=-1)&&isset($answer_list[$answered_option_id]['answer_option_name'])?$answer_list[$answered_option_id]['answer_option_name']:'';
                        $answer['survey_question_answer'] =($answered_option_id!=-1)&&isset($answer_list[$answered_option_id]['survey_question_answer'])?$answer_list[$answered_option_id]['survey_question_answer']:'';
                        $ans_data[]=$answer;
                    }
                     
                    $option['question_option_id']=$question->question_option_id;
                    $option['option_value_type']=$question->option_value_type;
                    $option['questions_option']=$question->survey_questions_option;
                    $option['is_others']=$question->is_others;
                    $option_data[]= $option;
                    
                  
                    
                }

                $q_data['survey_option'] = $option_data;
                $q_data['survey_answer']= $ans_data;
                $collection_question_answer[]=$q_data;
            }

        }
        return $collection_question_answer;
    }

    /**
     * Get Masjid Survey Question
     * @return [array]
     */


    public static function masjidQuestionAnswerInsert($masjid_question_type,$masjid_question_answer,$masjid_info){
        try{

            $all_question_answer =[];
            

            if(isset($masjid_question_answer) && count($masjid_question_answer)>0){
                DB::beginTransaction();
                foreach($masjid_question_answer as $node => $question_answer){
                    
                    foreach($question_answer['answer'] as $key => $answer){

                        $answer_data=[]; 
                        
                        
                        #Answer With Plain With Only Plain Text
                        $answer_data['answer_masjid_profile_id']=isset($masjid_info->id)&&!empty($masjid_info->id)?$masjid_info->id:'';
                        $answer_data['answer_masjid_reg_no']=isset($masjid_info->masjid_registration_no)&&!empty($masjid_info->masjid_registration_no)?$masjid_info->masjid_registration_no:'';


                        $answer_data['answer_question_id']=isset($question_answer['survey_questions_id'])&&!empty($question_answer['survey_questions_id'])?$question_answer['survey_questions_id']:'';
                        $answer_data['answer_question_title']=isset($question_answer['survey_questions_title'])&&!empty($question_answer['survey_questions_title'])?$question_answer['survey_questions_title']:'';
                        $answer_data['answer_questions_type']=isset($masjid_question_type)&&!empty($masjid_question_type)?$masjid_question_type:'';
                        $answer_data['answer_option_id']=isset($answer['question_option_id'])&&!empty($answer['question_option_id'])?$answer['question_option_id']:'';
                        $answer_data['answer_option_name']=isset($answer['survey_questions_option'])&&!empty($answer['survey_questions_option'])?$answer['survey_questions_option']:'';
                        $answer_data['survey_question_answer']=isset($answer['survey_question_answer'])&&!empty($answer['survey_question_answer'])?$answer['survey_question_answer']:'';

                            
                        if(isset($question_answer['survey_questions_option_type']) && ($question_answer['survey_questions_option_type']=='plaintext')){     
                            
                            #Existence Check Answer IN DB
                            if(!empty($answer_data['survey_question_answer'])){
                                $check_answer_id = MasjidSurveyQuestionAnswer::where(function ($q) use($answer_data){
                                   $q->where('answer_masjid_profile_id',$answer_data['answer_masjid_profile_id']);
                                   $q->where('answer_question_id',$answer_data['answer_question_id']);
                                   $q->where('answer_option_id',$answer_data['answer_option_id']);
                                })->first();
                                //dd($answer_data['survey_question_answer']);

                                if(isset($check_answer_id->id)){
                                    
                                    MasjidSurveyQuestionAnswer::where('id',$check_answer_id->id)->update($answer_data);
                                    $answer_data['question_answer_id'] = $check_answer_id->id;
                                    System::EventLogWrite('Update QuestionAnswer',json_encode($answer_data));
                                }else{
                                    
                                    MasjidSurveyQuestionAnswer::insert($answer_data);
                                    System::EventLogWrite('Insert QuestionAnswer',json_encode($answer_data));
                                }

                                #Masjid Name
                                if($answer_data['answer_question_title']=='মসজিদের নাম (ইংরেজি)'){
                                    $update_data['masjid_name'] = $answer_data['survey_question_answer'];
                                    $update_majid_profile = MasjidProfile::where('id', $masjid_info->id)->update($update_data);
                                    System::EventLogWrite('Update Masjid Profile :', json_encode($update_data));
                                }
                                if($answer_data['answer_question_title']=='মসজিদের নাম (বাংলা)'){
                                    $update_data['masjid_name'] = $answer_data['survey_question_answer'];
                                    $update_majid_profile = MasjidProfile::where('id', $masjid_info->id)->update($update_data);
                                    System::EventLogWrite('Update Masjid Profile :', json_encode($update_data));
                                }

                            }

                            
                        #Answer With Plain With Multiple
                        }elseif(isset($question_answer['survey_questions_option_type']) && ( $question_answer['survey_questions_option_type']=='multiple') ){
                            
                            $check_answer_id = MasjidSurveyQuestionAnswer::where(function ($q) use($answer_data){
                                $q->where('answer_masjid_profile_id',$answer_data['answer_masjid_profile_id']);
                                $q->where('answer_question_id',$answer_data['answer_question_id']);
                                $q->where('answer_option_id',$answer_data['answer_option_id']);
                             })->first();

                             if(isset($check_answer_id->id)){

                                 if(!empty($answer_data['survey_question_answer'])){
                                     MasjidSurveyQuestionAnswer::where('id',$check_answer_id->id)->update($answer_data);
                                     $answer_data['question_answer_id'] = $check_answer_id->id;
                                     System::EventLogWrite('Update QuestionAnswer',json_encode($answer_data));
                                 }else{
                                     MasjidSurveyQuestionAnswer::where('id',$check_answer_id->id)->delete();
                                     $answer_data['question_answer_id'] = $check_answer_id->id;
                                     System::EventLogWrite('Delete QuestionAnswer',json_encode($answer_data));
                                 }


                             }else{

                                 if(!empty($answer_data['survey_question_answer'])){
                                     MasjidSurveyQuestionAnswer::insert($answer_data);
                                     System::EventLogWrite('Insert QuestionAnswer By',json_encode($answer_data));
                                 }
                             }

                        }else{
                         
                            #Answer With Plain With Option && Plain Text
                            #Answer Option with Plain Text
                            if(isset($answer['option_value_type']) && ($answer['option_value_type']=='plain')&& (isset($answer['is_others']) && ($answer['is_others']==0) )){


                                #Existence Check Answer IN DB
                                if(!empty($answer_data['survey_question_answer'])){
                                    $check_answer_id = MasjidSurveyQuestionAnswer::where(function ($q) use($answer_data){
                                        $q->where('answer_masjid_profile_id',$answer_data['answer_masjid_profile_id']);
                                        $q->where('answer_question_id',$answer_data['answer_question_id']);
                                        $q->where('answer_option_id',$answer_data['answer_option_id']);
                                    })->first();

                                    if(isset($check_answer_id->id)){
                                        MasjidSurveyQuestionAnswer::where('id',$check_answer_id->id)->update($answer_data);
                                        $answer_data['question_answer_id'] = $check_answer_id->id;
                                        System::EventLogWrite('Update QuestionAnswer',json_encode($answer_data));
                                    }else{
                                        MasjidSurveyQuestionAnswer::insert($answer_data);
                                        System::EventLogWrite('Inser QuestionAnswer ',json_encode($answer_data));
                                    }
                                }



                            }else{
                                #Answer Option with Only Selected Option

                                #Existence Check Answer IN DB
                                if(!empty($answer_data['survey_question_answer'])){

                                    $check_answer_id = MasjidSurveyQuestionAnswer::where(function ($q) use($answer_data){
                                        $q->where('answer_masjid_profile_id',$answer_data['answer_masjid_profile_id']);
                                        $q->where('answer_question_id',$answer_data['answer_question_id']);
                                    })->get()->last();

                                    if(isset($check_answer_id->id)){
                                        MasjidSurveyQuestionAnswer::where('id',$check_answer_id->id)->update($answer_data);
                                        $answer_data['question_answer_id'] = $check_answer_id->id;
                                        System::EventLogWrite('Update QuestionAnswer',json_encode($answer_data));
                                    }else{
                                        MasjidSurveyQuestionAnswer::insert($answer_data);
                                        System::EventLogWrite('Insert QuestionAnswer',json_encode($answer_data));
                                    }
                                }

                                
                            }

                        }
                        if(count($answer_data)>3){
                            $all_question_answer[]=$answer_data;

                        }

                    }
                }
                DB::commit();
            }

            return $all_question_answer;

        }catch (\Exception $e) {
            DB::rollback();
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return $message;
        }
    }

    /**
    * Masjid BasicLocationUpdate
    *
    * @param string $img_location, $slug, $img_ext
    * @return user profile image.
    */
    public static function masjidBasicLocationUpdate($masjid_info){
        try{
        
            #UnionUpdate
            $masjid_question_answer = new MasjidSurveyQuestionAnswer (); 
            $masjid_question_answer->answer_masjid_profile_id=$masjid_info->id;
            $masjid_question_answer->answer_masjid_reg_no=$masjid_info->masjid_registration_no;
            $masjid_question_answer->answer_question_id=2;
            $masjid_question_answer->answer_question_title="মসজিদের ঠিকানা";
            $masjid_question_answer->answer_questions_type="masjid_profile";
            $masjid_question_answer->answer_option_id=4;
            $masjid_question_answer->answer_option_name="ইউনিয়ন/ওয়ার্ডঃ";
            $masjid_question_answer->survey_question_answer=$masjid_info->masjid_union_name;
            $masjid_question_answer->save();


            #UpazilaUpdate
            $masjid_question_answer = new MasjidSurveyQuestionAnswer (); 
            $masjid_question_answer->answer_masjid_profile_id=$masjid_info->id;
            $masjid_question_answer->answer_masjid_reg_no=$masjid_info->masjid_registration_no;
            $masjid_question_answer->answer_question_id=2;
            $masjid_question_answer->answer_question_title="মসজিদের ঠিকানা";
            $masjid_question_answer->answer_questions_type="masjid_profile";
            $masjid_question_answer->answer_option_id=5;
            $masjid_question_answer->answer_option_name="উপজেলাঃ";
            $masjid_question_answer->survey_question_answer=$masjid_info->masjid_upazila_name;
            $masjid_question_answer->save();

            #UDistrictUpdate
            $masjid_question_answer = new MasjidSurveyQuestionAnswer (); 
            $masjid_question_answer->answer_masjid_profile_id=$masjid_info->id;
            $masjid_question_answer->answer_masjid_reg_no=$masjid_info->masjid_registration_no;
            $masjid_question_answer->answer_question_id=2;
            $masjid_question_answer->answer_question_title="মসজিদের ঠিকানা";
            $masjid_question_answer->answer_questions_type="masjid_profile";
            $masjid_question_answer->answer_option_id=6;
            $masjid_question_answer->answer_option_name="জেলাঃ";
            $masjid_question_answer->survey_question_answer=$masjid_info->masjid_district_name;
            $masjid_question_answer->save();

            System::EventLogWrite('Masjid Basic Location Add in Answer',json_encode($masjid_question_answer));


        }catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return $message;
        }
    }
}

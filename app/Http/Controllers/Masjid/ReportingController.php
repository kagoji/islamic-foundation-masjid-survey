<?php

namespace App\Http\Controllers\Masjid;

use App\Exports\MasjidQuestionAnswerExport;
use App\Http\Controllers\Controller;
use App\Model\MasjidProfile;
use App\Model\MasjidSurveyQuestion;
use App\Model\MasjidSurveyQuestionAnswer;
use App\System;
use App\Traits\HasRoleAndPermission;
use App\User;
use PDF;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MasjidExport;
use App\Model\District;
use App\Model\Division;

class ReportingController extends Controller
{
    use HasRoleAndPermission;

    /**
     * Class constructor.
     * get current route name for page title
     *
     * @param Request $request ;
     */
    public function __construct(Request $request)
    {
        $this->page_title = $request->route()->getName();
        $description = \Request::route()->getAction();
        $this->page_desc = isset($description['desc']) ? $description['desc'] : $this->page_title;
        \App\System::AccessLogWrite();
    }

    /**
     * Masjid Excel Download
     * @return
     */
    public function masjidRegistrationListExcelExport()
    {
        try{

            $getPrefix= Request()->route()->getPrefix();
            $prefix = !empty($getPrefix)? $getPrefix : \Auth::user()->user_type;

            if (isset($_REQUEST['surveyor']) || isset($_REQUEST['district']) || isset($_REQUEST['upazila'])) {

                $all_masjid_list = MasjidProfile::where(function ($query) {

                    if (isset($_REQUEST['surveyor']) && !empty($_REQUEST['surveyor']) && $_REQUEST['surveyor'] != 'all') {
                        $query->where(function ($q) {
                            $q->where('profile_created_by', $_REQUEST['surveyor']);
                        });
                    }
                    if (isset($_REQUEST['district']) && !empty($_REQUEST['district'])) {

                        $query->where(function ($q) {
                            $q->where('masjid_district_id', $_REQUEST['district']);
                        });
                    }

                    if (isset($_REQUEST['upazila']) && !empty($_REQUEST['upazila']) ) {
                        $query->where(function ($q) {
                            $q->where('masjid_upazila_id', $_REQUEST['upazila']);
                        });
                    }
                })
                    ->whereNotNull('profile_created_by')->where('masjid_status', 1)
                    ->orderBy('updated_at', 'DESC')
                    ->get();

            }else{
                $all_masjid_list = MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status', 1)->orderBy('updated_at', 'DESC')->get();
            }

            $filename = 'masjid-list-'.time();
            return Excel::download(new MasjidExport($all_masjid_list), $filename.'.xlsx');

        }catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect(Request()->route()->getPrefix() . '/dashboard')->with('errormessage', $e->getMessage());
        }
    }

    /**
     * Masjid Question Report Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function masjidQuestionReportPage(Request $request)
    {
        try {

            $getPrefix= Request()->route()->getPrefix();
            $prefix = !empty($getPrefix)? $getPrefix : \Auth::user()->user_type;

            if (isset($_REQUEST['search_question_id']) && !empty($_REQUEST['search_question_id'])) {

                $result_data=[];
                foreach($_REQUEST['search_question_id'] as $key => $search_question_id){

                    $question_info = MasjidSurveyQuestion::where('masjid_survey_questions.survey_questions_option_type', 'plaintext')
                    ->where('masjid_survey_questions.id', $search_question_id)->where('masjid_survey_questions_status',1)->first();

                    if(!isset($question_info->id))
                        throw new \Exception('Invalid Question');

                        $result_data[$key] = MasjidSurveyQuestionAnswer::where(function ($query) use($search_question_id) {

                            $query->where(function ($q) use($search_question_id) {
                                $q->where('masjid_survey_question_answers.answer_question_id',$search_question_id);
                            });

                            if (isset($_GET['division']) && $_GET['division'] != 0) {
                                $query->where(function ($q) {
                                    $q->where('masjid_profiles.masjid_division_id', '=',$_GET['division']);
                                });
                            }
                            if (isset($_GET['district']) && $_GET['district'] != 0) {
                                $query->where(function ($q) {

                                    $q->where('masjid_profiles.masjid_district_id','=', $_GET['district']);
                                });
                            }
                            if (isset($_GET['upazila']) && $_GET['upazila'] !=0) {
                                $query->where(function ($q) {
                                    $q->where('masjid_profiles.masjid_upazila_id', '=',$_GET['upazila']);
                                });
                            }
                            if (isset($_GET['union']) && $_GET['union'] != 0) {
                                $query->where(function ($q) {
                                    $q->where('masjid_profiles.masjid_union_id', '=',$_GET['union']);
                                });
                            }
                        })
                        ->join('masjid_profiles','masjid_survey_question_answers.answer_masjid_profile_id','=','masjid_profiles.id')
                        ->select('masjid_profiles.*','masjid_survey_question_answers.*')
                        ->get()->toArray();



                     #Working
                    /*$result_data[$key] = MasjidSurveyQuestionAnswer::where('masjid_survey_question_answers.answer_question_id',$search_question_id)
                    ->join('masjid_profiles','masjid_survey_question_answers.answer_masjid_profile_id','=','masjid_profiles.id')
                    ->select('masjid_profiles.*','masjid_survey_question_answers.*')
                    ->get()->toArray();*/

                    #CheckingBigArrayKey
                    $big=0;
                    $max[]=count($result_data[$key]);

                    if($key !=0 && ($max[$key]>$max[$key-1]))
                        $big=$key;


                }

                #RemoveBigArrayKey
                //print_r($result_data);
               // echo "DDDD".$big;
                unset($max[$big]);
                //print_r($max);

                #MergeAllKey
                $embeded = [];
                foreach($result_data[$big] as $key => $masjid){

                    //$embeded[$key]['id'] = $masjid['answer_masjid_profile_id'];
                    $embeded[$key]['মসজিদের রেজিস্ট্রেশন নম্বর'] = $masjid['masjid_registration_no'];
                    $embeded[$key]['বিভাগ'] = $masjid['masjid_division_name'];
                    $embeded[$key]['জেলা'] = $masjid['masjid_district_name'];
                    $embeded[$key]['উপজেলা'] = $masjid['masjid_upazila_name'];
                    $embeded[$key]['ইউনিয়ন'] = $masjid['masjid_union_name'];
                    $embeded[$key]['মসজিদের নাম'] = $masjid['masjid_name'];
                    $embeded[$key][$masjid['answer_question_title']] = $masjid['survey_question_answer'];
                    foreach($max as $node => $list){

                        $exits = \App\System::MultiArraySerach($masjid['masjid_registration_no'],'masjid_registration_no',$result_data[$node]);
                        if($exits!=-1){
                            if(isset($result_data[$node][$exits]['answer_question_title']))
                                $embeded[$key][$result_data[$node][$exits]['answer_question_title']] = $result_data[$node][$exits]['survey_question_answer'];
                        }else{
                            if(isset($result_data[$node][0]['answer_question_title']))
                                $embeded[$key][$result_data[$node][0]['answer_question_title']] = null;
                        }
                    }
                }


                $data['all_masjid_list'] = $embeded;

            }

            #OnlyQuestionList
            $question_list = MasjidSurveyQuestion::where('masjid_survey_questions.survey_questions_option_type', 'plaintext')
                ->join('masjid_survey_question_options', 'masjid_survey_questions.id', '=', 'masjid_survey_question_options.survey_questions_id')
                ->where(function ($query) {
                    $query->where('masjid_survey_question_options.survey_questions_option', '=', 'plaintext');
                })
                ->groupBy('masjid_survey_questions.id')
                ->select('masjid_survey_questions.*')->get();


            $getPrefix = Request()->route()->getPrefix();
            $prefix = !empty($getPrefix) ? $getPrefix : \Auth::check() ? \Auth::user()->user_type : '';

            $data['prefix'] = $prefix;
            $data['page_title'] = $this->page_title;
            $data['question_list'] = $question_list;
            $data['all_divisions'] = Division::all();
            $data['all_districts'] = District::all();

            return view('reports.question-report', $data);

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            //echo $message;
            return redirect(Request()->route()->getPrefix() . '/masjid/question/survey-reports')->with('errormessage', $e->getMessage());
        }

    }

    /**
     * Masjid Question Answer Excel Download
     * @return
     */
    public function masjidQuestionAnswerExcelExport()
    {
        try{

            $getPrefix= Request()->route()->getPrefix();
            $prefix = !empty($getPrefix)? $getPrefix : \Auth::user()->user_type;


            /*if (isset($_REQUEST['search_question_id']) && !empty($_REQUEST['search_question_id'])) {

                $question_info = MasjidSurveyQuestion::where('masjid_survey_questions.survey_questions_option_type', 'plaintext')
                    ->where('masjid_survey_questions.id', $_REQUEST['search_question_id'])->where('masjid_survey_questions_status',1)->first();

                if(!isset($question_info->id))
                    throw new \Exception('Invalid Question');

                $all_masjid_list = MasjidSurveyQuestionAnswer::where('masjid_survey_question_answers.answer_question_id',$_REQUEST['search_question_id'])
                    ->join('masjid_profiles','masjid_survey_question_answers.answer_masjid_profile_id','=','masjid_profiles.id')
                    ->select('masjid_profiles.*','masjid_survey_question_answers.*')
                    ->get();

                $data['all_masjid_list'] = $all_masjid_list;

                $filename = 'masjid-question-answer-'.time();
                return Excel::download(new MasjidQuestionAnswerExport($all_masjid_list), $filename.'.xlsx');

            }else return redirect(Request()->route()->getPrefix() . '/masjid/question/survey-reports')->with('errormessage', 'No data available');*/

            if (isset($_REQUEST['search_question_id']) && !empty($_REQUEST['search_question_id'])) {

                $result_data=[];
                foreach($_REQUEST['search_question_id'] as $key => $search_question_id){

                    $question_info = MasjidSurveyQuestion::where('masjid_survey_questions.survey_questions_option_type', 'plaintext')
                    ->where('masjid_survey_questions.id', $search_question_id)->where('masjid_survey_questions_status',1)->first();

                    if(!isset($question_info->id))
                        throw new \Exception('Invalid Question');

                        $result_data[$key] = MasjidSurveyQuestionAnswer::where(function ($query) use($search_question_id) {

                            $query->where(function ($q) use($search_question_id) {
                                $q->where('masjid_survey_question_answers.answer_question_id',$search_question_id);
                            });

                            if (isset($_GET['division']) && $_GET['division'] != 0) {
                                $query->where(function ($q) {
                                    $q->where('masjid_profiles.masjid_division_id', '=',$_GET['division']);
                                });
                            }
                            if (isset($_GET['district']) && $_GET['district'] != 0) {
                                $query->where(function ($q) {

                                    $q->where('masjid_profiles.masjid_district_id','=', $_GET['district']);
                                });
                            }
                            if (isset($_GET['upazila']) && $_GET['upazila'] !=0) {
                                $query->where(function ($q) {
                                    $q->where('masjid_profiles.masjid_upazila_id', '=',$_GET['upazila']);
                                });
                            }
                            if (isset($_GET['union']) && $_GET['union'] != 0) {
                                $query->where(function ($q) {
                                    $q->where('masjid_profiles.masjid_union_id', '=',$_GET['union']);
                                });
                            }
                        })
                        ->join('masjid_profiles','masjid_survey_question_answers.answer_masjid_profile_id','=','masjid_profiles.id')
                        ->select('masjid_profiles.*','masjid_survey_question_answers.*')
                        ->get()->toArray();



                     #Working
                    /*$result_data[$key] = MasjidSurveyQuestionAnswer::where('masjid_survey_question_answers.answer_question_id',$search_question_id)
                    ->join('masjid_profiles','masjid_survey_question_answers.answer_masjid_profile_id','=','masjid_profiles.id')
                    ->select('masjid_profiles.*','masjid_survey_question_answers.*')
                    ->get()->toArray();*/

                    #CheckingBigArrayKey
                    $big=0;
                    $max[]=count($result_data[$key]);

                    if($key !=0 && ($max[$key]>$max[$key-1]))
                        $big=$key;


                }

                #RemoveBigArrayKey
                //print_r($result_data);
               // echo "DDDD".$big;
                unset($max[$big]);
                //print_r($max);

                #MergeAllKey
                $embeded = [];
                foreach($result_data[$big] as $key => $masjid){

                    //$embeded[$key]['id'] = $masjid['answer_masjid_profile_id'];
                    $embeded[$key]['মসজিদের রেজিস্ট্রেশন নম্বর'] = $masjid['masjid_registration_no'];
                    $embeded[$key]['বিভাগ'] = $masjid['masjid_division_name'];
                    $embeded[$key]['জেলা'] = $masjid['masjid_district_name'];
                    $embeded[$key]['উপজেলা'] = $masjid['masjid_upazila_name'];
                    $embeded[$key]['ইউনিয়ন'] = $masjid['masjid_union_name'];
                    $embeded[$key]['মসজিদের নাম'] = $masjid['masjid_name'];
                    $embeded[$key][$masjid['answer_question_title']] = $masjid['survey_question_answer'];
                    foreach($max as $node => $list){

                        $exits = \App\System::MultiArraySerach($masjid['masjid_registration_no'],'masjid_registration_no',$result_data[$node]);
                        if($exits!=-1){
                            if(isset($result_data[$node][$exits]['answer_question_title']))
                                $embeded[$key][$result_data[$node][$exits]['answer_question_title']] = $result_data[$node][$exits]['survey_question_answer'];
                        }else{
                            if(isset($result_data[$node][0]['answer_question_title']))
                                $embeded[$key][$result_data[$node][0]['answer_question_title']] = null;
                        }
                    }
                }


                $data['all_masjid_list'] = $embeded;

                $filename = 'masjid-question-answer-'.time();
                return Excel::download(new MasjidQuestionAnswerExport($embeded), $filename.'.xlsx');

            }


        }catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            echo $message;
            System::ErrorLogWrite($message);
           // return redirect(Request()->route()->getPrefix() . '/masjid/question/survey-reports')->with('errormessage', $e->getMessage());
        }
    }







    /**
     * questionOptionDetails
     * @return
     */
    public function questionOptionDetails($answer_question_id, $answer_option_id)
    {
        try{

            $getPrefix= Request()->route()->getPrefix();
            $prefix = !empty($getPrefix)? $getPrefix : \Auth::user()->user_type;


            if (!empty($answer_question_id) && !empty($answer_option_id)) {

                $question_info = MasjidSurveyQuestion::where('masjid_survey_questions.id', $answer_question_id)
                    // ->where('masjid_survey_questions.survey_questions_option_type', 'plaintext')
                    ->join('masjid_survey_question_options', 'masjid_survey_questions.id', '=', 'masjid_survey_question_options.survey_questions_id')
                    ->where('masjid_survey_question_options.id', $answer_option_id)
                    ->first();

                if(!isset($question_info->id))
                    throw new \Exception('Invalid Question');

                $all_masjid_list = MasjidSurveyQuestionAnswer::where('masjid_survey_question_answers.answer_question_id',$answer_question_id)
                    ->where('masjid_survey_question_answers.answer_option_id',$answer_option_id)
                    ->join('masjid_profiles','masjid_survey_question_answers.answer_masjid_profile_id','=','masjid_profiles.id')
                    ->select('masjid_profiles.*','masjid_survey_question_answers.*')
                    ->get();

                $data['all_masjid_list'] = $all_masjid_list;
                $data['question_info'] = $question_info;
                $data['answer_question_id'] = $answer_question_id;
                $data['answer_option_id'] = $answer_option_id;

                $data['prefix'] = $prefix;
                $data['page_title'] = $this->page_title;

                return view('reports.option-wise-details', $data);

            }else return redirect(Request()->route()->getPrefix() . '/dashboard')->with('errormessage', "Invalid Question ID");


        }catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect(Request()->route()->getPrefix() . '/dashboard')->with('errormessage', $e->getMessage());
        }
    }


    /**
     * questionOptionDetailsPDF
     * @return
     */
    public function questionOptionDetailsPDF($answer_question_id, $answer_option_id)
    {
        try{

            $getPrefix= Request()->route()->getPrefix();
            $prefix = !empty($getPrefix)? $getPrefix : \Auth::user()->user_type;

            if (!empty($answer_question_id) && !empty($answer_option_id)) {

                $question_info = MasjidSurveyQuestion::where('masjid_survey_questions.id', $answer_question_id)
                    // ->where('masjid_survey_questions.survey_questions_option_type', 'plaintext')
                    ->join('masjid_survey_question_options', 'masjid_survey_questions.id', '=', 'masjid_survey_question_options.survey_questions_id')
                    ->where('masjid_survey_question_options.id', $answer_option_id)
                    ->first();

                if(!isset($question_info->id))
                    throw new \Exception('Invalid Question');

                $all_masjid_list = MasjidSurveyQuestionAnswer::where('masjid_survey_question_answers.answer_question_id',$answer_question_id)
                    ->where('masjid_survey_question_answers.answer_option_id',$answer_option_id)
                    ->join('masjid_profiles','masjid_survey_question_answers.answer_masjid_profile_id','=','masjid_profiles.id')
                    ->select('masjid_profiles.*','masjid_survey_question_answers.*')
                    ->get();

                $data['all_masjid_list'] = $all_masjid_list;
                $data['question_info'] = $question_info;

                $filename = 'option-wise-masjid-list-'.time();
                return Excel::download(new MasjidExport($all_masjid_list), $filename.'.xlsx');


            }else return redirect(Request()->route()->getPrefix() . '/dashboard')->with('errormessage', $e->getMessage());


        }catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect(Request()->route()->getPrefix() . '/dashboard')->with('errormessage', $e->getMessage());
        }
    }


    /**
     * singleMasjidInformationDetails
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function singleMasjidInformationDetails($encrypt_masjid_id)
    {
        try {
            $masjid_id = base64_decode($encrypt_masjid_id);

            $getPrefix = Request()->route()->getPrefix();
            $prefix = !empty($getPrefix) ? $getPrefix : \Auth::check() ? \Auth::user()->user_type : '';

            #Checking
            $masjid_info = MasjidProfile::where('id', $masjid_id)->where('masjid_status', 1)->first();
            if (!isset($masjid_info->id))
                throw new \Exception('Invalid Masjid Info');

            if (isset($masjid_info->id) && (!empty($masjid_info->profile_created_by) && \Auth::user()->user_type == 'survey-staff' && $masjid_info->profile_created_by != \Auth::user()->id))
                throw new \Exception('You are not entry this information');

            $masjid_code = str_split($masjid_info->masjid_registration_no);

            $survey_question_with_option = MasjidSurveyQuestion::where('masjid_survey_questions_status', 1)
                ->join('masjid_survey_question_options', 'masjid_survey_questions.id', '=', 'masjid_survey_question_options.survey_questions_id')
                ->select('masjid_survey_questions.*', 'masjid_survey_questions.id as question_id', 'masjid_survey_question_options.*', 'masjid_survey_question_options.id as question_option_id')
                ->orderBy('masjid_survey_questions.survey_questions_position','ASC')
                ->orderBy('masjid_survey_question_options.id','ASC')
                ->get();

            $question_collection = collect($survey_question_with_option)->groupBy('survey_questions_type');
            $masjid_profile_collection = collect($question_collection['masjid_profile'])->groupBy('survey_questions_id');
            if (isset($question_collection['masjid_staff']))
                $data['masjid_staff_collection'] = collect($question_collection['masjid_staff'])->groupBy('survey_questions_id');
            if (isset($question_collection['masjid_committee']))
                $data['masjid_committee_collection'] = collect($question_collection['masjid_committee'])->groupBy('survey_questions_id');

            if (isset($question_collection['masjid_imam']))
                $data['masjid_imam_collection'] = collect($question_collection['masjid_imam'])->groupBy('survey_questions_id');
            if (isset($question_collection['masjid_muazzin']))
                $data['masjid_muazzin_collection'] = collect($question_collection['masjid_muazzin'])->groupBy('survey_questions_id');
            if (isset($question_collection['masjid_khatib']))
                $data['masjid_khatib_collection'] = collect($question_collection['masjid_khatib'])->groupBy('survey_questions_id');

            #AllAbswered_question
            $masjid_profile_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_profile')->get()->toArray();
            $masjid_staff_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_staff')->get()->toArray();
            $masjid_committee_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_committee')->get()->toArray();
            $masjid_khatib_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_khatib')->get()->toArray();
            $masjid_imam_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_imam')->get()->toArray();
            $masjid_muazzin_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_muazzin')->get()->toArray();


            $data['prefix'] = $prefix;
            $data['masjid_info'] = $masjid_info;
            $data['masjid_code'] = $masjid_code;
            $data['encrypt_masjid_id'] = $encrypt_masjid_id;
            $data['page_title'] = $this->page_title;
            $data['question_collection'] = $question_collection;
            $data['masjid_profile_collection'] = $masjid_profile_collection;
            $data['masjid_profile_answer_list'] = $masjid_profile_answer_list;
            $data['masjid_staff_answer_list'] = $masjid_staff_answer_list;
            $data['masjid_committee_answer_list'] = $masjid_committee_answer_list;
            $data['masjid_khatib_answer_list'] = $masjid_khatib_answer_list;
            $data['masjid_imam_answer_list'] = $masjid_imam_answer_list;
            $data['masjid_muazzin_answer_list'] = $masjid_muazzin_answer_list;

            // return view('reports.masjid-details', $data);
            return view('reports.pdf.main-final', $data);

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect(Request()->route()->getPrefix() . '/masjid/registration/list')->with('errormessage', $e->getMessage());
        }
    }



    /**
     * singleMasjidInformationDetailsPDF
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function singleMasjidInformationDetailsPDF($encrypt_masjid_id)
    {
        try {
            $masjid_id = base64_decode($encrypt_masjid_id);

            $getPrefix = Request()->route()->getPrefix();
            $prefix = !empty($getPrefix) ? $getPrefix : \Auth::check() ? \Auth::user()->user_type : '';

            if(isset($masjid_id) && !empty($masjid_id)){

                #Checking
                $masjid_info = MasjidProfile::where('id', $masjid_id)->where('masjid_status', 1)->first();
                if (!isset($masjid_info->id))
                    throw new \Exception('Invalid Masjid Info');

                if (isset($masjid_info->id) && (!empty($masjid_info->profile_created_by) && \Auth::user()->user_type == 'survey-staff' && $masjid_info->profile_created_by != \Auth::user()->id))
                    throw new \Exception('You are not entry this information');

                $masjid_code = str_split($masjid_info->masjid_registration_no);

                $survey_question_with_option = MasjidSurveyQuestion::where('masjid_survey_questions_status', 1)
                    ->join('masjid_survey_question_options', 'masjid_survey_questions.id', '=', 'masjid_survey_question_options.survey_questions_id')
                    ->select('masjid_survey_questions.*', 'masjid_survey_questions.id as question_id', 'masjid_survey_question_options.*', 'masjid_survey_question_options.id as question_option_id')
                    ->orderBy('masjid_survey_questions.survey_questions_position','ASC')
                    ->orderBy('masjid_survey_question_options.id','ASC')
                    ->get();

                $question_collection = collect($survey_question_with_option)->groupBy('survey_questions_type');
                $masjid_profile_collection = collect($question_collection['masjid_profile'])->groupBy('survey_questions_id');
                if (isset($question_collection['masjid_staff']))
                    $data['masjid_staff_collection'] = collect($question_collection['masjid_staff'])->groupBy('survey_questions_id');
                if (isset($question_collection['masjid_committee']))
                    $data['masjid_committee_collection'] = collect($question_collection['masjid_committee'])->groupBy('survey_questions_id');

                if (isset($question_collection['masjid_imam']))
                    $data['masjid_imam_collection'] = collect($question_collection['masjid_imam'])->groupBy('survey_questions_id');
                if (isset($question_collection['masjid_muazzin']))
                    $data['masjid_muazzin_collection'] = collect($question_collection['masjid_muazzin'])->groupBy('survey_questions_id');
                if (isset($question_collection['masjid_khatib']))
                    $data['masjid_khatib_collection'] = collect($question_collection['masjid_khatib'])->groupBy('survey_questions_id');

                #AllAbswered_question
                $masjid_profile_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_profile')->get()->toArray();
                $masjid_staff_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_staff')->get()->toArray();
                $masjid_committee_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_committee')->get()->toArray();
                $masjid_khatib_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_khatib')->get()->toArray();
                $masjid_imam_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_imam')->get()->toArray();
                $masjid_muazzin_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_muazzin')->get()->toArray();


                $data['prefix'] = $prefix;
                $data['masjid_info'] = $masjid_info;
                $data['masjid_code'] = $masjid_code;
                $data['encrypt_masjid_id'] = $encrypt_masjid_id;
                $data['page_title'] = $this->page_title;
                $data['question_collection'] = $question_collection;
                $data['masjid_profile_collection'] = $masjid_profile_collection;
                $data['masjid_profile_answer_list'] = $masjid_profile_answer_list;
                $data['masjid_staff_answer_list'] = $masjid_staff_answer_list;
                $data['masjid_committee_answer_list'] = $masjid_committee_answer_list;
                $data['masjid_khatib_answer_list'] = $masjid_khatib_answer_list;
                $data['masjid_imam_answer_list'] = $masjid_imam_answer_list;
                $data['masjid_muazzin_answer_list'] = $masjid_muazzin_answer_list;

                return view('reports.pdf.main-final', $data);

            }else{
                return redirect(Request()->route()->getPrefix() . '/masjid/registration/list')->with('errormessage', 'Invalid Mosque');
            }

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect(Request()->route()->getPrefix() . '/masjid/registration/list')->with('errormessage', $e->getMessage());
        }
    }



    /**
     * singleMasjidSearchDetails
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function singleMasjidSearchDetails()
    {
        try {
            $masjid_registration_no =isset($_GET['masjid_registration_no']) ? $_GET['masjid_registration_no'] : 0;

            $getPrefix = Request()->route()->getPrefix();
            $prefix = !empty($getPrefix) ? $getPrefix : \Auth::check() ? \Auth::user()->user_type : '';

            if(isset($_GET['masjid_registration_no']) && !empty($_GET['masjid_registration_no'])){

                #Checking
                $masjid_info = MasjidProfile::where('masjid_registration_no', $masjid_registration_no)->where('masjid_status', 1)->first();
                if (!isset($masjid_info->id))
                    throw new \Exception('Invalid Masjid Info');

                if (isset($masjid_info->id) && (!empty($masjid_info->profile_created_by) && \Auth::user()->user_type == 'survey-staff' && $masjid_info->profile_created_by != \Auth::user()->id))
                    throw new \Exception('You are not entry this information');

                $masjid_code = str_split($masjid_info->masjid_registration_no);

                $survey_question_with_option = MasjidSurveyQuestion::where('masjid_survey_questions_status', 1)
                    ->join('masjid_survey_question_options', 'masjid_survey_questions.id', '=', 'masjid_survey_question_options.survey_questions_id')
                    ->select('masjid_survey_questions.*', 'masjid_survey_questions.id as question_id', 'masjid_survey_question_options.*', 'masjid_survey_question_options.id as question_option_id')
                    ->orderBy('masjid_survey_questions.survey_questions_position','ASC')
                    ->get();

                $question_collection = collect($survey_question_with_option)->groupBy('survey_questions_type');
                $masjid_profile_collection = collect($question_collection['masjid_profile'])->groupBy('survey_questions_id');
                if (isset($question_collection['masjid_staff']))
                    $data['masjid_staff_collection'] = collect($question_collection['masjid_staff'])->groupBy('survey_questions_id');
                if (isset($question_collection['masjid_committee']))
                    $data['masjid_committee_collection'] = collect($question_collection['masjid_committee'])->groupBy('survey_questions_id');

                if (isset($question_collection['masjid_imam']))
                    $data['masjid_imam_collection'] = collect($question_collection['masjid_imam'])->groupBy('survey_questions_id');
                if (isset($question_collection['masjid_muazzin']))
                    $data['masjid_muazzin_collection'] = collect($question_collection['masjid_muazzin'])->groupBy('survey_questions_id');
                if (isset($question_collection['masjid_khatib']))
                    $data['masjid_khatib_collection'] = collect($question_collection['masjid_khatib'])->groupBy('survey_questions_id');

                #AllAbswered_question
                $masjid_profile_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_profile')->get()->toArray();
                $masjid_staff_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_staff')->get()->toArray();
                $masjid_committee_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_committee')->get()->toArray();
                $masjid_khatib_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_khatib')->get()->toArray();
                $masjid_imam_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_imam')->get()->toArray();
                $masjid_muazzin_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_muazzin')->get()->toArray();


                $data['masjid_info'] = $masjid_info;
                $data['masjid_code'] = $masjid_code;
                $data['masjid_registration_no'] = $masjid_registration_no;
                $data['question_collection'] = $question_collection;
                $data['masjid_profile_collection'] = $masjid_profile_collection;
                $data['masjid_profile_answer_list'] = $masjid_profile_answer_list;
                $data['masjid_staff_answer_list'] = $masjid_staff_answer_list;
                $data['masjid_committee_answer_list'] = $masjid_committee_answer_list;
                $data['masjid_khatib_answer_list'] = $masjid_khatib_answer_list;
                $data['masjid_imam_answer_list'] = $masjid_imam_answer_list;
                $data['masjid_muazzin_answer_list'] = $masjid_muazzin_answer_list;
            }

            $data['prefix'] = $prefix;
            $data['page_title'] = $this->page_title;


            // return view('reports.masjid-search', $data);
            return view('reports.masjid-search-new', $data);

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect(Request()->route()->getPrefix() . '/single/masjid/search/details')->with('errormessage', $e->getMessage());
        }
    }


    /**
     * singleMasjidStaffDetails
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function singleMasjidStaffDetails()
    {
        try {
            $staff_type =isset($_GET['staff_type']) ? $_GET['staff_type'] : '';
            $user_nid =isset($_GET['user_nid']) ? $_GET['user_nid'] : '';
            $user_mobile =isset($_GET['user_mobile']) ? $_GET['user_mobile'] : '';

            $getPrefix = Request()->route()->getPrefix();
            $prefix = !empty($getPrefix) ? $getPrefix : \Auth::check() ? \Auth::user()->user_type : '';

            if(!empty($staff_type) && ( !empty($user_nid) || !empty($user_mobile) )){

                #Checking
                if($staff_type == 'masjid_khatib'){
                    $masjid_info_details = MasjidSurveyQuestionAnswer::where('answer_question_title', 'খতিব সাহেবের পরিচিতি নাম্বার (NID)')->where('survey_question_answer', $user_nid)->where('answer_questions_type', 'masjid_khatib')->first();
                }else if($staff_type == 'masjid_imam'){
                    $masjid_info_details = MasjidSurveyQuestionAnswer::where('answer_question_title', 'ইমাম সাহেবের পরিচিতি নাম্বার (NID)')->where('survey_question_answer', $user_nid)->where('answer_questions_type', 'masjid_imam')->first();

                }else if($staff_type == 'masjid_muazzin'){
                    $masjid_info_details = MasjidSurveyQuestionAnswer::where('answer_question_title', 'মুয়াজ্জিন সাহেবের পরিচিতি নাম্বার (NID)')
                    ->where('survey_question_answer', $user_nid)
                    ->where('answer_questions_type', 'masjid_muazzin')->first();
                }

                $masjid_registration_no =isset($masjid_info_details->answer_masjid_reg_no) ? $masjid_info_details->answer_masjid_reg_no : 0;

                $masjid_info = MasjidProfile::where('masjid_registration_no', $masjid_registration_no)->where('masjid_status', 1)->first();
                if (!isset($masjid_info->id))
                    // throw new \Exception('Invalid Masjid Info');
                    return redirect(Request()->route()->getPrefix() . '/single/masjid/staff/details')->with('errormessage', "Invalid Masjid Info");


                if (isset($masjid_info->id) && (!empty($masjid_info->profile_created_by) && \Auth::user()->user_type == 'survey-staff' && $masjid_info->profile_created_by != \Auth::user()->id))
                    throw new \Exception('You are not entry this information');

                $masjid_code = str_split($masjid_info->masjid_registration_no);

                $survey_question_with_option = MasjidSurveyQuestion::where('masjid_survey_questions_status', 1)
                    ->join('masjid_survey_question_options', 'masjid_survey_questions.id', '=', 'masjid_survey_question_options.survey_questions_id')
                    ->select('masjid_survey_questions.*', 'masjid_survey_questions.id as question_id', 'masjid_survey_question_options.*', 'masjid_survey_question_options.id as question_option_id')
                    ->orderBy('masjid_survey_questions.survey_questions_position','ASC')
                    ->get();

                $question_collection = collect($survey_question_with_option)->groupBy('survey_questions_type');
                $masjid_profile_collection = collect($question_collection['masjid_profile'])->groupBy('survey_questions_id');
                if (isset($question_collection['masjid_staff']))
                    $data['masjid_staff_collection'] = collect($question_collection['masjid_staff'])->groupBy('survey_questions_id');
                if (isset($question_collection['masjid_committee']))
                    $data['masjid_committee_collection'] = collect($question_collection['masjid_committee'])->groupBy('survey_questions_id');

                if (isset($question_collection['masjid_imam']))
                    $data['masjid_imam_collection'] = collect($question_collection['masjid_imam'])->groupBy('survey_questions_id');
                if (isset($question_collection['masjid_muazzin']))
                    $data['masjid_muazzin_collection'] = collect($question_collection['masjid_muazzin'])->groupBy('survey_questions_id');
                if (isset($question_collection['masjid_khatib']))
                    $data['masjid_khatib_collection'] = collect($question_collection['masjid_khatib'])->groupBy('survey_questions_id');

                #AllAbswered_question
                $masjid_profile_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_profile')->get()->toArray();
                $masjid_staff_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_staff')->get()->toArray();
                $masjid_committee_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_committee')->get()->toArray();
                $masjid_khatib_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_khatib')->get()->toArray();
                $masjid_imam_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_imam')->get()->toArray();
                $masjid_muazzin_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_muazzin')->get()->toArray();


                $data['masjid_info'] = $masjid_info;
                $data['masjid_code'] = $masjid_code;
                $data['masjid_registration_no'] = $masjid_registration_no;
                $data['question_collection'] = $question_collection;
                $data['masjid_profile_collection'] = $masjid_profile_collection;
                $data['masjid_profile_answer_list'] = $masjid_profile_answer_list;
                $data['masjid_staff_answer_list'] = $masjid_staff_answer_list;
                $data['masjid_committee_answer_list'] = $masjid_committee_answer_list;
                $data['masjid_khatib_answer_list'] = $masjid_khatib_answer_list;
                $data['masjid_imam_answer_list'] = $masjid_imam_answer_list;
                $data['masjid_muazzin_answer_list'] = $masjid_muazzin_answer_list;
            }

            $data['prefix'] = $prefix;
            $data['page_title'] = $this->page_title;


            return view('reports.masjid-staff-details', $data);

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            // return redirect(Request()->route()->getPrefix() . '/single/masjid/staff/details')->with('errormessage', $e->getMessage());
            return redirect(Request()->route()->getPrefix() . '/single/masjid/staff/details')->with('errormessage', "Something went wrong!");
        }
    }



    /**
     * singleMasjidImamDetails
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function singleMasjidImamDetails()
    {
        try {
            $user_nid =isset($_GET['user_nid']) ? $_GET['user_nid'] : '';
            $user_mobile =isset($_GET['user_mobile']) ? $_GET['user_mobile'] : '';

            $getPrefix = Request()->route()->getPrefix();
            $prefix = !empty($getPrefix) ? $getPrefix : \Auth::check() ? \Auth::user()->user_type : '';

            if(( !empty($user_nid) || !empty($user_mobile) )){

                #Checking

                $masjid_info_details = MasjidSurveyQuestionAnswer::where('answer_question_title', 'ইমাম সাহেবের পরিচিতি নাম্বার (NID)')->where('survey_question_answer', $user_nid)->where('answer_questions_type', 'masjid_imam')->first();

                if(empty($masjid_info_details)){
                    $masjid_info_details = MasjidSurveyQuestionAnswer::where('answer_question_title', 'ইমাম সাহেবের মোবাইল ফোন নম্বর')->where('survey_question_answer', $user_mobile)->where('answer_questions_type', 'masjid_imam')->first();
                }

                if(empty($masjid_info_details)){
                    return redirect(Request()->route()->getPrefix() . '/single/masjid/imam/details')->with('errormessage', "Invalid Imam Info");
                }

                $masjid_registration_no =isset($masjid_info_details->answer_masjid_reg_no) ? $masjid_info_details->answer_masjid_reg_no : 0;

                $masjid_info = MasjidProfile::where('masjid_registration_no', $masjid_registration_no)->where('masjid_status', 1)->first();
                if (!isset($masjid_info->id))
                    // throw new \Exception('Invalid Masjid Info');
                    return redirect(Request()->route()->getPrefix() . '/single/masjid/imam/details')->with('errormessage', "Invalid Masjid Info");

                $masjid_code = str_split($masjid_info->masjid_registration_no);

                $survey_question_with_option = MasjidSurveyQuestion::where('masjid_survey_questions_status', 1)
                    ->join('masjid_survey_question_options', 'masjid_survey_questions.id', '=', 'masjid_survey_question_options.survey_questions_id')
                    ->select('masjid_survey_questions.*', 'masjid_survey_questions.id as question_id', 'masjid_survey_question_options.*', 'masjid_survey_question_options.id as question_option_id')
                    ->orderBy('masjid_survey_questions.survey_questions_position','ASC')
                    ->get();

                $question_collection = collect($survey_question_with_option)->groupBy('survey_questions_type');
                $masjid_profile_collection = collect($question_collection['masjid_profile'])->groupBy('survey_questions_id');

                if (isset($question_collection['masjid_imam']))
                    $data['masjid_imam_collection'] = collect($question_collection['masjid_imam'])->groupBy('survey_questions_id');

                #AllAbswered_question
                $masjid_profile_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_profile')->get()->toArray();
                $masjid_imam_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_imam')->get()->toArray();


                $data['masjid_info'] = $masjid_info;
                $data['masjid_code'] = $masjid_code;
                $data['masjid_registration_no'] = $masjid_registration_no;
                $data['question_collection'] = $question_collection;
                $data['masjid_profile_collection'] = $masjid_profile_collection;
                $data['masjid_profile_answer_list'] = $masjid_profile_answer_list;
                $data['masjid_imam_answer_list'] = $masjid_imam_answer_list;
            }

            $data['prefix'] = $prefix;
            $data['page_title'] = $this->page_title;


            return view('reports.masjid-imam-new-details', $data);

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            // return redirect(Request()->route()->getPrefix() . '/single/masjid/staff/details')->with('errormessage', $e->getMessage());
            return redirect(Request()->route()->getPrefix() . '/single/masjid/staff/details')->with('errormessage', "Something went wrong!");
        }
    }


    /**
     * singleMasjidKhatibDetails
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function singleMasjidKhatibDetails()
    {
        try {
            $user_nid =isset($_GET['user_nid']) ? $_GET['user_nid'] : '';
            $user_mobile =isset($_GET['user_mobile']) ? $_GET['user_mobile'] : '';

            $getPrefix = Request()->route()->getPrefix();
            $prefix = !empty($getPrefix) ? $getPrefix : \Auth::check() ? \Auth::user()->user_type : '';

            if(( !empty($user_nid) || !empty($user_mobile) )){

                #Checking

                $masjid_info_details = MasjidSurveyQuestionAnswer::where('answer_question_title', 'খতিব সাহেবের পরিচিতি নাম্বার (NID)')->where('survey_question_answer', $user_nid)->where('answer_questions_type', 'masjid_khatib')->first();

                if(empty($masjid_info_details)){
                    $masjid_info_details = MasjidSurveyQuestionAnswer::where('answer_question_title', 'খতিব সাহেবের মোবাইল ফোন নম্বর')->where('survey_question_answer', $user_mobile)->where('answer_questions_type', 'masjid_khatib')->first();
                }

                if(empty($masjid_info_details)){
                    return redirect(Request()->route()->getPrefix() . '/single/masjid/khatib/details')->with('errormessage', "Invalid khatib Info");
                }

                $masjid_registration_no =isset($masjid_info_details->answer_masjid_reg_no) ? $masjid_info_details->answer_masjid_reg_no : 0;

                $masjid_info = MasjidProfile::where('masjid_registration_no', $masjid_registration_no)->where('masjid_status', 1)->first();
                if (!isset($masjid_info->id))
                    // throw new \Exception('Invalid Masjid Info');
                    return redirect(Request()->route()->getPrefix() . '/single/masjid/khatib/details')->with('errormessage', "Invalid Masjid Info");


                $masjid_code = str_split($masjid_info->masjid_registration_no);

                $survey_question_with_option = MasjidSurveyQuestion::where('masjid_survey_questions_status', 1)
                    ->join('masjid_survey_question_options', 'masjid_survey_questions.id', '=', 'masjid_survey_question_options.survey_questions_id')
                    ->select('masjid_survey_questions.*', 'masjid_survey_questions.id as question_id', 'masjid_survey_question_options.*', 'masjid_survey_question_options.id as question_option_id')
                    ->orderBy('masjid_survey_questions.survey_questions_position','ASC')
                    ->get();
                $question_collection = collect($survey_question_with_option)->groupBy('survey_questions_type');
                $masjid_profile_collection = collect($question_collection['masjid_profile'])->groupBy('survey_questions_id');

                if (isset($question_collection['masjid_khatib']))
                    $data['masjid_khatib_collection'] = collect($question_collection['masjid_khatib'])->groupBy('survey_questions_id');

                #AllAbswered_question
                $masjid_profile_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_profile')->get()->toArray();
                $masjid_khatib_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_khatib')->get()->toArray();


                $data['masjid_info'] = $masjid_info;
                $data['masjid_code'] = $masjid_code;
                $data['masjid_registration_no'] = $masjid_registration_no;
                $data['question_collection'] = $question_collection;
                $data['masjid_profile_collection'] = $masjid_profile_collection;
                $data['masjid_profile_answer_list'] = $masjid_profile_answer_list;
                $data['masjid_khatib_answer_list'] = $masjid_khatib_answer_list;
            }

            $data['prefix'] = $prefix;
            $data['page_title'] = $this->page_title;


            return view('reports.masjid-khatib-new-details', $data);

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            // return redirect(Request()->route()->getPrefix() . '/single/masjid/khatib/details')->with('errormessage', $e->getMessage());
            return redirect(Request()->route()->getPrefix() . '/single/masjid/khatib/details')->with('errormessage', "Something went wrong!");
        }
    }


    /**
     * singleMasjidMuazzinDetails
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function singleMasjidMuazzinDetails()
    {
        try {
            $user_nid =isset($_GET['user_nid']) ? $_GET['user_nid'] : '';
            $user_mobile =isset($_GET['user_mobile']) ? $_GET['user_mobile'] : '';

            $getPrefix = Request()->route()->getPrefix();
            $prefix = !empty($getPrefix) ? $getPrefix : \Auth::check() ? \Auth::user()->user_type : '';

            if(( !empty($user_nid) || !empty($user_mobile) )){

                #Checking

                $masjid_info_details = MasjidSurveyQuestionAnswer::where('answer_question_title', 'মুয়াজ্জিন সাহেবের পরিচিতি নাম্বার (NID)')->where('survey_question_answer', $user_nid)->where('answer_questions_type', 'masjid_muazzin')->first();

                if(empty($masjid_info_details)){
                    $masjid_info_details = MasjidSurveyQuestionAnswer::where('answer_question_title', 'মুয়াজ্জিন সাহেবের মোবাইল ফোন নম্বর')->where('survey_question_answer', $user_mobile)->where('answer_questions_type', 'masjid_muazzin')->first();
                }

                if(empty($masjid_info_details)){
                    return redirect(Request()->route()->getPrefix() . '/single/masjid/muazzin/details')->with('errormessage', "Invalid muazzin Info");
                }


                $masjid_registration_no =isset($masjid_info_details->answer_masjid_reg_no) ? $masjid_info_details->answer_masjid_reg_no : 0;

                $masjid_info = MasjidProfile::where('masjid_registration_no', $masjid_registration_no)->where('masjid_status', 1)->first();
                if (!isset($masjid_info->id))
                    // throw new \Exception('Invalid Masjid Info');
                    return redirect(Request()->route()->getPrefix() . '/single/masjid/muazzin/details')->with('errormessage', "Invalid Masjid Info");


                if (isset($masjid_info->id) && (!empty($masjid_info->profile_created_by) && \Auth::user()->user_type == 'survey-staff' && $masjid_info->profile_created_by != \Auth::user()->id))
                    throw new \Exception('You are not entry this information');

                $masjid_code = str_split($masjid_info->masjid_registration_no);

                $survey_question_with_option = MasjidSurveyQuestion::where('masjid_survey_questions_status', 1)
                    ->join('masjid_survey_question_options', 'masjid_survey_questions.id', '=', 'masjid_survey_question_options.survey_questions_id')
                    ->select('masjid_survey_questions.*', 'masjid_survey_questions.id as question_id', 'masjid_survey_question_options.*', 'masjid_survey_question_options.id as question_option_id')
                    ->orderBy('masjid_survey_questions.survey_questions_position','ASC')
                    ->get();

                $question_collection = collect($survey_question_with_option)->groupBy('survey_questions_type');
                $masjid_profile_collection = collect($question_collection['masjid_profile'])->groupBy('survey_questions_id');
                if (isset($question_collection['masjid_muazzin']))
                    $data['masjid_muazzin_collection'] = collect($question_collection['masjid_muazzin'])->groupBy('survey_questions_id');

                #AllAbswered_question
                $masjid_profile_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_profile')->get()->toArray();
                $masjid_muazzin_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_muazzin')->get()->toArray();

                $data['masjid_info'] = $masjid_info;
                $data['masjid_code'] = $masjid_code;
                $data['masjid_registration_no'] = $masjid_registration_no;
                $data['masjid_profile_collection'] = $masjid_profile_collection;
                $data['masjid_profile_answer_list'] = $masjid_profile_answer_list;
                $data['masjid_muazzin_answer_list'] = $masjid_muazzin_answer_list;
            }

            $data['prefix'] = $prefix;
            $data['page_title'] = $this->page_title;


            return view('reports.masjid-muazzin-new-details', $data);

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            // return redirect(Request()->route()->getPrefix() . '/single/masjid/muazzin/details')->with('errormessage', $e->getMessage());
            return redirect(Request()->route()->getPrefix() . '/single/masjid/muazzin/details')->with('errormessage', "Something went wrong!");
        }
    }











    /**
     * singleMasjidImamDetailsPDF
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function singleMasjidImamDetailsPDF()
    {
        try {
            $user_nid =isset($_GET['user_nid']) ? $_GET['user_nid'] : '';
            $user_mobile =isset($_GET['user_mobile']) ? $_GET['user_mobile'] : '';

            $getPrefix = Request()->route()->getPrefix();
            $prefix = !empty($getPrefix) ? $getPrefix : \Auth::check() ? \Auth::user()->user_type : '';

            if(( !empty($user_nid) || !empty($user_mobile) )){

                #Checking

                $masjid_info_details = MasjidSurveyQuestionAnswer::where('answer_question_title', 'ইমাম সাহেবের পরিচিতি নাম্বার (NID)')->where('survey_question_answer', $user_nid)->where('answer_questions_type', 'masjid_imam')->first();

                if(empty($masjid_info_details)){
                    $masjid_info_details = MasjidSurveyQuestionAnswer::where('answer_question_title', 'ইমাম সাহেবের মোবাইল ফোন নম্বর')->where('survey_question_answer', $user_mobile)->where('answer_questions_type', 'masjid_imam')->first();
                }

                if(empty($masjid_info_details)){
                    return redirect(Request()->route()->getPrefix() . '/single/masjid/imam/details')->with('errormessage', "Invalid Imam Info");
                }

                $masjid_registration_no =isset($masjid_info_details->answer_masjid_reg_no) ? $masjid_info_details->answer_masjid_reg_no : 0;

                $masjid_info = MasjidProfile::where('masjid_registration_no', $masjid_registration_no)->where('masjid_status', 1)->first();
                if (!isset($masjid_info->id))
                    // throw new \Exception('Invalid Masjid Info');
                    return redirect(Request()->route()->getPrefix() . '/single/masjid/imam/details')->with('errormessage', "Invalid Masjid Info");

                $masjid_code = str_split($masjid_info->masjid_registration_no);

                $survey_question_with_option = MasjidSurveyQuestion::where('masjid_survey_questions_status', 1)
                    ->join('masjid_survey_question_options', 'masjid_survey_questions.id', '=', 'masjid_survey_question_options.survey_questions_id')
                    ->select('masjid_survey_questions.*', 'masjid_survey_questions.id as question_id', 'masjid_survey_question_options.*', 'masjid_survey_question_options.id as question_option_id')
                    ->orderBy('masjid_survey_questions.survey_questions_position','ASC')
                    ->get();

                $question_collection = collect($survey_question_with_option)->groupBy('survey_questions_type');
                $masjid_profile_collection = collect($question_collection['masjid_profile'])->groupBy('survey_questions_id');

                if (isset($question_collection['masjid_imam']))
                    $data['masjid_imam_collection'] = collect($question_collection['masjid_imam'])->groupBy('survey_questions_id');

                #AllAbswered_question
                $masjid_profile_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_profile')->get()->toArray();
                $masjid_imam_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_imam')->get()->toArray();


                $data['masjid_info'] = $masjid_info;
                $data['masjid_code'] = $masjid_code;
                $data['masjid_registration_no'] = $masjid_registration_no;
                $data['question_collection'] = $question_collection;
                $data['masjid_profile_collection'] = $masjid_profile_collection;
                $data['masjid_profile_answer_list'] = $masjid_profile_answer_list;
                $data['masjid_imam_answer_list'] = $masjid_imam_answer_list;

                $data['prefix'] = $prefix;
                $data['page_title'] = $this->page_title;

                return view('reports.pdf.imam-new', $data);

            }else{
                return redirect(Request()->route()->getPrefix() . '/single/masjid/imam/details')->with('errormessage', "Invalid Parameter Info");
            }


        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            // return redirect(Request()->route()->getPrefix() . '/single/masjid/imam/details')->with('errormessage', $e->getMessage());
            return redirect(Request()->route()->getPrefix() . '/single/masjid/imam/details')->with('errormessage', "Something went wrong!");
        }
    }


    /**
     * singleMasjidKhatibDetailsPDF
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function singleMasjidKhatibDetailsPDF()
    {
        try {
            $user_nid =isset($_GET['user_nid']) ? $_GET['user_nid'] : '';
            $user_mobile =isset($_GET['user_mobile']) ? $_GET['user_mobile'] : '';

            $getPrefix = Request()->route()->getPrefix();
            $prefix = !empty($getPrefix) ? $getPrefix : \Auth::check() ? \Auth::user()->user_type : '';

            if(( !empty($user_nid) || !empty($user_mobile) )){

                #Checking

                $masjid_info_details = MasjidSurveyQuestionAnswer::where('answer_question_title', 'খতিব সাহেবের পরিচিতি নাম্বার (NID)')->where('survey_question_answer', $user_nid)->where('answer_questions_type', 'masjid_khatib')->first();

                if(empty($masjid_info_details)){
                    $masjid_info_details = MasjidSurveyQuestionAnswer::where('answer_question_title', 'খতিব সাহেবের মোবাইল ফোন নম্বর')->where('survey_question_answer', $user_mobile)->where('answer_questions_type', 'masjid_khatib')->first();
                }

                if(empty($masjid_info_details)){
                    return redirect(Request()->route()->getPrefix() . '/single/masjid/khatib/details')->with('errormessage', "Invalid khatib Info");
                }

                $masjid_registration_no =isset($masjid_info_details->answer_masjid_reg_no) ? $masjid_info_details->answer_masjid_reg_no : 0;

                $masjid_info = MasjidProfile::where('masjid_registration_no', $masjid_registration_no)->where('masjid_status', 1)->first();
                if (!isset($masjid_info->id))
                    // throw new \Exception('Invalid Masjid Info');
                    return redirect(Request()->route()->getPrefix() . '/single/masjid/khatib/details')->with('errormessage', "Invalid Masjid Info");


                $masjid_code = str_split($masjid_info->masjid_registration_no);

                $survey_question_with_option = MasjidSurveyQuestion::where('masjid_survey_questions_status', 1)
                    ->join('masjid_survey_question_options', 'masjid_survey_questions.id', '=', 'masjid_survey_question_options.survey_questions_id')
                    ->select('masjid_survey_questions.*', 'masjid_survey_questions.id as question_id', 'masjid_survey_question_options.*', 'masjid_survey_question_options.id as question_option_id')
                    ->orderBy('masjid_survey_questions.survey_questions_position','ASC')
                    ->get();
                $question_collection = collect($survey_question_with_option)->groupBy('survey_questions_type');
                $masjid_profile_collection = collect($question_collection['masjid_profile'])->groupBy('survey_questions_id');

                if (isset($question_collection['masjid_khatib']))
                    $data['masjid_khatib_collection'] = collect($question_collection['masjid_khatib'])->groupBy('survey_questions_id');

                #AllAbswered_question
                $masjid_profile_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_profile')->get()->toArray();
                $masjid_khatib_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_khatib')->get()->toArray();


                $data['masjid_info'] = $masjid_info;
                $data['masjid_code'] = $masjid_code;
                $data['masjid_registration_no'] = $masjid_registration_no;
                $data['question_collection'] = $question_collection;
                $data['masjid_profile_collection'] = $masjid_profile_collection;
                $data['masjid_profile_answer_list'] = $masjid_profile_answer_list;
                $data['masjid_khatib_answer_list'] = $masjid_khatib_answer_list;

                $data['prefix'] = $prefix;
                $data['page_title'] = $this->page_title;

                return view('reports.pdf.khatib-new', $data);

            }else{
                return redirect(Request()->route()->getPrefix() . '/single/masjid/imam/details')->with('errormessage', "Invalid Parameter Info");
            }

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            // return redirect(Request()->route()->getPrefix() . '/single/masjid/khatib/details')->with('errormessage', $e->getMessage());
            return redirect(Request()->route()->getPrefix() . '/single/masjid/khatib/details')->with('errormessage', "Something went wrong!");
        }
    }


    /**
     * singleMasjidMuazzinDetailsPDF
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function singleMasjidMuazzinDetailsPDF()
    {
        try {
            $user_nid =isset($_GET['user_nid']) ? $_GET['user_nid'] : '';
            $user_mobile =isset($_GET['user_mobile']) ? $_GET['user_mobile'] : '';

            $getPrefix = Request()->route()->getPrefix();
            $prefix = !empty($getPrefix) ? $getPrefix : \Auth::check() ? \Auth::user()->user_type : '';

            if(( !empty($user_nid) || !empty($user_mobile) )){

                #Checking

                $masjid_info_details = MasjidSurveyQuestionAnswer::where('answer_question_title', 'মুয়াজ্জিন সাহেবের পরিচিতি নাম্বার (NID)')->where('survey_question_answer', $user_nid)->where('answer_questions_type', 'masjid_muazzin')->first();

                if(empty($masjid_info_details)){
                    $masjid_info_details = MasjidSurveyQuestionAnswer::where('answer_question_title', 'মুয়াজ্জিন সাহেবের মোবাইল ফোন নম্বর')->where('survey_question_answer', $user_mobile)->where('answer_questions_type', 'masjid_muazzin')->first();
                }

                if(empty($masjid_info_details)){
                    return redirect(Request()->route()->getPrefix() . '/single/masjid/muazzin/details')->with('errormessage', "Invalid muazzin Info");
                }


                $masjid_registration_no =isset($masjid_info_details->answer_masjid_reg_no) ? $masjid_info_details->answer_masjid_reg_no : 0;

                $masjid_info = MasjidProfile::where('masjid_registration_no', $masjid_registration_no)->where('masjid_status', 1)->first();
                if (!isset($masjid_info->id))
                    // throw new \Exception('Invalid Masjid Info');
                    return redirect(Request()->route()->getPrefix() . '/single/masjid/muazzin/details')->with('errormessage', "Invalid Masjid Info");


                if (isset($masjid_info->id) && (!empty($masjid_info->profile_created_by) && \Auth::user()->user_type == 'survey-staff' && $masjid_info->profile_created_by != \Auth::user()->id))
                    throw new \Exception('You are not entry this information');

                $masjid_code = str_split($masjid_info->masjid_registration_no);

                $survey_question_with_option = MasjidSurveyQuestion::where('masjid_survey_questions_status', 1)
                    ->join('masjid_survey_question_options', 'masjid_survey_questions.id', '=', 'masjid_survey_question_options.survey_questions_id')
                    ->select('masjid_survey_questions.*', 'masjid_survey_questions.id as question_id', 'masjid_survey_question_options.*', 'masjid_survey_question_options.id as question_option_id')
                    ->orderBy('masjid_survey_questions.survey_questions_position','ASC')
                    ->get();

                $question_collection = collect($survey_question_with_option)->groupBy('survey_questions_type');
                $masjid_profile_collection = collect($question_collection['masjid_profile'])->groupBy('survey_questions_id');
                if (isset($question_collection['masjid_muazzin']))
                    $data['masjid_muazzin_collection'] = collect($question_collection['masjid_muazzin'])->groupBy('survey_questions_id');

                #AllAbswered_question
                $masjid_profile_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_profile')->get()->toArray();
                $masjid_muazzin_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_muazzin')->get()->toArray();

                $data['masjid_info'] = $masjid_info;
                $data['masjid_code'] = $masjid_code;
                $data['masjid_registration_no'] = $masjid_registration_no;
                $data['masjid_profile_collection'] = $masjid_profile_collection;
                $data['masjid_profile_answer_list'] = $masjid_profile_answer_list;
                $data['masjid_muazzin_answer_list'] = $masjid_muazzin_answer_list;

                $data['prefix'] = $prefix;
                $data['page_title'] = $this->page_title;

                return view('reports.pdf.muazzin-new', $data);

            }else{
                return redirect(Request()->route()->getPrefix() . '/single/masjid/imam/details')->with('errormessage', "Invalid Parameter Info");
            }

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            // return redirect(Request()->route()->getPrefix() . '/single/masjid/muazzin/details')->with('errormessage', $e->getMessage());
            return redirect(Request()->route()->getPrefix() . '/single/masjid/muazzin/details')->with('errormessage', "Something went wrong!");
        }
    }




}

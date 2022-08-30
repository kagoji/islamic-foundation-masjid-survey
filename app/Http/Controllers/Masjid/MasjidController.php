<?php

namespace App\Http\Controllers\Masjid;

use App\User;
use App\System;
use App\Model\Union;
use App\Model\Upazila;
use Stripe\Collection;
use App\Model\District;
use App\Model\Division;
use App\Model\MasjidProfile;
use Illuminate\Http\Request;
use App\Model\MasjidSurveyQuestion;
use App\Http\Controllers\Controller;
use App\Traits\HasRoleAndPermission;
use Illuminate\Support\Facades\Auth;
use App\Model\MasjidSurveyQuestionAnswer;
use Illuminate\Support\Facades\Validator;

class MasjidController extends Controller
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
     * Masjid Registration Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function masjidRegistrationPage()
    {   $getPrefix= Request()->route()->getPrefix();
        $prefix = !empty($getPrefix)? $getPrefix : \Auth::user()->user_type;

        $data['all_divisions'] = Division::all();

        $data['prefix'] = $prefix;
        $data['page_title'] = $this->page_title;
        return view('masjid.registration-with-option', $data);
    }

    /**
     * Masjid Registration Submit
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function masjidRegistrationSubmit(Request $request)
    {
        try {


            $validator = Validator::make($request->all(), [
                'digits.*' => 'required|numeric|digits_between:0,9',
                'digits' => 'array|size:8',
                'division' => 'required',
                'district' => 'required',
                'upazila' => 'required',
                'union' => 'required',
                'union' => 'required',
                'masjid_image' => 'required|image|mimes:jpeg,png,jpg|max:3072',
                'majid_latitude' => 'required',
                'majid_longitude' => 'required',
            ]);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }



            $getPrefix = Request()->route()->getPrefix();
            $prefix = !empty($getPrefix)? $getPrefix : \Auth::user()->user_type;

            $masjid_registration = implode('', $request->digits);

            $existiing_count = MasjidProfile::where('masjid_division_id',$request->division)
            ->where('masjid_district_id',$request->district)
            ->where('masjid_upazila_id',$request->upazila)
            ->where('masjid_union_id',$request->union)->count();

            $masjid_number = str_pad(($existiing_count+1), 4, '0', STR_PAD_LEFT);
            $masjid_registration = $masjid_registration.$masjid_number;


            #DistrcitAndUpzila
            $district = substr($masjid_registration, 0, 2);
            $upazila = substr($masjid_registration, 2, 3);

            $division_info = Division::where('id', 'LIKE', $request->division)->first();
            $district_info = District::where('id', 'LIKE', $request->district)->first();
            $upazila_info = Upazila::where('id', 'LIKE', $request->upazila)->first();
            $union_info = Union::where('id', 'LIKE', $request->union)->first();

            #MasjidImageUpload
            $image = $request->file('masjid_image');
            $img_location = $image->getRealPath();
            $img_ext = $image->getClientOriginalExtension();
            $masjid_image = MasjidProfile::uploadMasjidImage($img_location, $img_ext);

            if($masjid_image){
                System::EventLogWrite('Add Masjid Image By:' . \Auth::user()->id . '|Role:' . \Auth::user()->user_type, asset($masjid_image));
            }else{
                throw new \Exception('Masjid Image Upload failed');
            }


            $masjid_profile['masjid_registration_no'] = $masjid_registration;
            $masjid_profile['masjid_division_id'] = $division_info->id;
            $masjid_profile['masjid_division_name'] = $division_info->division_bn_name;
            $masjid_profile['masjid_district_id'] = $district_info->id;
            $masjid_profile['masjid_district_name'] = $district_info->district_bn_name;
            $masjid_profile['masjid_upazila_id'] = $upazila_info->id;
            $masjid_profile['masjid_upazila_name'] = $upazila_info->upazila_bn_name;
            $masjid_profile['masjid_union_id'] = $union_info->id;
            $masjid_profile['masjid_union_name'] = $union_info->unions_bn_name;
            $masjid_profile['masjid_lat'] = $request->majid_latitude;
            $masjid_profile['masjid_lon'] = $request->majid_longitude;
            $masjid_profile['masjid_image'] = $masjid_image;
            $masjid_profile['profile_created_by'] = \Auth::user()->id;
            $masjid_profile['profile_creator_name'] = \Auth::user()->name;

            $masjid_profile = MasjidProfile::firstOrCreate(
                [
                    'masjid_registration_no' => $masjid_profile['masjid_registration_no']
                ],
                $masjid_profile
            );

            $encrypt_masjid_id = base64_encode($masjid_profile->id);
            return redirect(Request()->route()->getPrefix() . '/masjid/survey/questions/' . $encrypt_masjid_id);


        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect(Request()->route()->getPrefix() . '/masjid/registration')->with('errormessage', $e->getMessage());
        }
    }

    /**
     * Masjid Survey Question Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function masjidSurveyQuestionPage($encrypt_masjid_id)
    {
        try {
            $masjid_id = base64_decode($encrypt_masjid_id);

            $getPrefix = Request()->route()->getPrefix();
            $prefix = !empty($getPrefix)? $getPrefix : \Auth::user()->user_type;

            #Checking
            //$masjid_info = MasjidProfile::where('id', $masjid_id)->first();
            $masjid_info = MasjidProfile::where('id', $masjid_id)->where('masjid_status', 1)->first();
            if (!isset($masjid_info->id))
                throw new \Exception('Invalid Masjid Info');

            if (\Auth::user()->user_type == 'admin-staff')
                throw new \Exception('You are not authorized');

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

            #17-08-2021
            if (isset($question_collection['masjid_imam']))
                $data['masjid_imam_collection'] = collect($question_collection['masjid_imam'])->groupBy('survey_questions_id');
            if (isset($question_collection['masjid_muazzin']))
                $data['masjid_muazzin_collection'] = collect($question_collection['masjid_muazzin'])->groupBy('survey_questions_id');
            if (isset($question_collection['masjid_khatib']))
                $data['masjid_khatib_collection'] = collect($question_collection['masjid_khatib'])->groupBy('survey_questions_id');
            #17-08-2021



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

            return view('masjid.question', $data);

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect(Request()->route()->getPrefix() . '/masjid/registration')->with('errormessage', $e->getMessage());
        }
    }

    /**
     * Masjid Survey Question Submit
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function masjidSurveyQuestionSubmit(Request $request, $encrypt_masjid_id)
    {
        try {


            $masjid_id = base64_decode($encrypt_masjid_id);
            $getPrefix = Request()->route()->getPrefix();
            $prefix = !empty($getPrefix)? $getPrefix : \Auth::user()->user_type;


            #Checking
            //$masjid_info = MasjidProfile::where('id', $masjid_id)->first();
            $masjid_info = MasjidProfile::where('id', $masjid_id)->where('masjid_status', 1)->first();

            if (!isset($masjid_info->id))
                throw new \Exception('Invalid Masjid Info');


            #AllQuestion
            $survey_question_with_option = MasjidSurveyQuestion::where('masjid_survey_questions_status', 1)
                ->join('masjid_survey_question_options', 'masjid_survey_questions.id', '=', 'masjid_survey_question_options.survey_questions_id')
                ->select('masjid_survey_questions.*', 'masjid_survey_questions.id as question_id', 'masjid_survey_question_options.*', 'masjid_survey_question_options.id as question_option_id')
                ->get();

            $question_collection = collect($survey_question_with_option)->groupBy('survey_questions_type');



            #Majid Profile Related Question
            if ($request->masjid_question_type == 'masjid_profile') {

                $masjid_profile_collection = collect($question_collection['masjid_profile'])->groupBy('survey_questions_id');
                $get_all_data = MasjidSurveyQuestion::getMasjidQuestionAnswer($masjid_profile_collection, $request->all(), $masjid_info);

                if (is_array($get_all_data)) {
                    $majid_name = System::MultiArraySerach('মসজিদের নাম (ইংরেজি)', 'answer_question_title', $get_all_data);
                    $masjid_profile_name = isset($get_all_data[$majid_name]['survey_question_answer']) ? $get_all_data[$majid_name]['survey_question_answer'] : '';
                    $masjid_name_bn = System::MultiArraySerach('মসজিদের নাম (বাংলা)', 'answer_question_title', $get_all_data);
                    $masjid_profile_name_bn = isset($get_all_data[$masjid_name_bn]['survey_question_answer']) ? $get_all_data[$masjid_name_bn]['survey_question_answer'] : '';

                    #MasjidProfileUpdate
                    if (!empty($masjid_profile_name)) {
                        $update_data['masjid_name'] = $masjid_profile_name;
                        $update_data['masjid_name_bn'] = $masjid_profile_name_bn;
                        $update_majid_profile = MasjidProfile::where('id', $masjid_info->id)->update($update_data);
                        System::EventLogWrite('Update Masjid Profile By:' . \Auth::user()->id . '|Role:' . \Auth::user()->user_type, json_encode($update_data));
                    }

                }

            }

            #Majid Staff Related Question
            if ($request->masjid_question_type == 'masjid_staff') {

                $masjid_profile_collection = collect($question_collection['masjid_staff'])->groupBy('survey_questions_id');
                $get_all_data = MasjidSurveyQuestion::getMasjidQuestionAnswer($masjid_profile_collection, $request->all(), $masjid_info);
            }

            #Majid Committee Related Question
            if ($request->masjid_question_type == 'masjid_committee') {

                $masjid_profile_collection = collect($question_collection['masjid_committee'])->groupBy('survey_questions_id');
                $get_all_data = MasjidSurveyQuestion::getMasjidQuestionAnswer($masjid_profile_collection, $request->all(), $masjid_info);
            }

            #18-08-2021
            #Majid Khatib Related Question
            if ($request->masjid_question_type == 'masjid_khatib') {

                $masjid_khatib_collection = collect($question_collection['masjid_khatib'])->groupBy('survey_questions_id');
                $get_all_data = MasjidSurveyQuestion::getMasjidQuestionAnswer($masjid_khatib_collection, $request->all(), $masjid_info);
            }

            #Majid Imam Related Question
            if ($request->masjid_question_type == 'masjid_imam') {

                $masjid_profile_collection = collect($question_collection['masjid_imam'])->groupBy('survey_questions_id');
                $get_all_data = MasjidSurveyQuestion::getMasjidQuestionAnswer($masjid_profile_collection, $request->all(), $masjid_info);
            }

            #Majid Muazzin Related Question
            if ($request->masjid_question_type == 'masjid_muazzin') {

                $masjid_profile_collection = collect($question_collection['masjid_muazzin'])->groupBy('survey_questions_id');
                $get_all_data = MasjidSurveyQuestion::getMasjidQuestionAnswer($masjid_profile_collection, $request->all(), $masjid_info);
            }
            #18-08-2021


            return redirect(Request()->route()->getPrefix() . '/masjid/survey/questions/' . $encrypt_masjid_id)->with('message', 'Answer Saved Successfully.');

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect(Request()->route()->getPrefix() . '/masjid/survey/questions/' . $encrypt_masjid_id)->with('errormessage', $e->getMessage());
        }
    }

    /**
     * Masjid Survey Reports Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function masjidSurveyReportPage()
    {
        try {

            if (isset($_REQUEST['search_question_id']) && !empty($_REQUEST['search_question_id'])) {
                $all_question = MasjidSurveyQuestion::where('masjid_survey_questions.survey_questions_option_type', 'option')
                    ->where('masjid_survey_questions.id', $_REQUEST['search_question_id'])
                    ->where('masjid_survey_questions.masjid_survey_questions_status', 1)
                    ->join('masjid_survey_question_options', 'masjid_survey_questions.id', '=', 'masjid_survey_question_options.survey_questions_id')
                    ->where(function ($query) {
                        $query->where('masjid_survey_question_options.option_value_type', '=', 'radio');
                        $query->orWhere('masjid_survey_question_options.is_others', 1);
                    })
                    ->select('masjid_survey_questions.*', 'masjid_survey_questions.id as question_id', 'masjid_survey_question_options.*', 'masjid_survey_question_options.id as question_option_id')
                    ->orderBy('masjid_survey_questions.survey_questions_position','ASC')
                    ->get();

            } else {
                $all_question = MasjidSurveyQuestion::where('masjid_survey_questions.survey_questions_option_type', 'option')
                    ->where('masjid_survey_questions.masjid_survey_questions_status', 1)
                    ->join('masjid_survey_question_options', 'masjid_survey_questions.id', '=', 'masjid_survey_question_options.survey_questions_id')
                    ->where(function ($query) {
                        $query->where('masjid_survey_question_options.option_value_type', '=', 'radio');
                        $query->orWhere('masjid_survey_question_options.is_others', 1);
                    })
                    ->where('survey_questions_type', 'masjid_profile')
                    ->select('masjid_survey_questions.*', 'masjid_survey_questions.id as question_id', 'masjid_survey_question_options.*', 'masjid_survey_question_options.id as question_option_id')
                    ->orderBy('masjid_survey_questions.survey_questions_position','ASC')
                    ->take(21)
                    ->get();
            }


            #reportGenerate
            $all_data = MasjidSurveyQuestionAnswer::getSurveyQuestionAnswerReport($all_question);


            #OnlyQuestionList
            $question_list = MasjidSurveyQuestion::where('masjid_survey_questions.survey_questions_option_type', 'option')
                ->join('masjid_survey_question_options', 'masjid_survey_questions.id', '=', 'masjid_survey_question_options.survey_questions_id')
                ->where(function ($query) {
                    $query->where('masjid_survey_question_options.option_value_type', '=', 'radio');
                    $query->orWhere('masjid_survey_question_options.is_others', 1);
                })
                ->where('masjid_survey_questions.masjid_survey_questions_status', 1)
                ->groupBy('masjid_survey_questions.id')
                ->orderBy('masjid_survey_questions.id','ASC')
                ->select('masjid_survey_questions.*')
                ->get();


            $getPrefix = Request()->route()->getPrefix();
            $prefix = !empty($getPrefix)? $getPrefix : \Auth::user()->user_type;

            $data['prefix'] = $prefix;
            $data['page_title'] = $this->page_title;
            $data['summary_report'] = $all_data;
            $data['question_list'] = $question_list;


            #StaticReportingComplete
            $to_date = date('Y-m-d');

            $data['total_registered']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)->where('is_survey_complete',1)->count();
            $data['total_surveyor']= User::where('user_type','survey-staff')->where('status','active')->count();
            $data['total_district']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)->where('is_survey_complete',1)->distinct('masjid_district_id')->count('masjid_district_id');
            $data['total_upazila']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)->where('is_survey_complete',1)->distinct('masjid_upazila_id')->count('masjid_upazila_id');
            $data['today_registered']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)
                ->whereDate('created_at','>=', date('Y-m-d',strtotime('-1 days', strtotime($to_date))))
                ->whereDate('created_at','<=', $to_date)
                ->where('is_survey_complete',1)
                ->count();

            $data['weekly_registered']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)
                ->whereDate('created_at','>=', date('Y-m-d',strtotime('-6 days', strtotime($to_date))))
                ->whereDate('created_at','<=', $to_date)
                ->where('is_survey_complete',1)
                ->count();

            $data['monthly_registered']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)
                ->whereDate('created_at','>=', date('Y-m-d',strtotime('-29 days', strtotime($to_date))))
                ->whereDate('created_at','<=', $to_date)
                ->where('is_survey_complete',1)
                ->count();


            #StaticReportingDraft
            $data['total_registered_draft']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)->where('is_survey_complete',0)->count();
            $data['total_district_draft']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)->where('is_survey_complete',0)->distinct('masjid_district_id')->count('masjid_district_id');
            $data['total_upazila_draft']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)->where('is_survey_complete',0)->distinct('masjid_upazila_id')->count('masjid_upazila_id');
            $data['today_registered_draft']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)
                ->whereDate('created_at','>=', date('Y-m-d',strtotime('-1 days', strtotime($to_date))))
                ->whereDate('created_at','<=', $to_date)
                ->where('is_survey_complete',0)
                ->count();

            $data['weekly_registered_draft']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)
                ->whereDate('created_at','>=', date('Y-m-d',strtotime('-6 days', strtotime($to_date))))
                ->whereDate('created_at','<=', $to_date)
                ->where('is_survey_complete',0)
                ->count();

            $data['monthly_registered_draft']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)
                ->whereDate('created_at','>=', date('Y-m-d',strtotime('-29 days', strtotime($to_date))))
                ->whereDate('created_at','<=', $to_date)
                ->where('is_survey_complete',0)
                ->count();




            return view('reports.detail-report', $data);

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect(Request()->route()->getPrefix() . '/dashboard')->with('errormessage', $e->getMessage());
        }

    }
 /**
 * Admin Masjid Registration List
 * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
 */

    public function adminMasjidRegistrationList()
    {
        try {


            $getPrefix = Request()->route()->getPrefix();
            $prefix = !empty($getPrefix)? $getPrefix : \Auth::user()->user_type;

            #AllSurveyorList
            $data['all_surveyor']= User::where('user_type','survey-staff')->where('status','active')->get();
            #Districts
            $data['all_districts']= District::all();

            #UpazilaList
            if (isset($_REQUEST['district']) && !empty($_REQUEST['district'])) {
                $data['all_upazilas']= Upazila::where('district_id',$_REQUEST['district'])->get();
            }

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
                ->whereNotNull('profile_created_by')
                ->orderBy('updated_at', 'DESC')
                ->paginate(10);

                $upazila = isset($_REQUEST['upazila']) ? $_REQUEST['upazila'] : 0;
                $district = isset($_REQUEST['district']) ? $_REQUEST['district'] : 0;
                $surveyor = isset($_REQUEST['surveyor']) ? $_REQUEST['surveyor'] : 'all';

                $all_masjid_list->setPath(url($prefix . '/masjid/registration/list'));
                $pagination = $all_masjid_list->appends(['surveyor' => $surveyor, 'district' => $district, 'upazila' => $upazila])->render();

            }else{
                $all_masjid_list = MasjidProfile::whereNotNull('profile_created_by')->orderBy('updated_at', 'DESC')->paginate(10);
                $all_masjid_list->setPath(url($prefix . '/masjid/registration/list'));
                $pagination = $all_masjid_list->render();
            }


            $data['perPage'] = $all_masjid_list->perPage();
            $data['totalRecord'] = $all_masjid_list->total();
            $data['pagination'] = $pagination;
            $data['all_masjid_list'] = $all_masjid_list;
            $data['page_title'] = $this->page_title;

            $data['prefix'] = $prefix;
            $data['page_title'] = $this->page_title;

            return view('masjid.admin-list', $data);

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
           return redirect(Request()->route()->getPrefix() . '/dashboard')->with('errormessage', $e->getMessage());
        }

    }

    /**
     * Surveyor Masjid Registration List
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function surveyorMasjidRegistrationList()
    {
        try {


            $getPrefix = Request()->route()->getPrefix();
            $prefix = !empty($getPrefix) ? $getPrefix : Auth::user()->user_type ;

            if(isset($_REQUEST['status']) && !empty($_REQUEST['status'])) {

                $all_masjid_list = MasjidProfile::where(function ($query) {

                    $is_survey_complete =  isset($_REQUEST['status']) && ($_REQUEST['status']=='complete')?1:0;
                    $query->where(function ($q) use($is_survey_complete) {
                        $q->where('is_survey_complete', $is_survey_complete);
                    });
                    
                })
                ->where('profile_created_by',Auth::user()->id)
                ->orderBy('updated_at', 'DESC')
                ->paginate(10);

                $status = isset($_REQUEST['status']) ? $_REQUEST['status'] : '';
                $all_masjid_list->setPath(url($prefix . '/masjid/registration/list'));
                $pagination = $all_masjid_list->appends(['status' => $status])->render();

            }elseif(isset($_REQUEST['masjid_name']) && !empty($_REQUEST['masjid_name'])) {
                
                $all_masjid_list = MasjidProfile::where(function ($query) {
                    $query->where(function ($q) {
                        $q->where('masjid_name', 'LIKE', '%'.$_REQUEST['masjid_name'].'%');
                        $q->orWhere('masjid_name_bn','LIKE', '%'.$_REQUEST['masjid_name'].'%');
                    });  
                })
                ->where('profile_created_by',Auth::user()->id)
                ->orderBy('updated_at', 'DESC')
                ->paginate(10);

                $masjid_name = isset($_REQUEST['masjid_name']) ? $_REQUEST['masjid_name'] : '';
                $all_masjid_list->setPath(url($prefix . '/masjid/registration/list'));
                $pagination = $all_masjid_list->appends(['masjid_name' => $masjid_name])->render();

            }else{

                $all_masjid_list = MasjidProfile::where('profile_created_by',Auth::user()->id)->orderBy('updated_at', 'DESC')->paginate(10);
                $all_masjid_list->setPath(url($prefix . '/masjid/registration/list'));
                $pagination = $all_masjid_list->render();
            }


            
            $data['perPage'] = $all_masjid_list->perPage();
            $data['totalRecord'] = $all_masjid_list->total();
            $data['pagination'] = $pagination;
            $data['all_masjid_list'] = $all_masjid_list;
            $data['page_title'] = $this->page_title;

            $data['prefix'] = $prefix;
            $data['page_title'] = $this->page_title;

            return view('masjid.list', $data);

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect(Request()->route()->getPrefix() . '/masjid/registration/list')->with('errormessage', $e->getMessage());
        }

    }

    /**
     * Majid Profile Image Upload
     * if user meta data exist then update else insert user meta data.
     *
     * @param  Request $request
     * @return Response
     */
    public function majidProfileImageUpload(Request $request, $encrypt_masjid_id)
    {

        $v = Validator::make($request->all(), [

            'masjid_image' => 'required|image|mimes:jpeg,png,jpg|max:3072',
        ]);
        if ($v->fails()) {
            return redirect(Request()->route()->getPrefix() . '/masjid/survey/questions/' . $encrypt_masjid_id)->withErrors($v)->withInput();
        }

        try {

            $now = date('Y-m-d H:i:s');

            $image = $request->file('masjid_image');
            $img_location = $image->getRealPath();
            $img_ext = $image->getClientOriginalExtension();
            $masjid_image = MasjidProfile::uploadMasjidImage($img_location, $img_ext);

            if($masjid_image){
                $update_data['masjid_image'] = $masjid_image;
                MasjidProfile::where('id', base64_decode($encrypt_masjid_id))->update($update_data);
                System::EventLogWrite('Update Masjid Image By:' . \Auth::user()->id . '|Role:' . \Auth::user()->user_type, json_encode($update_data));
                return redirect(Request()->route()->getPrefix() . '/masjid/survey/questions/' . $encrypt_masjid_id)->with('message', "Masjid Image updated successfully");

            }else{
                return redirect(Request()->route()->getPrefix() . '/masjid/survey/questions/' . $encrypt_masjid_id)->with('errormessage', 'Image upload failed');
            }


        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect(Request()->route()->getPrefix() . '/masjid/survey/questions/' . $encrypt_masjid_id)->with('errormessage', $e->getMessage());
        }
    }

    /**
     * Majid Information Remove
     * if user meta data exist then update else insert user meta data.
     *
     * @param  Request masjid_id
     * @return Response
     */
    public function majidInformationRemove($masjid_id)
    {

        try {

            $now = date('Y-m-d H:i:s');
            if(\Auth::check()&& \Auth::user()->user_type=='admin'){

                MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_id)->delete();
                MasjidProfile::where('id', $masjid_id)->delete();
                System::EventLogWrite('Delete Masjid Info By:' . \Auth::user()->id . '|Role:' . \Auth::user()->user_type,'Remove');
                return "Successfully removed";

            }else return "You don't have permission";

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            \App\System::ErrorLogWrite($message);
            return $e->getMessage();
        }
    }

    /**
     * Masjid Details Information
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function masjidInformationDetails($encrypt_masjid_id)
    {
        try {
            $masjid_id = base64_decode($encrypt_masjid_id);

            $getPrefix = Request()->route()->getPrefix();
            $prefix = !empty($getPrefix)? $getPrefix : \Auth::user()->user_type;

            #Checking
            $masjid_info = MasjidProfile::where('id', $masjid_id)->first();
            if (!isset($masjid_info->id))
                throw new \Exception('Invalid Masjid Info');

            if (isset($masjid_info->id) && (!empty($masjid_info->profile_created_by) && \Auth::user()->user_type == 'survey-staff' && $masjid_info->profile_created_by != \Auth::user()->id))
                throw new \Exception('You are not entry this information');

            $masjid_code = str_split($masjid_info->masjid_registration_no);

            $survey_question_with_option = MasjidSurveyQuestion::where('masjid_survey_questions_status', 1)
                ->join('masjid_survey_question_options', 'masjid_survey_questions.id', '=', 'masjid_survey_question_options.survey_questions_id')
                ->select('masjid_survey_questions.*', 'masjid_survey_questions.id as question_id', 'masjid_survey_question_options.*', 'masjid_survey_question_options.id as question_option_id')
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

            // return view('masjid.new-details', $data);
            return view('masjid.new', $data);

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect(Request()->route()->getPrefix() . '/masjid/registration/list')->with('errormessage', $e->getMessage());
        }
    }

    /**
     * Get District List By Divison
     * if user meta data exist then update else insert user meta data.
     *
     * @param  Request $division_id
     * @return
     */
    public function getDistrictListByDivison($division_id)
    {

        try {
            $list_option = "<option value=''>জেলা </option>";
            $districts_list = District::where('division_id',$division_id)->orderBy('district_code','asc')->get();

            if(count($districts_list)>0){
                foreach ($districts_list as $key =>$district)
                    $list_option .= "<option data-code='$district->district_code' value='$district->id'>$district->district_bn_name
                    -$district->district_code</option>";
            }

            return $list_option;

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            \App\System::ErrorLogWrite($message);
            return $list_option;
        }
    }

    /**
     * Get Upazila List By District
     * if user meta data exist then update else insert user meta data.
     *
     * @param  Request $district_id
     * @return
     */
    public function getUpazilaListByDistrict($district_id)
    {

        try {
            $list_option = "<option value=''>উপজেলা </option>";
            $upazilas_list = Upazila::where('district_id',$district_id)->orderBy('upazila_code','asc')->get();

            if(count($upazilas_list)>0){
                foreach ($upazilas_list as $key =>$upazila)
                    $list_option .= "<option data-code='$upazila->upazila_code' value='$upazila->id'>$upazila->upazila_bn_name
                    -$upazila->upazila_code</option>";
            }

            return $list_option;

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            \App\System::ErrorLogWrite($message);
            return $list_option;
        }
    }

    /**
     * Get Union List By Upazila
     * if user meta data exist then update else insert user meta data.
     *
     * @param  Request $upazila_id
     * @return
     */
    public function getUnionListByUpazila($upazila_id)
    {

        try {
            $list_option = "<option value=''>ইউনিয়ন </option>";
            $union_list = Union::where('upazilla_id',$upazila_id)->orderBy('unions_code','asc')->get();

            if(count($union_list)>0){
                foreach ($union_list as $key =>$union)
                    $list_option .= "<option data-code='$union->unions_code' value='$union->id'>$union->unions_bn_name
                    -$union->unions_code</option>";
            }

            return $list_option;

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            \App\System::ErrorLogWrite($message);
            return $list_option;
        }
    }


    /**
     * masjidProviderInfoSubmit
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function masjidProviderInfoSubmit(Request $request, $encrypt_masjid_id)
    {
        try {

            $validator = Validator::make($request->all(), [
                'masjid_info_provider_name' => 'required',
                'masjid_info_provider_mobile' => 'required|numeric',
                'masjid_bank_acc_name' => 'required_if:is_masjid_bank_acc,1',
                'masjid_bank_acc_number' => 'required_if:is_masjid_bank_acc,1',
                'masjid_bank_name' => 'required_if:is_masjid_bank_acc,1',
                'masjid_bank_branch_name' => 'required_if:is_masjid_bank_acc,1',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }


            $masjid_id = base64_decode($encrypt_masjid_id);
            $getPrefix = Request()->route()->getPrefix();
            $prefix = !empty($getPrefix)? $getPrefix : \Auth::user()->user_type;

            $check_registration = MasjidProfile::where('id', $masjid_id)->first();

            $masjid_profile['masjid_info_provider_name'] = $request->input('masjid_info_provider_name');
            $masjid_profile['masjid_info_provider_mobile'] = $request->input('masjid_info_provider_mobile');
            $masjid_profile['masjid_info_provider_nid'] = $request->input('masjid_info_provider_nid');
            $masjid_profile['masjid_info_provider_address'] = $request->input('masjid_info_provider_address');

            if($request->input('is_masjid_bank_acc')==1){
                $masjid_profile['is_masjid_bank_acc'] = $request->input('is_masjid_bank_acc');
                $masjid_profile['masjid_bank_acc_name'] = $request->input('masjid_bank_acc_name');
                $masjid_profile['masjid_bank_acc_number'] = $request->input('masjid_bank_acc_number');
                $masjid_profile['masjid_bank_name'] = $request->input('masjid_bank_name');
                $masjid_profile['masjid_bank_branch_name'] = $request->input('masjid_bank_branch_name');
            }


            $profile_update = MasjidProfile::where('id', $masjid_id)->update($masjid_profile);

            return redirect(Request()->route()->getPrefix() . '/masjid/survey/questions/' . $encrypt_masjid_id);


        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect(Request()->route()->getPrefix() . '/masjid/registration')->with('errormessage', $e->getMessage());
        }
    }



    /**
     * Masjid Question Position
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function masjidQuestionPosition()
    {
        try {

            $getPrefix = Request()->route()->getPrefix();
            $prefix = !empty($getPrefix)? $getPrefix : \Auth::user()->user_type;

            $survey_question_info = MasjidSurveyQuestion::where('masjid_survey_questions_status', 1)
                ->where(function($query){
                    if(isset($_GET['question_type']) && ($_GET['question_type'] != 'all')){
                        $query->where(function ($q){
                            $q->where('survey_questions_type', $_GET['question_type']);
                        });
                    }
                })
                ->orderBy('survey_questions_position','ASC')
                ->get();

            $data['prefix'] = $prefix;
            $data['survey_question_info'] = $survey_question_info;

            return view('position.position', $data);

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect(Request()->route()->getPrefix() . '/masjid/registration/list')->with('errormessage', $e->getMessage());
        }
    }


    /********************************************
    ## PositionUpdate
    *********************************************/
    public function PositionUpdate(Request $request)
    {
        $v = \Validator::make($request->all(), [
            'all_id' => 'required'
        ]);

        if($v->passes()){

            try{

                $now = date('Y-m-d H:i:s');

                $all_id=$request->input('all_id');


                foreach ($all_id as $key => $select_id) {


                    $position_update = \DB::table('masjid_survey_questions')
                        ->where('id',$select_id)
                        ->update(array(
                            'survey_questions_position' =>$key+1,
                            'updated_at' => $now
                        ));

                }

                \App\System::EventLogWrite('update,masjid_survey_questions',json_encode($all_id));
                return redirect()->back()->with('message','Content Position Updated Successfully');

            }catch (\Exception $e){

                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                return redirect()->back()->with('errormessage','Something wrong happend content update');
            }

        }else return redirect()->back()->withErrors($v)->withInput();
    }



    /**
     * Masjid Question Position
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function masjidQuestionOptionPosition()
    {
        try {

            $getPrefix = Request()->route()->getPrefix();
            $prefix = !empty($getPrefix)? $getPrefix : \Auth::user()->user_type;

            $survey_question_info = MasjidSurveyQuestion::where('masjid_survey_questions_status', 1)
                ->orderBy('survey_questions_position','ASC')
                ->get();

            if(isset($_GET['question']) && !empty($_GET['question'])){

                $survey_question_option_info =  \DB::table('masjid_survey_question_options')
                    ->where(function($query){
                        if(isset($_GET['question']) && ($_GET['question'] != 'all')){
                            $query->where(function ($q){
                                $q->where('survey_questions_id', $_GET['question']);
                            });
                        }
                    })
                    ->orderBy('survey_questions_option_position','ASC')
                    ->get();
                $data['survey_question_option_info'] = $survey_question_option_info;

            }

            $data['prefix'] = $prefix;
            $data['survey_question_info'] = $survey_question_info;

            return view('position.question-option-position', $data);

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect(Request()->route()->getPrefix() . '/masjid/registration/list')->with('errormessage', $e->getMessage());
        }
    }


    /********************************************
    ## masjidQuestionOptionPositionUpdate
    *********************************************/
    public function masjidQuestionOptionPositionUpdate(Request $request)
    {
        $v = \Validator::make($request->all(), [
            'all_id' => 'required'
        ]);

        if($v->passes()){

            try{

                $now = date('Y-m-d H:i:s');

                $all_id=$request->input('all_id');


                foreach ($all_id as $key => $select_id) {


                    $position_update = \DB::table('masjid_survey_question_options')
                        ->where('id',$select_id)
                        ->update(array(
                            'survey_questions_option_position' =>$key+1,
                            'updated_at' => $now
                        ));

                }

                \App\System::EventLogWrite('update,masjid_survey_question_options',json_encode($all_id));
                return redirect()->back()->with('message','Content Position Updated Successfully');

            }catch (\Exception $e){

                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                return redirect()->back()->with('errormessage','Something wrong happend content update');
            }

        }else return redirect()->back()->withErrors($v)->withInput();
    }




}

<?php

namespace App\Http\Controllers\Masjid;

use App\User;
use App\System;
use App\Model\Union;
use App\Model\Upazila;
use App\Model\District;
use App\Model\MasjidProfile;
use Illuminate\Http\Request;
use App\Exports\MasjidExport;
use App\Model\MasjidSurveyQuestion;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Model\MasjidSurveyQuestionAnswer;

class SupervisorController extends Controller
{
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
     * District SuperVisor Dashbaord
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function districtSupervisorDashboard(){
        $to_date = date('Y-m-d');
       
        $data['total_survey']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)
                                    ->where('masjid_district_id',Auth::user()->user_district_id)->count();
        $data['total_registered']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)->where('is_survey_complete',1)
                                    ->where('masjid_district_id',Auth::user()->user_district_id)->count();
        $data['total_draft']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)->where('is_survey_complete',0)
                                    ->where('masjid_district_id',Auth::user()->user_district_id)->count();
        $data['total_upazila']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)->distinct('masjid_upazila_id')
                                 ->where('masjid_district_id',Auth::user()->user_district_id)->count('masjid_upazila_id');
        $data['total_union']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)->distinct('masjid_union_id')
                                 ->where('masjid_district_id',Auth::user()->user_district_id)->count('masjid_union_id');
        $data['today_registered']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)
            ->whereDate('created_at','>=', date('Y-m-d',strtotime('-1 days', strtotime($to_date))))
            ->whereDate('created_at','<=', $to_date)
            ->where('masjid_district_id',Auth::user()->user_district_id)
            ->count();

        $data['monthly_registered']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)
            ->whereDate('created_at','>=', date('Y-m-d',strtotime('-29 days', strtotime($to_date))))
            ->whereDate('created_at','<=', $to_date)
            ->where('masjid_district_id',Auth::user()->user_district_id)
            ->count();

        $data['page_title'] = $this->page_title;

        return view('dashboard.district-supervisor-dashboard', $data);
    }

    /**
     * District Masjid Registration List
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function distrcitSupervisorMasjidListList()
    {
        try {

            $getPrefix = Request()->route()->getPrefix();
            $prefix = !empty($getPrefix) ? $getPrefix : (\Auth::check() ? \Auth::user()->user_type : '');

            #AllSurveyorList
            $data['all_surveyor']= User::where('user_type','survey-staff')->where('user_district_id',Auth::user()->user_district_id)->where('status','active')->get();
            #Districts
            $data['all_upazilas']= Upazila::where('district_id',Auth::user()->user_district_id)->get();

            #UpazilaList
            if (isset($_REQUEST['upazila']) && !empty($_REQUEST['upazila'])) {
                $data['all_unions']= Union::where('upazilla_id',$_REQUEST['upazila'])->get();
            }

            if (isset($_REQUEST['surveyor']) || isset($_REQUEST['union']) || isset($_REQUEST['upazila'])) {

                $all_masjid_list = MasjidProfile::where(function ($query) {

                    if (isset($_REQUEST['surveyor']) && !empty($_REQUEST['surveyor']) && $_REQUEST['surveyor'] != 'all') {
                        $query->where(function ($q) {
                            $q->where('profile_created_by', $_REQUEST['surveyor']);
                        });
                    }
                    if (isset($_REQUEST['union']) && !empty($_REQUEST['union'])) {

                        $query->where(function ($q) {
                            $q->where('masjid_union_id', $_REQUEST['union']);
                        });
                    }

                    if (isset($_REQUEST['upazila']) && !empty($_REQUEST['upazila']) ) {
                        $query->where(function ($q) {
                            $q->where('masjid_upazila_id', $_REQUEST['upazila']);
                        });
                    }
                })
                ->where('masjid_district_id',Auth::user()->user_district_id)
                ->where('is_survey_complete',1)
                ->orderBy('updated_at', 'DESC')
                ->paginate(10);

                $upazila = isset($_REQUEST['upazila']) ? $_REQUEST['upazila'] : 0;
                $union = isset($_REQUEST['union']) ? $_REQUEST['union'] : 0;
                $surveyor = isset($_REQUEST['surveyor']) ? $_REQUEST['surveyor'] : 'all';

                $all_masjid_list->setPath(url($prefix . '/masjid/registration/list'));
                $pagination = $all_masjid_list->appends(['surveyor' => $surveyor, 'union' => $union, 'upazila' => $upazila])->render();

            }else{
                $all_masjid_list = MasjidProfile::where('masjid_district_id',Auth::user()->user_district_id)->where('is_survey_complete',1)->orderBy('updated_at', 'DESC')->paginate(10);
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

            return view('masjid.district-supervisor-list', $data);

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect(Request()->route()->getPrefix() . '/masjid/registration/list')->with('errormessage', $e->getMessage());
        }

    }

    /**
     * District Masjid Details Information
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function districtSupervisorMasjidInformationDetails($encrypt_masjid_id)
    {
        try {
            $masjid_id = base64_decode($encrypt_masjid_id);

            $getPrefix = Request()->route()->getPrefix();
            $prefix = !empty($getPrefix) ? $getPrefix : (\Auth::check() ? \Auth::user()->user_type : '');

            #Checking
            $masjid_info = MasjidProfile::where('id', $masjid_id)->first();
            if (!isset($masjid_info->id))
                throw new \Exception('Invalid Masjid Info');

            if (isset($masjid_info->id) && ($masjid_info->masjid_district_id !=Auth::user()->user_district_id))
                throw new \Exception('You are not authorize this information');

            if(isset($masjid_info->id) && ($masjid_info->review_by_district_supervisor==0)){
                $masjid_info->review_by_district_supervisor=1;
                $masjid_info->review_district_by=Auth::user()->id;
                $masjid_info->review_by_district_at=date('Y-m-d H:i:s');
                $masjid_info->save();
                $logmessage="Supervisor: ".Auth::user()->id." | Name: ".Auth::user()->name." | Masjid :".$masjid_info->masjid_registration_no." | District :". $masjid_info->masjid_district_name;
                System::CustomLogWritter('district-supervisor','district-supervisor',$logmessage);
            }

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
     * District Supervisor Masjid Excel Download
     * @return
     */
    public function DistrictSupervisorMasjidRegistrationListExcelExport()
    {
        try{

            $getPrefix= Request()->route()->getPrefix();
            $prefix = !empty($getPrefix)? $getPrefix : Auth::user()->user_type;

            if (isset($_REQUEST['surveyor']) || isset($_REQUEST['union']) || isset($_REQUEST['upazila'])) {

                $all_masjid_list = MasjidProfile::where(function ($query) {

                    if (isset($_REQUEST['surveyor']) && !empty($_REQUEST['surveyor']) && $_REQUEST['surveyor'] != 'all') {
                        $query->where(function ($q) {
                            $q->where('profile_created_by', $_REQUEST['surveyor']);
                        });
                    }
                    if (isset($_REQUEST['union']) && !empty($_REQUEST['union'])) {

                        $query->where(function ($q) {
                            $q->where('masjid_union_id', $_REQUEST['union']);
                        });
                    }

                    if (isset($_REQUEST['upazila']) && !empty($_REQUEST['upazila']) ) {
                        $query->where(function ($q) {
                            $q->where('masjid_upazila_id', $_REQUEST['upazila']);
                        });
                    }
                })
                ->where('masjid_district_id',Auth::user()->user_district_id)
                ->where('is_survey_complete',1)
                ->orderBy('updated_at', 'DESC')
                ->get();

            }else{
                $all_masjid_list = MasjidProfile::where('masjid_district_id',Auth::user()->user_district_id)->where('is_survey_complete',1)->orderBy('updated_at', 'DESC')->get();
            }

            $filename = 'district-masjid-list-'.time();
            return Excel::download(new MasjidExport($all_masjid_list), $filename.'.xlsx');

        }catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect(Request()->route()->getPrefix() . '/masjid/registration/list')->with('errormessage', $e->getMessage());
        }
    }


    /**
     * Upazila SuperVisor Dashbaord
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function upazilaSupervisorDashboard(){

        $to_date = date('Y-m-d');
        
        $data['total_registered']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)->where('is_survey_complete',1)
                                    ->where('masjid_upazila_id',Auth::user()->user_upazila_id)->count();
        $data['total_draft']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)->where('is_survey_complete',0)
                                    ->where('masjid_upazila_id',Auth::user()->user_upazila_id)->count();
        $data['total_survey']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)
                                    ->where('masjid_upazila_id',Auth::user()->user_upazila_id)->count();
        $data['total_union']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)->distinct('masjid_union_id')
                                 ->where('masjid_upazila_id',Auth::user()->user_upazila_id)->count('masjid_union_id');

        $data['today_registered']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)
            ->whereDate('created_at','>=', date('Y-m-d',strtotime('-1 days', strtotime($to_date))))
            ->whereDate('created_at','<=', $to_date)
            ->where('masjid_upazila_id',Auth::user()->user_upazila_id)
            ->count();

        $data['weekly_registered']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)
            ->whereDate('created_at','>=', date('Y-m-d',strtotime('-6 days', strtotime($to_date))))
            ->whereDate('created_at','<=', $to_date)
            ->where('masjid_upazila_id', Auth::user()->id)
            ->count();

        $data['monthly_registered']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)
            ->whereDate('created_at','>=', date('Y-m-d',strtotime('-29 days', strtotime($to_date))))
            ->whereDate('created_at','<=', $to_date)
            ->where('masjid_upazila_id',Auth::user()->user_upazila_id)
            ->count();

        $data['page_title'] = $this->page_title;

        return view('dashboard.upazila-supervisor-dashboard', $data);
    }

    /**
     * Upazila Masjid Registration List
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function upazilaSupervisorMasjidListList()
    {
        try {

            $getPrefix = Request()->route()->getPrefix();
            $prefix = !empty($getPrefix) ? $getPrefix : (\Auth::check() ? \Auth::user()->user_type : '');

            #AllSurveyorList
            $data['all_surveyor']= User::where('user_type','survey-staff')->where('user_upazila_id',Auth::user()->user_upazila_id)->where('status','active')->get();
            #UnionList
            $data['all_unions']= Union::where('upazilla_id',Auth::user()->user_upazila_id)->get();


            if (isset($_REQUEST['surveyor']) || isset($_REQUEST['union']) || isset($_REQUEST['status'])) {

                $all_masjid_list = MasjidProfile::where(function ($query) {

                    if (isset($_REQUEST['surveyor']) && !empty($_REQUEST['surveyor']) && $_REQUEST['surveyor'] != 'all') {
                        $query->where(function ($q) {
                            $q->where('profile_created_by', $_REQUEST['surveyor']);
                        });
                    }
                    if (isset($_REQUEST['union']) && !empty($_REQUEST['union'])) {

                        $query->where(function ($q) {
                            $q->where('masjid_union_id', $_REQUEST['union']);
                        });
                    }

                    if (isset($_REQUEST['status']) && !empty($_REQUEST['status']) && $_REQUEST['status'] != 'all') {

                        $is_survey_complete =  isset($_REQUEST['status']) && ($_REQUEST['status']=='complete')?1:0;
                        $query->where(function ($q) use($is_survey_complete) {
                            $q->where('is_survey_complete', $is_survey_complete);
                        });
                    }

                    
                })
                ->where('masjid_upazila_id',Auth::user()->user_upazila_id)
                ->orderBy('updated_at', 'DESC')
                ->paginate(10);
            
                $status = isset($_REQUEST['status']) ? $_REQUEST['status'] : 'all';
                $union = isset($_REQUEST['union']) ? $_REQUEST['union'] : '';
                $surveyor = isset($_REQUEST['surveyor']) ? $_REQUEST['surveyor'] : 'all';

                $all_masjid_list->setPath(url($prefix . '/masjid/registration/list'));
                $pagination = $all_masjid_list->appends(['surveyor' => $surveyor, 'union' => $union, 'status' => $status])->render();

            }else{
                $all_masjid_list = MasjidProfile::where('masjid_upazila_id',Auth::user()->user_upazila_id)->orderBy('updated_at', 'DESC')->paginate(10);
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

            return view('masjid.upazila-supervisor-list', $data);

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect(Request()->route()->getPrefix() . '/masjid/registration/list')->with('errormessage', $e->getMessage());
        }

    }


    /**
     * Upazila Supervisor Masjid Excel Download
     * @return
     */
    public function UpazilaSupervisorMasjidRegistrationListExcelExport()
    {
        try{

            $getPrefix= Request()->route()->getPrefix();
            $prefix = !empty($getPrefix)? $getPrefix : Auth::user()->user_type;


            if (isset($_REQUEST['surveyor']) || isset($_REQUEST['union']) || isset($_REQUEST['status'])) {

                $all_masjid_list = MasjidProfile::where(function ($query) {

                    if (isset($_REQUEST['surveyor']) && !empty($_REQUEST['surveyor']) && $_REQUEST['surveyor'] != 'all') {
                        $query->where(function ($q) {
                            $q->where('profile_created_by', $_REQUEST['surveyor']);
                        });
                    }
                    if (isset($_REQUEST['union']) && !empty($_REQUEST['union'])) {

                        $query->where(function ($q) {
                            $q->where('masjid_union_id', $_REQUEST['union']);
                        });
                    }

                    if (isset($_REQUEST['status']) && !empty($_REQUEST['status']) && $_REQUEST['status'] != 'all') {

                        $is_survey_complete =  isset($_REQUEST['status']) && ($_REQUEST['status']=='complete')?1:0;
                        $query->where(function ($q) use($is_survey_complete) {
                            $q->where('is_survey_complete', $is_survey_complete);
                        });
                    }

                    
                })
                ->where('masjid_upazila_id',Auth::user()->user_upazila_id)
                ->orderBy('updated_at', 'DESC')
                ->get();
        

            }else{
                $all_masjid_list = MasjidProfile::where('masjid_upazila_id',Auth::user()->user_upazila_id)->orderBy('updated_at', 'DESC')->get();
            }

            $filename = 'upazila-masjid-list-'.time();
            return Excel::download(new MasjidExport($all_masjid_list), $filename.'.xlsx');

        }catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect(Request()->route()->getPrefix() . '/masjid/registration/list')->with('errormessage', $e->getMessage());
        }
    }

    /**
     * Upzila Masjid Details Information
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function upazilaSupervisorMasjidInformationDetails($encrypt_masjid_id)
    {
        try {
            $masjid_id = base64_decode($encrypt_masjid_id);

            $getPrefix = Request()->route()->getPrefix();
            $prefix = !empty($getPrefix) ? $getPrefix : (\Auth::check() ? \Auth::user()->user_type : '');

            #Checking
            $masjid_info = MasjidProfile::where('id', $masjid_id)->first();
            if (!isset($masjid_info->id))
                throw new \Exception('Invalid Masjid Info');

            if (isset($masjid_info->id) && ($masjid_info->masjid_district_id !=Auth::user()->user_district_id))
                throw new \Exception('You are not authorize this information');

            if(isset($masjid_info->id) && ($masjid_info->review_by_upazila_supervisor==0) && ($masjid_info->is_survey_complete==1)){
                $masjid_info->review_by_upazila_supervisor=1;
                $masjid_info->review_upazila_by=Auth::user()->id;
                $masjid_info->review_by_upazila_at=date('Y-m-d H:i:s');
                $masjid_info->save();
                $logmessage="UP Supervisor: ".Auth::user()->id." | Name: ".Auth::user()->name." | Masjid :".$masjid_info->masjid_registration_no." | Upazila :". $masjid_info->masjid_upazila_name;
                System::CustomLogWritter('upazila-supervisor','upazila-supervisor',$logmessage);
            }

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
}

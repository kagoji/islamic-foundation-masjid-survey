<?php

namespace App\Http\Controllers\SurveyApp;

use Validator;
use App\System;
use App\Model\Union;
use App\Model\Upazila;
use App\Model\District;
use App\Model\Division;
use App\Model\MasjidProfile;
use Illuminate\Http\Request;
use App\Model\MasjidSurveyQuestion;
use App\Http\Controllers\Controller;
use App\Traits\HasRoleAndPermission;
use App\Model\MasjidSurveyQuestionAnswer;



class SurveyAppMasjidController extends Controller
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
     * App Majisjid Registration Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function AppMasjidRegistrationPage()
    {
        $getPrefix= Request()->route()->getPrefix();

        $data['all_divisions'] = Division::all();

        $data['prefix'] = $getPrefix;
        $data['page_title'] = $this->page_title;
        return view('survey-app.pages.masjid-reg', $data);
    }

    /**
     * App Masjid Registration Submit
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function AppMasjidRegistrationSubmit(Request $request)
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
            return redirect('/app/survey-app/masjid/survey/questions/' . $encrypt_masjid_id);


        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/app/survey-app/masjid/registration')->with('errormessage', $e->getMessage());
        }
    }

    /**
     * App Masjid Survey Question Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function AppMasjidSurveyQuestionPage($encrypt_masjid_id)
    {
        try {
            $masjid_id = base64_decode($encrypt_masjid_id);

            $getPrefix = Request()->route()->getPrefix();


            #Checking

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


            $data['prefix'] = $getPrefix;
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


            return view('survey-app.pages.app-question', $data);

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/app/survey-app/masjid/registration')->with('errormessage', $e->getMessage());
        }
    }
    /**
     * App Masjid Survey Question Submit
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function AppMasjidSurveyQuestionSubmit(Request $request, $encrypt_masjid_id)
    {
        try {


            $masjid_id = base64_decode($encrypt_masjid_id);
            $getPrefix = Request()->route()->getPrefix();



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


            return redirect('/app/survey-app/masjid/survey/questions/' . $encrypt_masjid_id)->with('message', 'Answer Saved Successfully.');

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/app/survey-app/masjid/survey/questions/' . $encrypt_masjid_id)->with('errormessage', $e->getMessage());
        }
    }

    /**
     * App MasjidProviderInfoSubmit
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function AppMasjidProviderInfoSubmit(Request $request, $encrypt_masjid_id)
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

            return redirect('/app/survey-app/masjid/survey/questions/' . $encrypt_masjid_id);


        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/app/survey-app/masjid/registration')->with('errormessage', $e->getMessage());
        }
    }

    /**
     * App Masjid Details Information
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function AppMasjidInformationDetails($encrypt_masjid_id)
    {
        try {
            $masjid_id = base64_decode($encrypt_masjid_id);

            $prefix = Request()->route()->getPrefix();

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


            return view('survey-app.pages.app-details', $data);

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/app/survey-app/profile')->with('errormessage', $e->getMessage());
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
                    $list_option .= "<option data-code='$district->district_code' value='$district->id'>$district->district_bn_name</option>";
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
                    $list_option .= "<option data-code='$upazila->upazila_code' value='$upazila->id'>$upazila->upazila_bn_name</option>";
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
                    $list_option .= "<option data-code='$union->unions_code' value='$union->id'>$union->unions_bn_name</option>";
            }

            return $list_option;

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            \App\System::ErrorLogWrite($message);
            return $list_option;
        }
    }
}

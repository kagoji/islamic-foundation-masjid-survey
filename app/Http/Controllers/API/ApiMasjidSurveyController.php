<?php

namespace App\Http\Controllers\API;

use App\System;
use App\Model\Union;
use App\Model\Upazila;
use App\Model\District;
use App\Model\Division;
use App\Traits\APIResponse;
use App\Model\MasjidProfile;
use Illuminate\Http\Request;
use App\Model\MasjidSurveyQuestion;
use App\Http\Controllers\Controller;
use App\Http\Resources\MasjidListCollection;
use App\Model\Masjid;
use Illuminate\Support\Facades\Auth;
use App\Model\MasjidSurveyQuestionAnswer;
use Illuminate\Support\Facades\Validator;

class ApiMasjidSurveyController extends Controller
{
    use  APIResponse;
    /**
     * Class constructor.
     * get current route name for page title
     *
     * @param Request $request ;
     */
    public function __construct(Request $request)
    {
        //dd($request);
        $this->page_title = $request->route()->getName();
        $description = $request->route()->getAction();
        $this->page_desc = isset($description['desc']) ? $description['desc'] : $this->page_title;
        \App\System::AccessLogWrite();

    }

    /**
     * Masjid Registration Submit
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function MasjidRegistrationSubmit(Request $request)
    {
        try {

            $now = date('Y-m-d H:i:s');
            $validator = Validator::make($request->all(), [
                'digits' => 'required|numeric|digits_between:0,9',
                'division_id' => 'required',
                'district_id' => 'required',
                'upazila_id' => 'required',
                'union_id' => 'required',
                'masjid_image' => 'required|image|mimes:jpeg,png,jpg|max:5072',
                'majid_latitude' => 'required',
                'majid_longitude' => 'required',
            ]);
            if ($validator->fails()) {
                \App\System::APILogWrite($request->all(),$this->errorResponse($validator->errors(),400,$now));
                return $this->errorResponse($validator->errors(),400,$now);
            }

            $masjid_registration = $request->digits;

            $existiing_count = MasjidProfile::where('masjid_division_id',$request->division_id)
            ->where('masjid_district_id',$request->district_id)
            ->where('masjid_upazila_id',$request->upazila_id)
            ->where('masjid_union_id',$request->union_id)->count();

            $masjid_number = str_pad(($existiing_count+1), 4, '0', STR_PAD_LEFT);
            $masjid_registration = $masjid_registration.$masjid_number;


            #DistrcitAndUpzila
            $district = substr($masjid_registration, 0, 2);
            $upazila = substr($masjid_registration, 2, 3);

            $division_info = Division::where('id', 'LIKE', $request->division_id)->first();
            $district_info = District::where('id', 'LIKE', $request->district_id)->first();
            $upazila_info = Upazila::where('id', 'LIKE', $request->upazila_id)->first();
            $union_info = Union::where('id', 'LIKE', $request->union_id)->first();

            #MasjidImageUpload
            $image = $request->file('masjid_image');
            $img_location = $image->getRealPath();
            $img_ext = $image->getClientOriginalExtension();
            $masjid_image = MasjidProfile::uploadMasjidImage($img_location, $img_ext);

            if($masjid_image){
                System::EventLogWrite('Add Masjid Image By:' . $request->user->id . '|Role:' . $request->user->user_type, asset($masjid_image));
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
            $masjid_profile['profile_created_by'] = $request->user->id;
            $masjid_profile['profile_creator_name'] = $request->user->name;

            $masjid_profile_insert = MasjidProfile::firstOrCreate(
                [
                    'masjid_registration_no' => $masjid_profile['masjid_registration_no']
                ],
                $masjid_profile
            );

            $masjid_profile_insert->masjid_image = asset($masjid_profile_insert->masjid_image);
            #MasjidBasicInfoInsert
            Masjid::masjidBasicLocationUpdate($masjid_profile_insert);

            \App\System::APILogWrite($request->all(),$this->successResponse($masjid_profile_insert,"Masjid Registration successfully completed",200,$now));
            return $this->successResponse($masjid_profile_insert,'Masjid Registration successfully completed',200,$now);


        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,401,$now));
            return $this->errorResponse($e->getMessage(),401,$now);
        }
    }

    /**
     * Masjid Survey Question And Answer
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function MasjidSurveyQuestionAndAnswer(Request $request,$masjid_id)
    {
        try {
           
            #Checking
            $now = date('Y-m-d H:i:s');
            $masjid_info = MasjidProfile::where('id', $masjid_id)->where('masjid_status', 1)->first();
            if (!isset($masjid_info->id))
                throw new \Exception('Invalid Masjid Info');

            if (isset($masjid_info->id) && (!empty($masjid_info->profile_created_by) && $request->user->user_type == 'survey-staff' && $masjid_info->profile_created_by != $request->user->id))
                throw new \Exception('You are not entry this information');


            $survey_question_with_option = MasjidSurveyQuestion::where('masjid_survey_questions_status', 1)
                ->join('masjid_survey_question_options', 'masjid_survey_questions.id', '=', 'masjid_survey_question_options.survey_questions_id')
                ->select('masjid_survey_questions.*', 'masjid_survey_questions.id as question_id', 'masjid_survey_question_options.*', 'masjid_survey_question_options.id as question_option_id')
                //->orderBy('masjid_survey_questions.id','ASC')
                ->orderBy('masjid_survey_questions.survey_questions_position','ASC')
                ->get();

            #QuestionByTab
            $question_collection = collect($survey_question_with_option)->groupBy('survey_questions_type');
            $masjid_profile_collection = isset($question_collection['masjid_profile'])?collect($question_collection['masjid_profile'])->groupBy('survey_questions_id'):[];
            $masjid_staff_collection = isset($question_collection['masjid_staff'])?collect($question_collection['masjid_staff'])->groupBy('survey_questions_id'):[];
            $masjid_committee_collection = isset($question_collection['masjid_committee'])? collect($question_collection['masjid_committee'])->groupBy('survey_questions_id'):[];
            $masjid_imam_collection = isset($question_collection['masjid_imam'])?collect($question_collection['masjid_imam'])->groupBy('survey_questions_id'):[];
            $masjid_muazzin_collection = isset($question_collection['masjid_muazzin'])? collect($question_collection['masjid_muazzin'])->groupBy('survey_questions_id'):[];
            $masjid_khatib_collection = isset($question_collection['masjid_khatib'])?collect($question_collection['masjid_khatib'])->groupBy('survey_questions_id'):[];
    

            #AllAbswered_question
            $masjid_profile_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_profile')->get()->toArray();
            $masjid_staff_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_staff')->get()->toArray();
            $masjid_committee_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_committee')->get()->toArray();
            $masjid_khatib_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_khatib')->get()->toArray();
            $masjid_imam_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_imam')->get()->toArray();
            $masjid_muazzin_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_muazzin')->get()->toArray();


            $data['masjid_info'] = $masjid_info;
            $data['masjid_profile']=Masjid::masjidQuestionAndAnswerCollection($masjid_profile_collection,$masjid_profile_answer_list);
            $data['masjid_staff']=Masjid::masjidQuestionAndAnswerCollection($masjid_staff_collection,$masjid_staff_answer_list);
            $data['masjid_committee']=Masjid::masjidQuestionAndAnswerCollection($masjid_committee_collection,$masjid_committee_answer_list);
            $data['masjid_khatib']=Masjid::masjidQuestionAndAnswerCollection($masjid_khatib_collection,$masjid_khatib_answer_list);
            $data['masjid_imam']=Masjid::masjidQuestionAndAnswerCollection($masjid_imam_collection,$masjid_imam_answer_list);
            $data['masjid_muazzin']=Masjid::masjidQuestionAndAnswerCollection($masjid_muazzin_collection,$masjid_muazzin_answer_list);
            $data['masjid_bank']['is_masjid_bank_acc']= $masjid_info->is_masjid_bank_acc;
            $data['masjid_bank']['masjid_bank_acc_name']= $masjid_info->masjid_bank_acc_name;
            $data['masjid_bank']['masjid_bank_acc_number']= $masjid_info->masjid_bank_acc_number;
            $data['masjid_bank']['masjid_bank_name']= $masjid_info->masjid_bank_name;
            $data['masjid_bank']['masjid_bank_branch_name']= $masjid_info->masjid_bank_branch_name;
            $data['masjid_bank']['masjid_info_provider_name']= $masjid_info->masjid_info_provider_name;
            $data['masjid_bank']['masjid_info_provider_mobile']= $masjid_info->masjid_info_provider_mobile;
            $data['masjid_bank']['masjid_info_provider_nid']= $masjid_info->masjid_info_provider_nid;
            $data['masjid_bank']['masjid_info_provider_address']= $masjid_info->masjid_info_provider_address;
            $data['survey_complete_status']['masjid_profile']= count($masjid_profile_answer_list)>=43 ? 1:0;
            $data['survey_complete_status']['masjid_staff']= count($masjid_staff_answer_list)==6 ? 1:0;
            $data['survey_complete_status']['masjid_khatib']= count($masjid_khatib_answer_list)>=11 ? 1:0;
            $data['survey_complete_status']['masjid_imam']= count($masjid_imam_answer_list)>=12 ? 1:0;
            $data['survey_complete_status']['masjid_muazzin']= count($masjid_muazzin_answer_list)>=12 ? 1:0;
            $data['survey_complete_status']['masjid_committee']= count($masjid_committee_answer_list)>=13 ? 1:0;

            #BankInfo count
            $bankCount=0;
            !empty($data['masjid_bank']['is_masjid_bank_acc'])?$bankCount++:'';
            !empty($data['masjid_bank']['masjid_info_provider_name'])?$bankCount++:'';
            !empty($data['masjid_bank']['masjid_info_provider_mobile'])?$bankCount++:'';
            !empty($data['masjid_bank']['masjid_info_provider_nid'])?$bankCount++:'';
            !empty($data['masjid_bank']['masjid_info_provider_address'])?$bankCount++:'';
            $data['survey_complete_status']['masjid_bank']= $bankCount>=5 ? 1:0;

            \App\System::APILogWrite($request->all(),$this->successResponse($data,"Masjid Survey Question and Answer",200,$now));
            return $this->successResponse($data,'Masjid Survey Question and Answer',200,$now);

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,401,$now));
            return $this->errorResponse($e->getMessage(),401,$now);
        }
    }

    /**
     * Masjid Survey Question Answer Submit
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function MasjidSurveyQuestionAnswerSubmit(Request $request,$masjid_id)
    {
        try{
            $now = date('Y-m-d H:i:s');


            $validator = Validator::make($request->all(), [
                'masjid_question_type' => 'required|in:masjid_profile,masjid_staff,masjid_committee,masjid_khatib,masjid_imam,masjid_muazzin',
            ]);

            if ($validator->fails()) {
                \App\System::APILogWrite($request->all(),$this->errorResponse($validator->errors(),400,$now));
                return $this->errorResponse($validator->errors(),400,$now);
            }


            #Checking
            
            $masjid_info = MasjidProfile::where('id', $masjid_id)->where('masjid_status', 1)->first();
            if (!isset($masjid_info->id))
                throw new \Exception('Invalid Masjid Info');

            if (isset($masjid_info->id) && (!empty($masjid_info->profile_created_by) && $request->user->user_type == 'survey-staff' && $masjid_info->profile_created_by != $request->user->id))
                throw new \Exception('You are not entry this information');
            if(count($request->masjid_question_answer)>0){
                $get_all_data = Masjid::masjidQuestionAnswerInsert($request->masjid_question_type,$request->masjid_question_answer, $masjid_info);
                \App\System::APILogWrite($request->all(),$this->successResponse([],"Masjid Survey Answer successfully completed",200,$now));
                return $this->successResponse([],'Masjid Survey Answer successfully completed',200,$now);
            }else{
                return $this->errorResponse('Masjid Survey Answer data required',401,$now);
            }
            

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,401,$now));
            return $this->errorResponse($e->getMessage(),401,$now);
        }
    }

    /**
     * Masjid Survey BankAndOthersAnswer Submit
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function MasjidSurveyBankAndOthersAnswerSubmit(Request $request, $masjid_id)
    {
        try {

            $now = date('Y-m-d H:i:s');
            $validator = Validator::make($request->all(), [
                'is_masjid_bank_acc' => 'required',
                'masjid_info_provider_name' => 'required',
                'masjid_info_provider_mobile' => 'required|numeric',
                'masjid_info_provider_nid' => 'required|numeric',
                'masjid_info_provider_address' => 'required',
                'masjid_bank_acc_name' => 'required_if:is_masjid_bank_acc,1',
                'masjid_bank_acc_number' => 'required_if:is_masjid_bank_acc,1',
                'masjid_bank_name' => 'required_if:is_masjid_bank_acc,1',
                'masjid_bank_branch_name' => 'required_if:is_masjid_bank_acc,1',
            ]);

            if ($validator->fails()) {
                \App\System::APILogWrite($request->all(),$this->errorResponse($validator->errors(),400,$now));
                return $this->errorResponse($validator->errors(),400,$now);
            }

            $masjid_info = MasjidProfile::where('id', $masjid_id)->where('masjid_status', 1)->first();
            if (!isset($masjid_info->id))
                throw new \Exception('Invalid Masjid Info');

            if (isset($masjid_info->id) && (!empty($masjid_info->profile_created_by) && $request->user->user_type == 'survey-staff' && $masjid_info->profile_created_by != $request->user->id))
                throw new \Exception('You are not entry this information');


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

            \App\System::APILogWrite($request->all(),$this->successResponse($masjid_profile,"Masjid Bank Account and others information added",200,$now));
            return $this->successResponse($masjid_profile,'Masjid Bank Account and others information added',200,$now);


        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,401,$now));
            return $this->errorResponse($e->getMessage(),401,$now);
        }
    }

    /**
     * Masjid Survey Question Answer Submit
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function SurveyerHomePage(Request $request)
    {
        try{
            $now = date('Y-m-d H:i:s');
            $data['profile']= $request->user;

            $to_date = date('Y-m-d');
            $data['total_registered']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)
                                        ->where('profile_created_by',$request->user->id)->count();

            $data['today_registered']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)
                ->whereDate('created_at','>=', date('Y-m-d',strtotime('-1 days', strtotime($to_date))))
                ->whereDate('created_at','<=', $to_date)
                ->where('profile_created_by',$request->user->id)
                ->count();

            $data['weekly_registered']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)
                ->whereDate('created_at','>=', date('Y-m-d',strtotime('-6 days', strtotime($to_date))))
                ->whereDate('created_at','<=', $to_date)
                ->where('profile_created_by',$request->user->id)
                ->count();

            $data['monthly_registered']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)
                ->whereDate('created_at','>=', date('Y-m-d',strtotime('-29 days', strtotime($to_date))))
                ->whereDate('created_at','<=', $to_date)
                ->where('profile_created_by',$request->user->id)
                ->count();

            \App\System::APILogWrite($request->all(),$this->successResponse($data,"Masjid Survey home page",200,$now));
            return $this->successResponse($data,'Masjid Survey home page',200,$now);
        

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,401,$now));
            return $this->errorResponse($e->getMessage(),401,$now);
        }
    }

    /**
     * Masjid Survey Question Answer Submit
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function SurveyerMasjidList(Request $request)
    {
        try{
            $now = date('Y-m-d H:i:s');
            
            $limit = isset($_REQUEST['limit']) && !empty($_REQUEST['limit'])?$_REQUEST['limit']:8;
            
            if(isset($_REQUEST['search']) && !empty($_REQUEST['search'])){
                
                $all_masjid_list = MasjidProfile::where(function ($query) {
                    $search= $_REQUEST['search'];
                    $query->where('masjid_name', 'LIKE', "%$search%");
                    $query->orWhere('masjid_registration_no', 'LIKE', "%$search%");
                })->where('profile_created_by',$request->user->id)->orderBy('updated_at', 'DESC')->paginate($limit);
            }else{
                $all_masjid_list = MasjidProfile::where('profile_created_by',$request->user->id)->orderBy('updated_at', 'DESC')->paginate($limit);
            }
            
            $data['total_survey_list'] = $all_masjid_list->total();
            $data['survey_masjid_list']= MasjidListCollection::collection($all_masjid_list);
            
            \App\System::APILogWrite($request->all(),$this->successResponse($data,"Masjid Survey list",200,$now));
            return $this->successResponse($data,'Masjid Survey list',200,$now);
        

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,401,$now));
            return $this->errorResponse($e->getMessage(),401,$now);
        }
    }

    /**
     * Masjid Profile Image Change
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function MasjidProfileImageUpdateSubmit(Request $request,$masjid_id)
    {
        try {

            $now = date('Y-m-d H:i:s');
            $validator = Validator::make($request->all(), [
                'masjid_image' => 'required|image|mimes:jpeg,png,jpg|max:5072',
            ]);

            if ($validator->fails()) {
                \App\System::APILogWrite($request->all(),$this->errorResponse($validator->errors(),400,$now));
                return $this->errorResponse($validator->errors(),400,$now);
            }

            $masjid_info = MasjidProfile::where('id', $masjid_id)->where('masjid_status', 1)->first();
            if (!isset($masjid_info->id))
                throw new \Exception('Invalid Masjid Info');

            if (isset($masjid_info->id) && (!empty($masjid_info->profile_created_by) && $request->user->user_type == 'survey-staff' && $masjid_info->profile_created_by != $request->user->id))
                throw new \Exception('You are not entry this information');



            #MasjidImageUpload
            $image = $request->file('masjid_image');
            $img_location = $image->getRealPath();
            $img_ext = $image->getClientOriginalExtension();
            $masjid_image = MasjidProfile::uploadMasjidImage($img_location, $img_ext);

            if($masjid_image){
                System::EventLogWrite('Add Masjid Image By:' . $request->user->id . '|Role:' . $request->user->user_type, asset($masjid_image));
            }else{
                throw new \Exception('Masjid Image Upload failed');
            }

            $masjid_info->masjid_image = $masjid_image;
            $masjid_info->save();

            $data['masjid_image'] = asset($masjid_image);
        
        
            \App\System::APILogWrite($request->all(),$this->successResponse($data,"Masjid Image updated successfully completed",200,$now));
            return $this->successResponse($data,'Masjid Image updated successfully completed',200,$now);


        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,401,$now));
            return $this->errorResponse($e->getMessage(),401,$now);
        }
    }

    /**
     * Masjid Survey Status Update
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function MasjidSurveyStatusUpdate(Request $request,$masjid_id)
    {
        try {

            $now = date('Y-m-d H:i:s');

            $masjid_info = MasjidProfile::where('id', $masjid_id)->where('masjid_status', 1)->first();
            if (!isset($masjid_info->id))
                throw new \Exception('Invalid Masjid Info');

            if (isset($masjid_info->id) && (!empty($masjid_info->profile_created_by) && $request->user->user_type == 'survey-staff' && $masjid_info->profile_created_by != $request->user->id))
                throw new \Exception('You are not entry this information');

            #AllAbswered_question
            $masjid_profile_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_profile')->count();
            $masjid_staff_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_staff')->count();
            $masjid_committee_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_committee')->count();
            $masjid_khatib_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_khatib')->count();
            $masjid_imam_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_imam')->count();
            $masjid_muazzin_answer_list = MasjidSurveyQuestionAnswer::where('answer_masjid_profile_id', $masjid_info->id)->where('answer_questions_type', 'masjid_muazzin')->count();
            
            $survey_complete_status=0;
            #BankInfo count
            $bankCount=0;
            !empty($masjid_info->is_masjid_bank_acc)?$bankCount++:'';
            !empty($masjid_info->masjid_info_provider_name)?$bankCount++:'';
            !empty($masjid_info->masjid_info_provider_mobile)?$bankCount++:'';
            !empty($masjid_info->masjid_info_provider_nid)?$bankCount++:'';
            !empty($masjid_info->masjid_info_provider_address)?$bankCount++:'';
        

            if($masjid_profile_answer_list>=43){
                $data['survey_complete_status']['masjid_profile']=1;
                $survey_complete_status++;
            }else{
                $data['survey_complete_status']['masjid_profile']=0;
            }

            if($masjid_staff_answer_list==6){
                $data['survey_complete_status']['masjid_staff']=1;
                $survey_complete_status++;
            }else{
                $data['survey_complete_status']['masjid_staff']=0;
            }
            if($masjid_khatib_answer_list>=11){
                $data['survey_complete_status']['masjid_khatib']=1;
                $survey_complete_status++;
            }else{
                $data['survey_complete_status']['masjid_khatib']=0;
            }
            if($masjid_imam_answer_list>=12){
                $data['survey_complete_status']['masjid_imam']=1;
                $survey_complete_status++;
            }else{
                $data['survey_complete_status']['masjid_imam']=0;
            }
            if($masjid_muazzin_answer_list>=12){
                $data['survey_complete_status']['masjid_muazzin']=1;
                $survey_complete_status++;
            }else{
                $data['survey_complete_status']['masjid_muazzin']=0;
            }
            if($masjid_committee_answer_list>=13){
                $data['survey_complete_status']['masjid_committee']=1;
                $survey_complete_status++;
            }else{
                $data['survey_complete_status']['masjid_committee']=0;
            }


            if($bankCount>=5){
                $data['survey_complete_status']['masjid_bank']=1;
                $survey_complete_status++;
            }else{
                $data['survey_complete_status']['masjid_bank']=0;
            }


            #MasjidImageUpload
            
            if($survey_complete_status==7){
                System::EventLogWrite('Add Masjid Survey Completed By:' . $request->user->id . '|Role:' . $request->user->user_type, $survey_complete_status);
                $masjid_info->is_survey_complete = 1;
                $masjid_info->save();
                \App\System::APILogWrite($request->all(),$this->successResponse($data,"Masjid Survey Question and Answer",200,$now));
                return $this->successResponse($data,'Masjid Survey Question and Answer',200,$now);
            }else{
                System::APILogWrite($request->all(),$this->errorResponse($data,401,$now));
                return $this->errorResponse($data,401,$now);
            }


        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,401,$now));
            return $this->errorResponse($e->getMessage(),401,$now);
        }
    }


    

}

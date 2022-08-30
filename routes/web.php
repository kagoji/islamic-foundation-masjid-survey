<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


use App\Model\MasjidProfile;
use App\Exports\MasjidExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Route;
use App\Model\MasjidSurveyQuestionAnswer;


Route::get('/wwe', function () {
    //return view('welcome');

    // Read File
    /*$dec = "y89auwRe/8G0Nx2f/V8uSw==";
    $plain = "122112345";
    $enc_text = base64_encode($plain);
    $dec_text = base64_decode($enc_text);

    echo "Plain: " . $plain . "| Enc: " . $enc_text . ' |Dec: ' . $dec_text;*/
    //$all_masjid_list = MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status', 1)->orderBy('updated_at', 'DESC')->get();

    //return Excel::download(App\Exports\MasjidExport($all_masjid_list))->download('masjid.xlsx');

    //return Excel::download(new MasjidExport($all_masjid_list), 'inboundHistory.xlsx');

    //echo urlencode("Your My Sports 14 days On-demand pack successfully activated. Visit:  http://mysports.com.bd/ or dial 22222 to enjoy."); $all_masjid_list = MasjidSurveyQuestionAnswer::where('masjid_survey_question_answers.answer_question_id',$_REQUEST['search_question_id'])
    //$all_masjid_list = MasjidSurveyQuestionAnswer::where('masjid_survey_question_answers.answer_questions_type','masjid_staff')->get()->toArray();

    $all_masjid_list = MasjidSurveyQuestionAnswer::where('masjid_survey_question_answers.answer_questions_type','masjid_staff')
                    ->join('masjid_profiles','masjid_survey_question_answers.answer_masjid_profile_id','=','masjid_profiles.id')
                    ->select('masjid_profiles.*','masjid_survey_question_answers.*')
                    ->get()->toArray();

    echo "<pre>";
    print_r($all_masjid_list);
    echo "</pre>";






});

/*################
# Multi Group
##################*/

$groups = ['admin', 'admin-staff', 'survey-staff'];


#Login
Route::get('/', array('as' => 'signin-page', 'task' => 'view', 'uses' => 'SystemAuthController@authLogin'));
Route::get('/login', array('as' => 'signin', 'task' => 'view', 'uses' => 'SystemAuthController@authLogin'));
Route::post('/login', array('as' => 'signin', 'task' => 'view', 'uses' => 'SystemAuthController@authPostLogin'));


#ForgetPassword
Route::get('auth/forget/password', array('as' => 'Forgot Password', 'task' => 'view', 'uses' => 'SystemAuthController@forgetPasswordAuthPage'));
Route::post('auth/forget/password', array('as' => 'Forgot Password', 'task' => 'view', 'uses' => 'SystemAuthController@authForgotPasswordConfirm'));
Route::get('auth/forget/password/{user_id}/verify', array('as' => 'Forgot Password Verify', 'task' => 'view', 'uses' => 'SystemAuthController@authSystemForgotPasswordVerification'));
Route::post('auth/forget/password/{user_id}/verify', array('as' => 'New Password Submit', 'task' => 'view', 'uses' => 'SystemAuthController@authSystemNewPasswordPost'));

#404
Route::get('/404',function (){
    return view('auth.404');
});

/*################
# Admin Group
##################*/

Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function () {

    ##################
    ## Admin Middleware
    ##################

    Route::group(['channel' => 'admin', 'middleware' => ['is_role', 'is_permission']], function () {
        //Goes Admin Route
        Route::get('/dashboard', array('as' => 'Dashboard', 'task' => 'view', 'uses' => 'Masjid\MasjidController@masjidSurveyReportPage'));

        /*################
        # Profile
        ##################*/
        Route::get('/my/profile', array('as' => 'Profile', 'task' => 'view', 'uses' => 'AdminController@Profile'));
        Route::post('/profile/update', array('as' => 'Profile Update', 'task' => 'edit', 'uses' => 'AdminController@ProfileUpdate'));
        Route::post('/profile/image/update', array('as' => 'Profile Image Update', 'task' => 'edit', 'uses' => 'AdminController@ProfileImageUpdate'));
        Route::post('/profile/change/password', array('as' => 'User Change Password', 'task' => 'edit', 'uses' => 'AdminController@UserChangePassword'));


        #MasjidAdd
        Route::get('/masjid/registration', array('as' => 'Masjid Registration', 'task' => 'view', 'uses' => 'Masjid\MasjidController@masjidRegistrationPage'));
        Route::post('/masjid/registration', array('as' => 'Masjid Registration', 'task' => 'create', 'uses' => 'Masjid\MasjidController@masjidRegistrationSubmit'));
        Route::get('/masjid/survey/questions/{encrypt_masjid_id}', array('as' => 'Masjid Survey Questions', 'task' => 'create', 'uses' => 'Masjid\MasjidController@masjidSurveyQuestionPage'));
        Route::post('/masjid/survey/questions/{encrypt_masjid_id}', array('as' => 'Masjid Survey Questions', 'task' => 'create', 'uses' => 'Masjid\MasjidController@masjidSurveyQuestionSubmit'));
        Route::post('/masjid/survey/image-upload/{encrypt_masjid_id}', array('as' => 'Masjid Survey Image', 'task' => 'create', 'uses' => 'Masjid\MasjidController@majidProfileImageUpload'));
        Route::post('/masjid/provider/info/save/{encrypt_masjid_id}', array('as' => 'Masjid Provider Info', 'task' => 'create', 'uses' => 'Masjid\MasjidController@masjidProviderInfoSubmit'));

        #MajidList
        Route::get('/masjid/registration/list', array('as' => 'Masjid Registration List', 'task' => 'view', 'uses' => 'Masjid\MasjidController@adminMasjidRegistrationList'));

        #AjaxUpazilaList
        Route::get('/get-district/by-division-{division_id}', array('as' => 'Get District List', 'task' => 'view', 'uses' => 'Masjid\MasjidController@getDistrictListByDivison'));
        Route::get('/get-upazila/by-district-{district_id}', array('as' => 'Get Upazila List', 'task' => 'view', 'uses' => 'Masjid\MasjidController@getUpazilaListByDistrict'));
        Route::get('/get-union/by-upazila-{upazila_id}', array('as' => 'Get Union List', 'task' => 'view', 'uses' => 'Masjid\MasjidController@getUnionListByUpazila'));

        #masjid Delete
        Route::get('/masjid/delete/{masjid_id}', array('as' => 'Masjid Survey Delete', 'task' => 'delete', 'uses' => 'Masjid\MasjidController@majidInformationRemove'));

        #Masjid Detail
        Route::get('/masjid/details/information/{encrypt_masjid_id}', array('as' => 'Masjid Details Information', 'task' => 'view', 'uses' => 'Masjid\MasjidController@masjidInformationDetails'));


        #Report
        Route::get('/masjid/question/survey-reports', array('as' => 'MasjidQuestionSurveyReports', 'task' => 'view', 'uses' => 'Masjid\ReportingController@masjidQuestionReportPage'));

        #logout
        Route::get('auth/logout/{email}', array('as' => 'Logout', 'task' => 'view', 'uses' => 'SystemAuthController@authLogout'));

        #UserManagement
        Route::get('/user/management', array('as' => 'User Management', 'task' => 'view', 'uses' => 'AdminController@UserManagement'));
        #CreateUser
        Route::post('/user/create', array('as' => 'Create User', 'task' => 'create', 'uses' => 'AdminController@CreateUser'));
        #ChangeUserStatus
        Route::get('/change/user/status/{user_id}/{status}', array('as' => 'Change User Status', 'task' => 'edit', 'uses' => 'AdminController@changeUserStatus'));
        #UpdatePermission
        Route::post('/assign/permissions', array('as' => 'Assign Permissions to Role', 'task' => 'edit', 'uses' => 'PermissionController@assignPermissionsToRole'));

        #UserManagement
        Route::get('/user/profile/remove/{user_id}', array('as' => 'User Profile Remove', 'task' => 'delete', 'uses' => 'AdminController@userProfileRemovefromPanel'));


        #DownLoadExcel
        Route::get('/masjid-reports/list/excel-download', array('as' => 'Excel Masjid Report', 'task' => 'view', 'uses' => 'Masjid\ReportingController@masjidRegistrationListExcelExport'));

        #QuestionAnswerExcelReport
        Route::get('/masjid-question-answer-reports/list/excel-download', array('as' => 'Excel Masjid Question Answer Report', 'task' => 'view', 'uses' => 'Masjid\ReportingController@masjidQuestionAnswerExcelExport'));


        Route::get('/question/option/details/{answer_question_id}/{answer_option_id}', array('as' => 'Question Option Details', 'task' => 'delete', 'uses' => 'Masjid\ReportingController@questionOptionDetails'));

        Route::get('/question/option/details/pdf/{answer_question_id}/{answer_option_id}', array('as' => 'Question Option Details PDF', 'task' => 'delete', 'uses' => 'Masjid\ReportingController@questionOptionDetailsPDF'));

        Route::get('/single/masjid/details/information/{encrypt_masjid_id}', array('as' => 'Single Masjid Details Information', 'task' => 'view', 'uses' => 'Masjid\ReportingController@singleMasjidInformationDetails'));

        Route::get('/single/masjid/details/pdf/{encrypt_masjid_id}', array('as' => 'Single Masjid Details PDF', 'task' => 'view', 'uses' => 'Masjid\ReportingController@singleMasjidInformationDetailsPDF'));

        Route::get('/single/masjid/search/details', array('as' => 'Single Masjid Search Details', 'task' => 'view', 'uses' => 'Masjid\ReportingController@singleMasjidSearchDetails'));

        Route::get('/single/masjid/staff/details', array('as' => 'Single Masjid Staff Details', 'task' => 'view', 'uses' => 'Masjid\ReportingController@singleMasjidStaffDetails'));

        Route::get('/single/masjid/imam/details', array('as' => 'Single Masjid Imam Details', 'task' => 'view', 'uses' => 'Masjid\ReportingController@singleMasjidImamDetails'));

        Route::get('/single/masjid/khatib/details', array('as' => 'Single Masjid Khatib Details', 'task' => 'view', 'uses' => 'Masjid\ReportingController@singleMasjidKhatibDetails'));

        Route::get('/single/masjid/muazzin/details', array('as' => 'Single Masjid Muazzin Details', 'task' => 'view', 'uses' => 'Masjid\ReportingController@singleMasjidMuazzinDetails'));


        Route::get('/single/masjid/imam/details/pdf', array('as' => 'Single Masjid Imam Details PDF', 'task' => 'view', 'uses' => 'Masjid\ReportingController@singleMasjidImamDetailsPDF'));

        Route::get('/single/masjid/khatib/details/pdf', array('as' => 'Single Masjid Khatib Details PDF', 'task' => 'view', 'uses' => 'Masjid\ReportingController@singleMasjidKhatibDetailsPDF'));

        Route::get('/single/masjid/muazzin/details/pdf', array('as' => 'Single Masjid Muazzin Details PDF', 'task' => 'view', 'uses' => 'Masjid\ReportingController@singleMasjidMuazzinDetailsPDF'));

        Route::get('/question/position', array('as' => 'Question Position', 'task' => 'view', 'uses' => 'Masjid\MasjidController@masjidQuestionPosition'));

        Route::get('/question/position/update', array('as' => 'Question Position Update', 'task' => 'view', 'uses' => 'Masjid\MasjidController@PositionUpdate'));

        Route::get('/question/option/position', array('as' => 'Question Option Position', 'task' => 'view', 'uses' => 'Masjid\MasjidController@masjidQuestionOptionPosition'));

        Route::get('/question/option/position/update', array('as' => 'Question Option Position Update', 'task' => 'view', 'uses' => 'Masjid\MasjidController@masjidQuestionOptionPositionUpdate'));



    });

});

Route::group(['prefix' => 'admin-staff', 'middleware' => ['auth']], function () {

    #############################
    ## Admin-staff Middleware
    #############################

    Route::group(['channel' => 'admin-staff', 'middleware' => ['is_role', 'is_permission']], function () {

        Route::get('/dashboard', array('as' => 'Dashboard', 'task' => 'view', 'uses' => 'Masjid\MasjidController@masjidSurveyReportPage'));
        /*################
        # Profile
        ##################*/
        Route::get('/my/profile', array('as' => 'Profile', 'task' => 'view', 'uses' => 'AdminController@Profile'));
        Route::post('/profile/update', array('as' => 'Profile Update', 'task' => 'edit', 'uses' => 'AdminController@ProfileUpdate'));
        Route::post('/profile/image/update', array('as' => 'Profile Image Update', 'task' => 'edit', 'uses' => 'AdminController@ProfileImageUpdate'));
        Route::post('/profile/change/password', array('as' => 'User Change Password', 'task' => 'edit', 'uses' => 'AdminController@UserChangePassword'));

        #logout
        Route::get('auth/logout/{email}', array('as' => 'Logout', 'task' => 'view', 'uses' => 'SystemAuthController@authLogout'));

        #MajidList
        Route::get('/masjid/registration/list', array('as' => 'Masjid Registration List', 'task' => 'view', 'uses' => 'Masjid\MasjidController@adminMasjidRegistrationList'));

        #Masjid Detail
        Route::get('/masjid/details/information/{encrypt_masjid_id}', array('as' => 'Masjid Details Information', 'task' => 'view', 'uses' => 'Masjid\MasjidController@masjidInformationDetails'));


        #Report
        Route::get('/masjid/survey-reports', array('as' => 'MasjidSurveyReports', 'task' => 'view', 'uses' => 'Masjid\MasjidController@masjidSurveyReportPage'));

        #UserManagement
        Route::get('/user/management', array('as' => 'User Management', 'task' => 'view', 'uses' => 'AdminController@UserManagement'));
        #CreateUser
        Route::post('/user/create', array('as' => 'Create User', 'task' => 'create', 'uses' => 'AdminController@CreateUser'));
        #ChangeUserStatus
        Route::get('/change/user/status/{user_id}/{status}', array('as' => 'Change User Status', 'task' => 'edit', 'uses' => 'AdminController@changeUserStatus'));
        #UpdatePermission
        Route::post('/assign/permissions', array('as' => 'Assign Permissions to Role', 'task' => 'edit', 'uses' => 'PermissionController@assignPermissionsToRole'));

        #UserManagement
        Route::get('/user/profile/remove/{user_id}', array('as' => 'User Profile Remove', 'task' => 'delete', 'uses' => 'AdminController@userProfileRemovefromPanel'));

        #DownLoadExcel
        Route::get('/masjid-reports/list/excel-download', array('as' => 'Excel Masjid Report', 'task' => 'view', 'uses' => 'Masjid\ReportingController@masjidRegistrationListExcelExport'));


        #Report
        Route::get('/masjid/question/survey-reports', array('as' => 'MasjidQuestionSurveyReports', 'task' => 'view', 'uses' => 'Masjid\ReportingController@masjidQuestionReportPage'));

        #Mosjij Details
        Route::get('/single/masjid/details/information/{encrypt_masjid_id}', array('as' => 'Single Masjid Details Information', 'task' => 'view', 'uses' => 'Masjid\ReportingController@singleMasjidInformationDetails'));

        #Mosjij Details PDF
        Route::get('/single/masjid/details/pdf/{encrypt_masjid_id}', array('as' => 'Single Masjid Details PDF', 'task' => 'view', 'uses' => 'Masjid\ReportingController@singleMasjidInformationDetailsPDF'));

        #QuestionAnswerExcelReport
        Route::get('/masjid-question-answer-reports/list/excel-download', array('as' => 'Excel Masjid Question Answer Report', 'task' => 'view', 'uses' => 'Masjid\ReportingController@masjidQuestionAnswerExcelExport'));

         #AjaxUpazilaList
         Route::get('/get-district/by-division-{division_id}', array('as' => 'Get District List', 'task' => 'view', 'uses' => 'Masjid\MasjidController@getDistrictListByDivison'));
         Route::get('/get-upazila/by-district-{district_id}', array('as' => 'Get Upazila List', 'task' => 'view', 'uses' => 'Masjid\MasjidController@getUpazilaListByDistrict'));
         Route::get('/get-union/by-upazila-{upazila_id}', array('as' => 'Get Union List', 'task' => 'view', 'uses' => 'Masjid\MasjidController@getUnionListByUpazila'));


    });
});

//Route::group(['prefix' => 'survey-staff', 'middleware' => ['auth']], function () {

    #############################
    ## Survey-staff Middleware
    #############################

    Route::group(['prefix' => 'survey-staff','channel' => 'survey-staff', 'middleware' => ['auth','is_role']], function () {

        Route::get('/dashboard', array('as' => 'Dashboard', 'task' => 'view', 'uses' => 'AdminController@surveyStaffIndex'));
        /*################
        # Profile
        ##################*/
        Route::get('/my/profile', array('as' => 'Profile', 'task' => 'view', 'uses' => 'AdminController@Profile'));
        Route::post('/profile/update', array('as' => 'Profile Update', 'task' => 'edit', 'uses' => 'AdminController@ProfileUpdate'));
        Route::post('/profile/image/update', array('as' => 'Profile Image Update', 'task' => 'edit', 'uses' => 'AdminController@ProfileImageUpdate'));
        Route::post('/profile/change/password', array('as' => 'User Change Password', 'task' => 'edit', 'uses' => 'AdminController@UserChangePassword'));

        #logout
        Route::get('auth/logout/{email}', array('as' => 'Logout', 'task' => 'view', 'uses' => 'SystemAuthController@authLogout'));

        #MasjidAdd
        Route::get('/masjid/registration', array('as' => 'Masjid Registration', 'task' => 'view', 'uses' => 'Masjid\MasjidController@masjidRegistrationPage'));
        Route::post('/masjid/registration', array('as' => 'Masjid Registration', 'task' => 'create', 'uses' => 'Masjid\MasjidController@masjidRegistrationSubmit'));
        Route::get('/masjid/survey/questions/{encrypt_masjid_id}', array('as' => 'Masjid Survey Questions', 'task' => 'create', 'uses' => 'Masjid\MasjidController@masjidSurveyQuestionPage'));
        Route::post('/masjid/survey/questions/{encrypt_masjid_id}', array('as' => 'Masjid Survey Questions', 'task' => 'create', 'uses' => 'Masjid\MasjidController@masjidSurveyQuestionSubmit'));
        Route::post('/masjid/survey/image-upload/{encrypt_masjid_id}', array('as' => 'Masjid Survey Image', 'task' => 'create', 'uses' => 'Masjid\MasjidController@majidProfileImageUpload'));
        Route::post('/masjid/provider/info/save/{encrypt_masjid_id}', array('as' => 'Masjid Provider Info', 'task' => 'create', 'uses' => 'Masjid\MasjidController@masjidProviderInfoSubmit'));

        #MajidList
        Route::get('/masjid/registration/list', array('as' => 'Masjid Registration List', 'task' => 'view', 'uses' => 'Masjid\MasjidController@surveyorMasjidRegistrationList'));

        #Masjid Detail
        Route::get('/masjid/details/information/{encrypt_masjid_id}', array('as' => 'Masjid Details Information', 'task' => 'view', 'uses' => 'Masjid\MasjidController@masjidInformationDetails'));

         #AjaxUpazilaList
         Route::get('/get-district/by-division-{division_id}', array('as' => 'Get District List', 'task' => 'view', 'uses' => 'Masjid\MasjidController@getDistrictListByDivison'));
         Route::get('/get-upazila/by-district-{district_id}', array('as' => 'Get Upazila List', 'task' => 'view', 'uses' => 'Masjid\MasjidController@getUpazilaListByDistrict'));
         Route::get('/get-union/by-upazila-{upazila_id}', array('as' => 'Get Union List', 'task' => 'view', 'uses' => 'Masjid\MasjidController@getUnionListByUpazila'));

        #Mosjij Details PDF
        Route::get('/single/masjid/details/pdf/{encrypt_masjid_id}', array('as' => 'Single Masjid Details PDF', 'task' => 'view', 'uses' => 'Masjid\ReportingController@singleMasjidInformationDetailsPDF'));

    });
    #############################
    ## District-supervisor Middleware
    #############################

    Route::group(['prefix' => 'district-supervisor','channel' => 'district-supervisor', 'middleware' => ['auth','is_role']], function () {

        Route::get('/dashboard', array('as' => 'Dashboard', 'task' => 'view', 'uses' => 'Masjid\SupervisorController@districtSupervisorDashboard'));
        /*################
        # Profile
        ##################*/
        Route::get('/my/profile', array('as' => 'Profile', 'task' => 'view', 'uses' => 'AdminController@Profile'));
        Route::post('/profile/update', array('as' => 'Profile Update', 'task' => 'edit', 'uses' => 'AdminController@ProfileUpdate'));
        Route::post('/profile/image/update', array('as' => 'Profile Image Update', 'task' => 'edit', 'uses' => 'AdminController@ProfileImageUpdate'));
        Route::post('/profile/change/password', array('as' => 'User Change Password', 'task' => 'edit', 'uses' => 'AdminController@UserChangePassword'));

        #logout
        Route::get('auth/logout/{email}', array('as' => 'Logout', 'task' => 'view', 'uses' => 'SystemAuthController@authLogout'));

        #DownLoadExcel
        Route::get('/masjid-reports/list/excel-download', array('as' => 'Excel Masjid Report', 'task' => 'view', 'uses' => 'Masjid\SupervisorController@DistrictSupervisorMasjidRegistrationListExcelExport'));


        #MajidList
        Route::get('/masjid/registration/list', array('as' => 'Masjid Registration List', 'task' => 'view', 'uses' => 'Masjid\SupervisorController@distrcitSupervisorMasjidListList'));

        #Masjid Detail
        Route::get('/masjid/details/information/{encrypt_masjid_id}', array('as' => 'Masjid Details Information', 'task' => 'view', 'uses' => 'Masjid\SupervisorController@districtSupervisorMasjidInformationDetails'));

         #AjaxUpazilaList
         Route::get('/get-district/by-division-{division_id}', array('as' => 'Get District List', 'task' => 'view', 'uses' => 'Masjid\MasjidController@getDistrictListByDivison'));
         Route::get('/get-upazila/by-district-{district_id}', array('as' => 'Get Upazila List', 'task' => 'view', 'uses' => 'Masjid\MasjidController@getUpazilaListByDistrict'));
         Route::get('/get-union/by-upazila-{upazila_id}', array('as' => 'Get Union List', 'task' => 'view', 'uses' => 'Masjid\MasjidController@getUnionListByUpazila'));

        #Mosjij Details PDF
        Route::get('/single/masjid/details/pdf/{encrypt_masjid_id}', array('as' => 'Single Masjid Details PDF', 'task' => 'view', 'uses' => 'Masjid\ReportingController@singleMasjidInformationDetailsPDF'));

    });

    ####################################
    ## Upazila-supervisor Middleware
    ####################################

    Route::group(['prefix' => 'upazila-supervisor','channel' => 'upazila-supervisor', 'middleware' => ['auth','is_role']], function () {

        Route::get('/dashboard', array('as' => 'Dashboard', 'task' => 'view', 'uses' => 'Masjid\SupervisorController@upazilaSupervisorDashboard'));
        /*################
        # Profile
        ##################*/
        Route::get('/my/profile', array('as' => 'Profile', 'task' => 'view', 'uses' => 'AdminController@Profile'));
        Route::post('/profile/update', array('as' => 'Profile Update', 'task' => 'edit', 'uses' => 'AdminController@ProfileUpdate'));
        Route::post('/profile/image/update', array('as' => 'Profile Image Update', 'task' => 'edit', 'uses' => 'AdminController@ProfileImageUpdate'));
        Route::post('/profile/change/password', array('as' => 'User Change Password', 'task' => 'edit', 'uses' => 'AdminController@UserChangePassword'));

        #logout
        Route::get('auth/logout/{email}', array('as' => 'Logout', 'task' => 'view', 'uses' => 'SystemAuthController@authLogout'));

        #DownLoadExcel
        Route::get('/masjid-reports/list/excel-download', array('as' => 'Excel Masjid Report', 'task' => 'view', 'uses' => 'Masjid\SupervisorController@UpazilaSupervisorMasjidRegistrationListExcelExport'));


        #MajidList
        Route::get('/masjid/registration/list', array('as' => 'Masjid Registration List', 'task' => 'view', 'uses' => 'Masjid\SupervisorController@upazilaSupervisorMasjidListList'));

        #Masjid Detail
        Route::get('/masjid/details/information/{encrypt_masjid_id}', array('as' => 'Masjid Details Information', 'task' => 'view', 'uses' => 'Masjid\SupervisorController@upazilaSupervisorMasjidInformationDetails'));

         #AjaxUpazilaList
         Route::get('/get-district/by-division-{division_id}', array('as' => 'Get District List', 'task' => 'view', 'uses' => 'Masjid\MasjidController@getDistrictListByDivison'));
         Route::get('/get-upazila/by-district-{district_id}', array('as' => 'Get Upazila List', 'task' => 'view', 'uses' => 'Masjid\MasjidController@getUpazilaListByDistrict'));
         Route::get('/get-union/by-upazila-{upazila_id}', array('as' => 'Get Union List', 'task' => 'view', 'uses' => 'Masjid\MasjidController@getUnionListByUpazila'));

        #Mosjij Details PDF
        Route::get('/single/masjid/details/pdf/{encrypt_masjid_id}', array('as' => 'Single Masjid Details PDF', 'task' => 'view', 'uses' => 'Masjid\ReportingController@singleMasjidInformationDetailsPDF'));

    });


#############################
## Survey-staff APP Middleware
#############################
Route::group(['prefix' => 'app/survey-app'], function () {

    #Login
    Route::get('/', array('as' => 'app-signin-page', 'task' => 'view', 'uses' => 'SurveyApp\SurveyAppController@AppLoginPage'));
    Route::get('/login', array('as' => 'app-signin-page', 'task' => 'view', 'uses' => 'SurveyApp\SurveyAppController@AppLoginPage'));
    Route::post('/login', array('as' => 'app-signin-page', 'task' => 'view', 'uses' => 'SurveyApp\SurveyAppController@AppAuthentication'));

    Route::group(['channel' => 'survey-staff', 'middleware' => ['survey_app_auth','is_role', 'is_permission']], function () {
        Route::get('/profile', array('as' => 'App Profile', 'task' => 'view', 'uses' => 'SurveyApp\SurveyAppController@AppProfilePage'));
        Route::get('/auth/logout/{email}', array('as' => 'App Signout', 'task' => 'view', 'uses' => 'SurveyApp\SurveyAppController@AppAuthLogout'));
        Route::get('/edit-profile', array('as' => 'App Edit Profile', 'task' => 'view', 'uses' => 'SurveyApp\SurveyAppController@AppProfileEditPage'));
        Route::post('/profile/image/update', array('as' => 'App Profile Image Update', 'task' => 'edit', 'uses' => 'SurveyApp\SurveyAppController@AppProfileImageUpdate'));
        Route::post('/profile/change/password', array('as' => 'User Change Password', 'task' => 'edit', 'uses' => 'SurveyApp\SurveyAppController@AppUserChangePassword'));

        #MasjidRegostration
        #MasjidAdd
        Route::get('/masjid/registration', array('as' => 'App Masjid Registration', 'task' => 'view', 'uses' => 'SurveyApp\SurveyAppMasjidController@AppMasjidRegistrationPage'));
        Route::post('/masjid/registration', array('as' => 'App Masjid Registration', 'task' => 'create', 'uses' => 'SurveyApp\SurveyAppMasjidController@AppMasjidRegistrationSubmit'));
        Route::get('/masjid/survey/questions/{encrypt_masjid_id}', array('as' => 'App Masjid Survey Questions', 'task' => 'create', 'uses' => 'SurveyApp\SurveyAppMasjidController@AppMasjidSurveyQuestionPage'));
        Route::post('/masjid/survey/questions/{encrypt_masjid_id}', array('as' => 'App Masjid Survey Questions', 'task' => 'create', 'uses' => 'SurveyApp\SurveyAppMasjidController@AppMasjidSurveyQuestionSubmit'));
        Route::post('/masjid/provider/info/save/{encrypt_masjid_id}', array('as' => 'App Masjid Provider Info', 'task' => 'create', 'uses' => 'SurveyApp\SurveyAppMasjidController@AppMasjidProviderInfoSubmit'));

        #Masjid Detail
        Route::get('/masjid/details/information/{encrypt_masjid_id}', array('as' => 'App Masjid Details Information', 'task' => 'view', 'uses' => 'SurveyApp\SurveyAppMasjidController@AppMasjidInformationDetails'));

        #AjaxUpazilaList
        Route::get('/get-district/by-division-{division_id}', array('as' => 'App Get District List', 'task' => 'view', 'uses' => 'SurveyApp\SurveyAppMasjidController@getDistrictListByDivison'));
        Route::get('/get-upazila/by-district-{district_id}', array('as' => 'App Get Upazila List', 'task' => 'view', 'uses' => 'SurveyApp\SurveyAppMasjidController@getUpazilaListByDistrict'));
        Route::get('/get-union/by-upazila-{upazila_id}', array('as' => 'App Get Union List', 'task' => 'view', 'uses' => 'SurveyApp\SurveyAppMasjidController@getUnionListByUpazila'));

    });

});

Route::get('/redis-check', function () {
    //echo System::RandomStringNum(18);
    $format = \App\System::RandomStringNum(18)."|IslamiFoundationSurvey2022|".date('YmdHis');
    $encrypToken = \App\System::EncryptData($format);
    $decrypToken = \App\System::DecryptData($encrypToken);

    echo "$encrypToken";
    echo "<br>";
    echo "$decrypToken";
});








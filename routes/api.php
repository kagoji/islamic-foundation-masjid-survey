<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

/*#######################
##
## API V1
##
##########################*/
Route::group(['prefix' => '/v1', 'middleware' => ['api','appToken']], function () {

    Route::post('/login', array('as' => 'Login', 'uses' => 'API\ApiAuthenticationController@SurveyerLoginAuthentication'));
    Route::group(['middleware' => ['accessToken']], function () {
        Route::post('/home', array('as' => 'API Home', 'uses' => 'API\ApiMasjidSurveyController@SurveyerHomePage'));
        Route::post('/masjid-list', array('as' => 'API Profile', 'uses' => 'API\ApiMasjidSurveyController@SurveyerMasjidList'));
        Route::post('/profile', array('as' => 'API Profile', 'uses' => 'API\ApiAuthenticationController@SurveyerProfile'));
        Route::post('/masjid-registration', array('as' => 'API Masjid Registration', 'uses' => 'API\ApiMasjidSurveyController@MasjidRegistrationSubmit'));
        Route::post('/masjid-survey/questions/{masjid_id}', array('as' => 'API Masjid Survey Question', 'uses' => 'API\ApiMasjidSurveyController@MasjidSurveyQuestionAndAnswer'));
        Route::post('/masjid-survey/answer-submit/{masjid_id}', array('as' => 'API Masjid Survey Question Answer submit', 'uses' => 'API\ApiMasjidSurveyController@MasjidSurveyQuestionAnswerSubmit'));
        Route::post('/masjid-survey/bank-others-answer/{masjid_id}', array('as' => 'API Masjid Survey Bank and Others Answer submit', 'uses' => 'API\ApiMasjidSurveyController@MasjidSurveyBankAndOthersAnswerSubmit'));
        Route::post('/masjid-survey/profile-image-update/{masjid_id}', array('as' => 'API Masjid Survey Profile Image update', 'uses' => 'API\ApiMasjidSurveyController@MasjidProfileImageUpdateSubmit'));
        Route::post('/masjid-survey/complete-status-update/{masjid_id}', array('as' => 'API Masjid Survey Complete status update', 'uses' => 'API\ApiMasjidSurveyController@MasjidSurveyStatusUpdate'));
        
        #LocationList
        Route::post('/get-division-list', array('as' => 'API Get Division List', 'uses' => 'API\ApiMasjidLocationController@allDivisionList'));
        Route::post('/get-district-list/by-division-{division_id}', array('as' => 'API Get District List', 'task' => 'view', 'uses' => 'API\ApiMasjidLocationController@allDistrcitList'));
        Route::post('/get-upazila-list/by-district-{district_id}', array('as' => 'API Get Upazila List', 'task' => 'view', 'uses' => 'API\ApiMasjidLocationController@allUpazilaList'));
        Route::post('/get-union-list/by-upazila-{upazila_id}', array('as' => 'API Get Union List', 'task' => 'view', 'uses' => 'API\ApiMasjidLocationController@allUnionList'));

    });
});



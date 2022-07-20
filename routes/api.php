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
});

Route::group(['prefix' => '/v1', 'middleware' => ['api','accessToken']], function () {
    Route::post('/profile', array('as' => 'Login', 'uses' => 'API\ApiAuthenticationController@SurveyerProfile'));
});

<?php

namespace App\Http\Controllers\API;

use App\System;
use App\Traits\APIResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;


class ApiAuthenticationController extends Controller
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
     * Surveyer Login Authentication
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function SurveyerLoginAuthentication(Request $request)
    {
        $now = date('Y-m-d H:i:s');
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            \App\System::APILogWrite($request->all(),$this->errorResponse($validator->errors(),400,$now));
            return $this->errorResponse($validator->errors(),400,$now);
        }

        $credentials = [
            'email' => $request->input('email'),
            'password'=>$request->input('password'),
            'status'=> "active"
        ];


        if (Auth::attempt($credentials)) {

            if ( Auth::user()->user_type=='survey-staff') {

                \App\User::LogInStatusUpdate("login");
                \App\System::AuthLogWrite('login');
                #Profile
                $secretKey = Config('app.appToken');
                $profile['id'] = Auth::user()->id;
                $profile['user_type'] =  Auth::user()->user_type;
                $profile['mobile_number'] = Auth::user()->mobile_number;
                $profile['email'] = Auth::user()->email;
                $profile['user_profile_image'] = !empty(Auth::user()->user_profile_image)?url(Auth::user()->user_profile_image):'';
                $format = date('YmdHis')."|".$secretKey."|".Auth::user()->id."|".System::RandomStringNum(24);
                $encrypToken = System::EncryptData($format);
                $profile['access_token'] = $encrypToken;


                \App\System::APILogWrite(\Request::all(),$this->successResponse($profile,'Token has been generated successfully',200,$now));
                return $this->successResponse($profile,'Token has been generated successfully',200,$now);

            }else {
                System::APILogWrite(\Request::all(),$this->errorResponse('You are not authorized.',401,$now));
                return $this->errorResponse('You are not authorized.',401,$now);
            }
        } else {
            System::APILogWrite(\Request::all(),$this->errorResponse("Incorrect combinations.Please try again.",401,$now));
            return $this->errorResponse("Incorrect combinations.Please try again.",401,$now);
        }
    }

    /**
     * Surveyer Profile
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function SurveyerProfile(Request $request)
    {
        //dd($request->user);
        $now = date('Y-m-d H:i:s');
        \App\System::APILogWrite(\Request::all(),$this->successResponse($request->user,'Profile data',200,$now));
        return $this->successResponse($request->user,'Profile data successfully',200,$now);
    }
}

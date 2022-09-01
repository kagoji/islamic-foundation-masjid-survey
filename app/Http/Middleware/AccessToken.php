<?php

namespace App\Http\Middleware;

use Closure;
use App\User;
use App\System;
use App\Traits\APIResponse;

class AccessToken
{
    use APIResponse;
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        try{

            $now= date('Y-m-d H:i:s');
            $secretKey = Config('app.appToken');
            $encrypToken = request()->bearerToken();

            if(empty($encrypToken ))
                throw new \Exception('Authorization needed');

            $decrypToken = System::DecryptData($encrypToken);
            $token = explode('|',$decrypToken);

            if(!is_array($token))
                throw new \Exception('Invalid Token');

            elseif(isset($token[1]) && !empty($token[1]) && ($token[1]==trim($secretKey))){

                if(isset($token[2]) && !empty($token[2]) ){
                    $user = User::find($token[2]);

                    if(!isset($user->id))
                        throw new \Exception('Access Token Invalid');

                        #UserAdd
                        $address = isset($user->user_upazila)?$user->user_upazila.',':'';
                        $address .= isset($user->user_district)?$user->user_district:'';
                        #Profile
                        $profile = new User();
                        $profile->id = $user->id;
                        $profile->name =  $user->name;
                        $profile->user_type =  $user->user_type;
                        $profile->user_type_bn =  'সার্ভেয়ার স্টাফ';
                        $profile->mobile_number = $user->mobile_number;
                        $profile->email = $user->email;
                        $profile->user_address = $address;
                        $profile->user_nid = $user->user_nid;
                        $profile->user_profile_image = !empty($user->user_profile_image)?url($user->user_profile_image):'';
                        $request->merge(['user' => $profile]);
                        return $next($request);
                }else{
                    throw new \Exception('Access Token required');
                }

            }else{
                throw new \Exception('Access Token required');
            }

        } catch (\Exception $e) {
           
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            \App\System::ErrorLogWrite($message);
            \App\System::APILogWrite(\Request::all(), $this->errorResponse($e->getMessage(),403,$now));
            return $this->errorResponse($e->getMessage(),403,$now);
        }
        
    }
}

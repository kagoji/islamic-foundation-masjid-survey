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
            $encrypToken = request()->bearerToken();

            if(empty($encrypToken ))
                throw new \Exception('Authorization needed');

            $decrypToken = System::DecryptData($encrypToken);
            $token = explode('::',$decrypToken);

            if(!is_array($token))
                throw new \Exception('Invalid Token');

            elseif(isset($token[1]) && !empty($token[1]) ){
                $user = User::find($token[1]);

                if(!isset($user->id))
                    throw new \Exception('Access Token Invalid');

                #UserAdd
                #Profile
                $profile['id'] = $user->id;
                $profile['user_type'] =  $user->user_type;
                $profile['mobile_number'] = $user->mobile_number;
                $profile['email'] = $user->email;
                $profile['user_profile_image'] = !empty($user->user_profile_image)?url($user->user_profile_image):'';
                $request->merge(['user' => $profile]);
                return $next($request);

            }else{
                throw new \Exception('Authorization failed');
            }

        } catch (\Exception $e) {
           
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            \App\System::ErrorLogWrite($message);
            \App\System::APILogWrite(\Request::all(), $this->errorResponse($e->getMessage(),403,$now));
            return $this->errorResponse($e->getMessage(),403,$now);
        }
        
    }
}

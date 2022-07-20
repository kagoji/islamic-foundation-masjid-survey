<?php

namespace App\Http\Middleware;

use Closure;
use App\User;
use Exception;
use App\System;
use App\Traits\APIResponse;
use Illuminate\Support\Facades\Config;

class AppToken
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

            $secretKey = Config('app.appToken');
            $now= date('Y-m-d H:i:s');
            $encrypToken = request()->bearerToken();

           // dd($secretKey);

            if(empty($encrypToken ))
                throw new \Exception('Authorization needed');

            $decrypToken = System::DecryptData($encrypToken);
            $token = explode('|',$decrypToken);

            if(!is_array($token))
                throw new \Exception('Invalid Token');
            elseif(isset($token[1]) && !empty($token[1]) && ($token[1]==trim($secretKey))){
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

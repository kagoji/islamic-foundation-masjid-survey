<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Log;

class SurveyAppAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {

        if($request->route()->getPrefix()=='/app/survey-app'){

            if((\Auth::check()) && ((\Auth::user()->user_type=="survey-staff")))
            {
                return $next($request);

            }else{
                Log::debug('NotAuth '.$request->route()->getPrefix());
                return redirect()->guest('/app/survey-app/login');
            }
            return $next($request);

        }else return redirect()->guest('/');



    }
}

<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Support\Facades\Log;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string
     */
    protected function redirectTo($request)
    {
        if (! $request->expectsJson()) {
            Log::debug('Prefix1 '.$request->route()->getPrefix());

            /*if(in_array($request->route()->getPrefix(),['/admin','/admin-staff','/survey-staff'])){
                Log::debug('PrefixPath '.url('/'));
                return redirect('/');
            }else {
                Log::debug('PrefixPath  '.url('/login'));
                return redirect('/');
            }*/

            return route('signin-page');

        }
    }
}

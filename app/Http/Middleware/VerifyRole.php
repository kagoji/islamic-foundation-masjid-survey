<?php

namespace App\Http\Middleware;

use App\Exceptions\AccessDeniedException;
use App\Traits\HasRoleAndPermission;
use Closure;
use Illuminate\Support\Facades\Log;

class VerifyRole
{
    use HasRoleAndPermission;
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {

        $role = $request->route()->getAction();
        Log::debug('ROLE CHEKK '.json_encode($role));


        if(isset($role['channel']) && ($this->hasRole($role['channel'])))
        {
            Log::debug('ROLE PASS '.json_encode($role['channel']));
            return $next($request);

        }
        Log::debug('ROLE FAILED ');
        return redirect('/')->with('errormessage', "Sorry, You don't have role to access this page.");


    }
}

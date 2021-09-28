<?php

namespace App\Http\Controllers\SurveyApp;

use App\Model\MasjidProfile;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Traits\HasRoleAndPermission;

class SurveyAppController extends Controller
{
    use HasRoleAndPermission;

    /**
     * Class constructor.
     * get current route name for page title
     *
     * @param Request $request ;
     */
    public function __construct(Request $request)
    {
        $this->page_title = $request->route()->getName();
        $description = \Request::route()->getAction();
        $this->page_desc = isset($description['desc']) ? $description['desc'] : $this->page_title;
        \App\System::AccessLogWrite();

    }

    /**
     * App Login Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function AppLoginPage()
    {
        if (\Auth::check()) {

            if (!empty(\Auth::user()->user_type)) {
                if ((\Auth::user()->user_type=='survey-staff')) {
                    \App\User::LogInStatusUpdate("login");
                    return redirect(Request()->route()->getPrefix().'/profile');
                }else {
                    \Auth::logout();
                    return redirect(Request()->route()->getPrefix().'/')->with('errormessage', 'Authorization gateway eror!.');
                }
            } else {
                //Log::debug('AuthPage Empty User type');
                \Auth::logout();
                return redirect(Request()->route()->getPrefix().'/')->with('errormessage', 'Whoops, looks like something went wrong!.');
            }

        }else{
            $getPrefix= Request()->route()->getPrefix();
            $data['prefix'] = $getPrefix;
            $data['page_title'] = $this->page_title;

            return view('survey-app.pages.login', $data);
        }

    }

     /**
     * App Authentication
     * @param  Request $request
     * @return Response.
     */
    public function AppAuthentication(Request $request)
    {
       $validator = \Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }


        $remember_me = $request->has('remember_me') ? true : false;
        $credentials = [
            'email' => $request->input('email'),
            'password'=>$request->input('password'),
            'status'=> "active"
        ];


        if (\Auth::attempt($credentials,$remember_me)) {

            if ( \Auth::user()->user_type=='survey-staff') {
                \App\User::LogInStatusUpdate("login");
                return redirect(Request()->route()->getPrefix().'/profile');
            }else {
                \Auth::logout();
                return redirect(Request()->route()->getPrefix().'/login')->with('errormessage', 'Authorization  eror!.');
            }
        } else {
            return redirect(Request()->route()->getPrefix().'/login')
                ->with('errormessage',"Incorrect combinations.Please try again.");
        }
    }

    /**
     * App Auth Logout
     * @param  Request $request
     * @return Response.
     */

    public function AppAuthLogout($email)
    {
        if (\Auth::check()) {
            $user_info = \App\User::where('email',\Auth::user()->email)->first();
            if (!empty($user_info) && ($email==$user_info->email)) {
                \App\User::LogInStatusUpdate("logout");
                \App\System::AuthLogWrite('logout');
                \Auth::logout();

                return \Redirect::to(Request()->route()->getPrefix().'/login');
            } else {
                \Auth::logout();
                return \Redirect::to(Request()->route()->getPrefix().'/login');
            }
        } else {
            return \Redirect::to(Request()->route()->getPrefix().'/login')->with('errormessage',"Error logout");
        }
    }

    /**
     * App Profile Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function AppProfilePage()
    {
        $getPrefix= Request()->route()->getPrefix();
        $data['all_masjid_list'] = MasjidProfile::where('profile_created_by',\Auth::user()->id)->orderBy('updated_at', 'DESC')->get();
        $data['prefix'] = $getPrefix;
        $data['page_title'] = $this->page_title;

        return view('survey-app.pages.profile', $data);
    }

}

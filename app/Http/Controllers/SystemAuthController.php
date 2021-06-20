<?php

namespace App\Http\Controllers;

use App\Traits\HasRoleAndPermission;
use Illuminate\Http\Request;
use App\Http\Requests;
use App\User;
use App\System;
use App\Email;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class SystemAuthController extends Controller
{
    use HasRoleAndPermission;

    /**
     * Class constructor.
     * get current route name for page title.
     *
     */
    public function __construct(Request $request)
    {
        $this->page_title = $request->route()->getName();
        $description = \Request::route()->getAction();
        $this->page_desc = isset($description['desc']) ? $description['desc'] : $this->page_title;
        $this->prefix = $request->route()->getPrefix();
        \App\System::AccessLogWrite();
    }

    /**
     * Show admin login page for admin
     * checked Auth user, if failed get user data according to email.
     * checked user type, if "admin" redirect to dashboard
     * or redirect to login.
     *
     * @return HTML view Response.
     */
    public function authLogin()
    {

        if (\Auth::check()) {

            if (!empty(\Auth::user()->user_type)) {
                if ((Request()->route()->getPrefix() == '/'.\Auth::user()->user_type)) {
                    \App\User::LogInStatusUpdate("login");

                    //Log::debug('AutPage Redirect '.Request()->route()->getPrefix().'/dashboard');
                    return redirect(Request()->route()->getPrefix().'/dashboard');
                }else {
                    //Log::debug('"AuthPage Prefix Not match '.Request()->route()->getPrefix().'== /'.\Auth::user()->user_type);
                    //\Auth::logout();
                    return redirect(\Auth::user()->user_type.'/dashboard')->with('errormessage', 'Authorization gateway eror!.');
                }
            } else {
                //Log::debug('AuthPage Empty User type');
                \Auth::logout();
                return redirect('/')->with('errormessage', 'Whoops, looks like something went wrong!.');
            }

        } else {
            $data['page_title'] = $this->page_title;
            $session_email=\Session::get('email');
            if (!empty($session_email)) {
                $user_info=\DB::table('users')
                    ->where('email', $session_email)
                    ->select('email','name','user_profile_image')
                    ->first();
                $data['user_info']=$user_info;
            }
            return view('auth.login',$data);
        }
    }

    /**
     * Check Admin Authentication
     * checked validation, if failed redirect with error message
     * checked auth $credentials, if failed redirect with error message
     * checked user type, if "admin" change login status.
     *
     * @param  Request $request
     * @return Response.
     */
    public function authPostLogin(Request $request)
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

            \Session::put('email', \Auth::user()->email);
            \Session::put('last_login', Auth::user()->last_login);

            //print_r(\Auth::user());
            //dd(Request()->route()->getPrefix());

            /*if (\Session::has('pre_login_url') ) {

                $url = \Session::get('pre_login_url');
                \Session::forget('pre_login_url');
                \App\System::AuthLogWrite('login');
                return redirect($url);

            }else {

                \App\User::LogInStatusUpdate("login");
                \App\System::AuthLogWrite('login');
                return redirect(Request()->route()->getPrefix().'/dashboard');
            }*/


            $prefix = str_replace('/','',Request()->route()->getPrefix());
            $groups = ['admin', 'admin-staff','survey-staff'];
            //if ((Request()->route()->getPrefix() == '/'.\Auth::user()->user_type)) {
            if ( in_array(\Auth::user()->user_type,$groups)) {
                \App\User::LogInStatusUpdate("login");
                \App\System::AuthLogWrite('login');

               // Log::debug('AutPost Redirect '.Request()->route()->getPrefix().'/dashboard');

                return redirect(\Auth::user()->user_type.'/dashboard');
            }else {

                //Log::debug('"AutPost Prefix Not match '.Request()->route()->getPrefix().'== /'.\Auth::user()->user_type);

                \Auth::logout();
                return redirect('/login')->with('errormessage', 'Authorization gateway eror!.');
            }


        } else {
            return redirect('/login')
                ->with('errormessage',"Incorrect combinations.Please try again.");
        }
    }

    /**
     * Admin logout
     * check auth login, if failed redirect with error message
     * get user data according to email
     * checked name slug, if found change login status and logout user.
     *
     * @param string $name_slug
     * @return Response.
     */
    public function authLogout($email)
    {
        if (\Auth::check()) {
            $user_info = \App\User::where('email',\Auth::user()->email)->first();
//            print_r($user_info); die();
            if (!empty($user_info) && ($email==$user_info->email)) {
                \App\User::LogInStatusUpdate("logout");
                \App\System::AuthLogWrite('logout');
                \Auth::logout();
                //\Session::flush();
                return \Redirect::to('/login');
            } else {
                return \Redirect::to('/login');
            }
        } else {
            return \Redirect::to('/login')->with('errormessage',"Error logout");
        }
    }

    /**
     * User Registration
     * checked validation, if failed redirect with message
     * data store into users table.
     *
     * @param Request $request
     * @return Response
     */
    public function authRegistration(Request $request)
    {
        $now = date('Y-m-d H:i:s');
        $v = \Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required',
            'repeat_password' => 'required|in_array:password',
        ]);
        if ($v->fails()) {
            return redirect()->back()->withErrors($v)->withInput();
        }
        $slug=explode(' ', strtolower($request->input('name')));
        $name_slug=implode('.', $slug);
        $registration=array(
            'name' => ucwords($request->input('name')),
            'name_slug' => $name_slug,
            'user_type' => 'normal_user',
            'user_role' => 'normal_user',
            'user_profile_image' => '',
            'login_status' => 0,
            'status' => 'active',
            'email' => $request->input('email'),
            'password' => bcrypt($request->input('password')),
            'created_at' => $now,
            'updated_at' => $now,
        );
        try {
            $registration = \DB::table('users')->insert($registration);
            if ($registration) {
                return redirect('auth/login')->with('message',"You have successfully registered");
            }
        } catch(\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            return redirect('auth/login')->with('errormessage',"Duplicate email or something is wrong on user registration ! Please try again..");
        }
    }

    /**
     * Send mail to user who forget his account password
     * check user name exist, if not found redirect to same page.
     *
     * @param  $request
     * @return Response.
     */

    public function forgetPasswordAuthPage()
    {
        if (\Auth::check()) {
            return redirect(Request()->route()->getPrefix().'/auth/login')->with('errormessage', 'Whoops, looks like something went wrong!.');
        } else {
            $data['page_title'] = $this->page_title;
            return view('auth.forget-password',$data);
        }
    }
    public function authForgotPasswordConfirm(Request $request)
    {
        $v = \Validator::make($request->all(), [
            'email' => 'required|email',
        ]);
        if ($v->fails()) {
            return redirect()->back()->withErrors($v)->withInput();
        }
        $email = $request->input('email');
        $user_email= \App\User::where('email','=',$email)->first();
        if (!isset($user_email->id)) {
            return redirect(Request()->route()->getPrefix().'/auth/forget/password')->with('errormessage',"Sorry email does not match!");
        }


        #UpdateRememberToken
        $token = \App\System::RandomStringNum(16);
        \App\User::where('id',$user_email->id)->update(['remember_token'=>$token]);

        #eventLog
        \App\System::EventLogWrite('update,remember_token',json_encode(['remember_token'=>$token]));



        $reset_url= url(Request()->route()->getPrefix().'/auth/forget/password/'.$user_email->id.'/verify').'?token='.$token;

        //return \Redirect::to($reset_url);

        \App\System::ForgotPasswordEmail($user_email->id, $reset_url);
        return redirect(Request()->route()->getPrefix().'/auth/forget/password')->with('message',"Please check your mail !.");
    }

    /**
     * creating form for new password
     * update password according to user_id.
     *
     * @param int $users_id
     * @return HTML view Response.
     */
    public function authSystemForgotPasswordVerification($user_id)
    {
        $remember_token=isset($_GET['token'])?$_GET['token']:'';
        $user_info= \App\User::where('id','=',$user_id)->first();

        if(!empty($remember_token)&&isset($user_info->id) && !empty($user_info->remember_token) && ($user_info->remember_token==$remember_token)){

            $data['user_info']=$user_info;
            $data['page_title'] = $this->page_title;
            return \View::make('auth.set-new-password',$data);

        }else return redirect(Request()->route()->getPrefix().'/auth/forget/password')->with('errormessage',"Sorry invalid token!");

    }


    /**
     * Set new password according to user
     * check validation, if failed redirect same page with error message
     * change user password and update user table.
     *
     * @param Request $request
     * @return Response.
     */
    public function authSystemNewPasswordPost(Request $request)
    {
        $now = date('Y-m-d H:i:s');
        $validator = \Validator::make($request->all(), [
            'password' => 'required|min:4',
            'confirm_password' => 'required|same:password',
        ]);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user_id =  \Request::input('user_id');

        $update_password=array(
            'password' => bcrypt($request->input('password')),
            'remember_token' => null,
            'updated_at' => $now
        );
        try {
            $update_pass=\App\User::where('id', $user_id)->update($update_password);

            #eventLog
            \App\System::EventLogWrite('update,foreget-set-new-password',json_encode($update_password));

            if($update_pass) {
                return redirect(Request()->route()->getPrefix().'/auth/login')->with('message',"Password updated successfully !");
            }
        } catch(\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect(Request()->route()->getPrefix().'/auth/login')->with('errormessage',"Password update failed  !");
        }

    }


    public function EmailVerificationPage($user_id)
    {
        $remember_token=isset($_GET['token'])?$_GET['token']:'';
        $user_info= \App\User::where('id','=',$user_id)->first();

        if(!empty($remember_token)&&isset($user_info->id) && !empty($user_info->remember_token) && ($user_info->remember_token==$remember_token)){

            $data['user_info']=$user_info;
            $data['page_title'] = $this->page_title;
            return \View::make('partner.partner-set-new-password',$data);

        }else return redirect(Request()->route()->getPrefix().'/')->with('errormessage',"Sorry invalid token!");

    }

    public function EmailUpdateNewPassword(Request $request,$user_id)
    {
        $now = date('Y-m-d H:i:s');
        $validator = \Validator::make($request->all(), [
            'password' => 'required|min:4',
            'confirm_password' => 'required|same:password',
        ]);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user_id =  \Request::input('user_id');

        $update_password=array(
            'password' => bcrypt($request->input('password')),
            'remember_token' => null,
            'updated_at' => $now
        );
        try {
            $update_pass=\App\User::where('id', $user_id)->update($update_password);

            #eventLog
            \App\System::EventLogWrite('update,partner-set-new-password',json_encode($update_password));
            \Auth::logout();
            if($update_pass) {
                return redirect(Request()->route()->getPrefix().'/auth/login')->with('message',"Password updated successfully !");
            }
        } catch(\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect(Request()->route()->getPrefix().'/auth/login')->with('errormessage',"Password update failed  !");
        }

    }
}

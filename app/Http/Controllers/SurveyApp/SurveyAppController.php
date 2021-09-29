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
                    return redirect('/app/survey-app/profile');
                }else {
                    \Auth::logout();
                    return redirect('/app/survey-app/')->with('errormessage', 'Incorrect combinations.Please try again!.');
                }
            } else {
                //Log::debug('AuthPage Empty User type');
                \Auth::logout();
                return redirect('/app/survey-app/')->with('errormessage', 'Whoops, looks like something went wrong!.');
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
                return redirect(Request()->route()->getPrefix().'/login')->with('errormessage', 'Incorrect combinations.Please try again!.');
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

    /**
     * App Profile Edit Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function AppProfileEditPage()
    {
        if (isset($_REQUEST['tab']) && !empty($_REQUEST['tab'])) {
            $tab = $_REQUEST['tab'];
        } else {
            $tab = 'overview_tab';
        }
        $data['tab'] = $tab;

        $getPrefix= Request()->route()->getPrefix();
        $data['prefix'] = $getPrefix;
        $data['page_title'] = $this->page_title;

        return view('survey-app.pages.edit-profile', $data);
    }

    /**
     * App Profile Image Update
     * @param Request $request
     * @return mixed
     */
    public function AppProfileImageUpdate(Request $request)
    {
        if (!empty($request->file('image_url'))) {
            $email=\Auth::user()->email;
            $image = $request->file('image_url');
            $img_location=$image->getRealPath();
            $img_ext=$image->getClientOriginalExtension();
            $user_profile_image= \App\Admin::UserImageUpload($img_location, $email, $img_ext);
            //$user_profile_image = \App\AwsS3storage::uploadImageAwsS3($image,'profile');
            $user_new_img = array(
                'user_profile_image' => $user_profile_image,
            );
            try {
                \DB::table('users')
                    ->where('id', \Auth::user()->id)
                    ->update($user_new_img);
                return redirect('/app/survey-app/edit-profile')->with('message',"Profile updated successfully");
            } catch (\Exception $e) {
                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                return redirect('/app/survey-app/edit-profile')->with('errormessage', 'Network error!');

            }
        }
        return redirect(Request()->route()->getPrefix().'/my/profile');
    }

     /**
     * App Update password for specific user
     * checked validation, if failed redirect with error message.
     *
     * @param Request $request
     * @return Response.
     */
    public function AppUserChangePassword(Request $request)
    {
        $now = date('Y-m-d H:i:s');

        $rules = array(
            'new_password' => 'required',
            'confirm_password' => 'required|same:new_password',
            'current_password' => 'required',
        );

        $v = \Validator::make(\Request::all(), $rules);

        if ($v->fails()) {
            return redirect('/app/survey-app/edit-profile?tab=password_tab')
                ->withErrors($v)
                ->withInput();
        }

        $new_password = $request->input('new_password');
        $confirm_password = $request->input('confirm_password');

        if ($new_password == $confirm_password) {
            if (\Hash::check($request->input('current_password'),
                \Auth::user()->password)) {
                $update_password=array(
                    'password' => bcrypt($request->input('new_password')),
                    'updated_at' => $now
                );
                try {
                    \DB::table('users')
                        ->where('id', \Auth::user()->id)
                        ->update($update_password);


                    #eventLog
                    \App\System::EventLogWrite('update,users-password-change',json_encode($update_password));

                    return redirect('/app/survey-app/edit-profile?tab=password_tab')->with('message',"Password updated successfully !");

                } catch(\Exception $e) {
                    $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                    \App\System::ErrorLogWrite($message);
                    return redirect('/app/survey-app/edit-profile?tab=password_tab')->with('errormessage',"Password update failed !");
                }
            } else {
                return redirect('/app/survey-app/edit-profile?tab=password_tab')->with('errormessage',"Current Password Doesn't Match !");
            }
        } else {
            return redirect('/app/survey-app/edit-profile?tab=password_tab')->with('errormessage',"Password Combination Doesn't Match !");
        }
    }

}

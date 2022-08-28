<?php

namespace App\Http\Controllers;


use Session;
use App\Role;
use App\User;
use App\Image;
use \App\System;
use App\Permission;

use App\Model\District;
use App\Model\MasjidProfile;
use Illuminate\Http\Request;
use \App\Jobs\AdminMailSendingJob;
use App\Model\Upazila;
use App\Traits\HasRoleAndPermission;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{
    use HasRoleAndPermission;
    /**
     * Class constructor.
     * get current route name for page title
     *
     * @param Request $request;
     */
    public function __construct(Request $request)
    {
        $this->page_title = $request->route()->getName();
        $description = \Request::route()->getAction();
        $this->page_desc = isset($description['desc']) ? $description['desc'] : $this->page_title;
        \App\System::AccessLogWrite();
    }

    public function AdminAndStaffindex()
    {

        $to_date = date('Y-m-d');
        $from_date=date('Y-m-d',strtotime('-6 days', strtotime($to_date)));

        $data['total_registered']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)->count();
        $data['total_surveyor']= User::where('user_type','survey-staff')->where('status','active')->count();
        $data['total_district']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)->distinct('masjid_district_id')->count('masjid_district_id');
        $data['total_upazila']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)->distinct('masjid_upazila_id')->count('masjid_upazila_id');
        $data['today_registered']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)
            ->whereDate('created_at','>=', date('Y-m-d',strtotime('-1 days', strtotime($to_date))))
            ->whereDate('created_at','<=', $to_date)
            ->count();

        $data['weekly_registered']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)
            ->whereDate('created_at','>=', date('Y-m-d',strtotime('-6 days', strtotime($to_date))))
            ->whereDate('created_at','<=', $to_date)
            ->count();

        $data['monthly_registered']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)
            ->whereDate('created_at','>=', date('Y-m-d',strtotime('-29 days', strtotime($to_date))))
            ->whereDate('created_at','<=', $to_date)
            ->count();

        $data['page_title'] = $this->page_title;





       return view('dashboard.admin-dashboard', $data);
    }
    public function surveyStaffIndex()
    {
        $to_date = date('Y-m-d');
        $from_date=date('Y-m-d',strtotime('-6 days', strtotime($to_date)));

        $data['total_survey']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)
                                    ->where('profile_created_by',\Auth::user()->id)->count();
        $data['total_registered']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)->where('is_survey_complete',1)
                                    ->where('profile_created_by',\Auth::user()->id)->count();
        $data['total_draft']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)->where('is_survey_complete',0)
                                    ->where('profile_created_by',\Auth::user()->id)->count();
        $data['total_upazila']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)->distinct('masjid_upazila_id')
            ->where('profile_created_by',\Auth::user()->id)->count('masjid_upazila_id');
        $data['today_registered']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)
            ->whereDate('created_at','>=', date('Y-m-d',strtotime('-1 days', strtotime($to_date))))
            ->whereDate('created_at','<=', $to_date)
            ->where('profile_created_by',\Auth::user()->id)
            ->count();

        $data['weekly_registered']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)
            ->whereDate('created_at','>=', date('Y-m-d',strtotime('-6 days', strtotime($to_date))))
            ->whereDate('created_at','<=', $to_date)
            ->where('profile_created_by',\Auth::user()->id)
            ->count();

        $data['monthly_registered']= MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status',1)
            ->whereDate('created_at','>=', date('Y-m-d',strtotime('-29 days', strtotime($to_date))))
            ->whereDate('created_at','<=', $to_date)
            ->where('profile_created_by',\Auth::user()->id)
            ->count();

        $data['page_title'] = $this->page_title;

        return view('dashboard.survey-dashboard', $data);
    }


    /**
     * Display profile information
     * pass page title
     * Get User data by auth email
     * Get User meta data by joining user
     * Get Products by auth user.
     *
     * @return HTML view Response.
     */
    public function Profile()
    {

        $data['page_title'] = $this->page_title;

        if (isset($_REQUEST['tab']) && !empty($_REQUEST['tab'])) {
            $tab = $_REQUEST['tab'];
        } else {
            $tab = 'panel_overview';
        }
        $data['tab'] = $tab;
        $last_login = (\Session::has('last_login')) ? \Session::get('last_login') : date('Y-m-d H:i:s');
        $data['last_login'] = \Auth::user()->last_login;
        $user_info = \DB::table('users')
            ->where('email', \Auth::user()->email)
            ->first();
        $data['user_info'] = $user_info;
        return view('admin.profile',$data);
    }

    /**
     * Update User Profile
     * if user meta data exist then update else insert user meta data.
     *
     * @param  Request  $request
     * @return Response
     */
    public function ProfileUpdate(Request $request)
    {
        $user_id = \Auth::user()->id;
        $user = \App\User::where('id', $user_id)->first();
        $v = \Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email',
        ]);
        if ($v->fails()) {
            return redirect(Request()->route()->getPrefix().'/my/profile')->withErrors($v)->withInput();
        }

        try {

            $now = date('Y-m-d H:i:s');
            if (!empty($request->file('image_url'))) {
                $image = $request->file('image_url');
                $img_location = $image->getRealPath();
                $img_ext = $image->getClientOriginalExtension();
                //$user_profile_image = \App\Admin::UserImageUpload($img_location, $request->input('email'), $img_ext);
                $user_profile_image = \App\AwsS3storage::uploadImageAwsS3($image,'profile');
            } else {
                $user_profile_image = $user->user_profile_image;
            }
            $user_info_update_data = array(
                'name' => ucwords($request->input('name')),
                'email' => $request->input('email'),
                'user_profile_image' => $user_profile_image,
                'updated_at' => $now,
            );

            \App\User::where('id', $user_id)->update($user_info_update_data);

            #eventLog
            \App\System::EventLogWrite('update,users',json_encode($user_info_update_data));

            return redirect(Request()->route()->getPrefix().'/my/profile')->with('message',"Profile updated successfully");

        } catch (\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect(Request()->route()->getPrefix().'/my/profile')->with('errormessage',"Something is wrong!");
        }
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function ProfileImageUpdate(Request $request)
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
                return redirect(Request()->route()->getPrefix().'/my/profile')->with('message',"Profile updated successfully");
            } catch (\Exception $e) {
                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                return redirect(Request()->route()->getPrefix().'/my/profile')->with('errormessage',$message);

            }
        }
        return redirect(Request()->route()->getPrefix().'/my/profile');
    }
    /**
     * Update password for specific user
     * checked validation, if failed redirect with error message.
     *
     * @param Request $request
     * @return Response.
     */
    public function UserChangePassword(Request $request)
    {
        $now = date('Y-m-d H:i:s');

        $rules = array(
            'new_password' => 'required',
            'confirm_password' => 'required|same:new_password',
            'current_password' => 'required',
        );

        $v = \Validator::make(\Request::all(), $rules);

        if ($v->fails()) {
            return redirect(Request()->route()->getPrefix().'/my/profile?tab=change_password')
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

                    return redirect(Request()->route()->getPrefix().'/my/profile')->with('message',"Password updated successfully !");

                } catch(\Exception $e) {
                    $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                    \App\System::ErrorLogWrite($message);
                    return redirect(Request()->route()->getPrefix().'/my/profile')->with('errormessage',"Password update failed !");
                }
            } else {
                return redirect(Request()->route()->getPrefix().'/my/profile?tab=change_password')->with('errormessage',"Current Password Doesn't Match !");
            }
        } else {
            return redirect(Request()->route()->getPrefix().'/my/profile?tab=change_password')->with('errormessage',"Password Combination Doesn't Match !");
        }
    }

    /**
     * Show the form for creating a new user
     * pass page title.
     *
     *@return HTML view Response.
     */
    public function UserManagement()
    {

        $data['page_title'] = $this->page_title;
        if (isset($_REQUEST['tab']) && !empty($_REQUEST['tab'])) {
            $tab = $_REQUEST['tab'];
        } else {
            $tab = 'create_user';
        }
        $data['tab'] = $tab;
        $data['user_info'] = \App\User::all();
        if(\Auth::user()->user_type=='admin'){

            $data['block_users'] = \App\User::where('status','deactivate')->get();
            $data['admin_user'] = \App\User::where('status','active')->get();
            //$data['roles'] = \DB::table('roles')->whereNotIn('name',['admin'])->get();
            $data['roles'] = \DB::table('roles')->get();
        }else{
            $data['block_users'] = \App\User::where('status','deactivate')->whereNotIn('user_type',['admin','admin-staff'])->get();
            $data['roles'] = \DB::table('roles')->whereNotIn('name',['admin','admin-staff'])->get();
        }

        $data['district_supervisor'] = \App\User::where('status','active')->where('user_type','district-supervisor')->orderBy('id','desc')->get();
        $data['upazila_supervisor'] = \App\User::where('status','active')->where('user_type','upazila-supervisor')->orderBy('id','desc')->get();
        $data['survey_staff'] = \App\User::where('status','active')->where('user_type','survey-staff')->orderBy('id','desc')->get();

        $data['permissions'] = \DB::table('permissions')->get();
        $data['all_districts']= District::all();

        return view('admin.user-management',$data);
    }
    /**
     * Creating new User
     * insert user meta data if data input else insert null to user meta table.
     *
     * @param  Request  $request
     * @return Response
     */
    public function CreateUser(Request $request)
    {
        //if ($this->level() >=5) {
            $v = Validator::make($request->all(), [
                'name' => 'required',
                'email' => 'required|email|unique:users',
                'roles' => 'required',
                'mobile_number' => 'required|digits:11',
                'user_address' => 'required',
                'user_nid' => 'required',
                'password' => 'required',
                'confirm_password' => 'required|same:password',
            ]);
            if ($v->fails()) {
                return redirect()->back()->withErrors($v)->withInput();
            }

            try {
                \DB::beginTransaction();
            $roles = $request->input('roles');
            $roles_slug= Role::find($request->roles)->slug;
 

            if ((in_array($roles_slug,['district-supervisor','upazila-supervisor','survey-staff'])) && empty($request->input('user_district_id')))
                throw new \Exception('District Info required!!');

            if ((in_array($roles_slug,['upazila-supervisor','survey-staff'])) && empty($request->input('user_upazila_id')))
                throw new \Exception('Upzila Info required!!');

    
                $now=date('Y-m-d H:i:s');
                $slug=explode(' ', strtolower($request->input('name')));
                $name_slug=implode('.', $slug);
                if (!empty($request->file('image_url'))) {
                    $image = $request->file('image_url');
                    $img_location = $image->getRealPath();
                    $img_ext = $image->getClientOriginalExtension();
                    $user_profile_image = \App\Admin::UserImageUpload($img_location, $request->input('email'), $img_ext);
                    //$user_profile_image = \App\AwsS3storage::uploadImageAwsS3($image,'profile');
                } else {
                    $user_profile_image='';
                }

                

                    #User Create
                    $user_insert_data =\App\User::create([
                        'name' => ucwords($request->input('name')),
                        'name_slug' => $name_slug,
                        'email' => $request->input('email'),
                        'user_nid' => $request->input('user_nid'),
                        'password' => bcrypt($request->input('password')),
                        'user_profile_image' => $user_profile_image,
                        'mobile_number' => $request->input('mobile_number'),
                        'user_address' => $request->input('user_address'),
                        'login_status' => 0,
                        'user_type' => Role::find($request->roles)->slug,
                        'status' => "active",
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                    
                    #eventLog
                    #updatePassword
                    $update_data['password']= bcrypt($request->input('password'));
                    if(!empty($request->user_district_id)){
                        $update_data['user_district']= District::find($request->user_district_id)->district_bn_name;
                        $update_data['user_district_id']= $request->user_district_id;
                    }

                    if(!empty($request->user_upazila_id)){
                        $update_data['user_upazila']= Upazila::find($request->user_upazila_id)->upazila_bn_name;
                        $update_data['user_upazila_id']= $request->user_upazila_id;
                    }
                    
                    \App\User::where('id',$user_insert_data->id)->update($update_data);
                    \App\System::EventLogWrite('create,new-users',json_encode($user_insert_data));
                    \App\System::EventLogWrite('create,new-users-update',json_encode($update_data));


                    #Role And Permission
                    $roles = $request->input('roles');
                    $permissions = Permission::all();
                    $this->attachUserRole($roles,4,$user_insert_data->id);
                    \App\System::EventLogWrite('create,user role of '.$user_insert_data->id,json_encode($roles));

                    foreach ($permissions as $key => $permission){
                        $this->attachUserPermission($permission->id,$user_insert_data->id);
                    }

                    \App\System::EventLogWrite('create,permission role of '.$user_insert_data->id,json_encode($roles));


                    /*#InviationMail
                    $data['user'] = $user_insert_data;
                    $data['password'] = $request->input('password');
                    dispatch(new AdminMailSendingJob($data));*/
                    \DB::commit();
                    return redirect(Request()->route()->getPrefix().'/user/management')->with('message',"User Account Created Successfully !");

                } catch(\Exception $e) {
                    \DB::rollback();
                    $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                    \App\System::ErrorLogWrite($message);
                    return redirect(Request()->route()->getPrefix().'/user/management')->with('errormessage',$e->getMessage());
                }
            
        /*} else {
            return redirect(Request()->route()->getPrefix().'/dashboard')->with('errormessage',"You are not authorized user!");
        }*/
    }

    /**
     * Change status for individual user.
     *
     * @param int $user_id
     * @param int $status .
     *
     * @return Response.
     */
    public function ChangeUserStatus($user_id, $status)
    {
        $now = date('Y-m-d H:i:s');
        $update = \App\User::where('id', $user_id)
            ->update(array(
                'status' => $status,
                'updated_at' => $now
            ));
        if ($update) {
            \App\System::EventLogWrite('update,user status '.$user_id,$status);
            echo 'User update successfully.';
        } else {
            echo 'User did not update.';
        }
    }

    /********************************************
 * ## Event Demo
 *********************************************/

    public function DndAddRequest(){
        $data['data'] = ['message'=>'Hello Laravel','url' =>'info'];
        $data['event'] = 'my-event';

        // var_dump($this->PusherDataSend('my-event',$data));
        //var_dump($this->PusherDataSend2('my-channel','my-event',$data));
        echo "Event Trigger";

    }

    //get all data
    public function getAllNotification(){
        $user_id = \Auth::user()->company_id;
        $user_type = \Auth::user()->user_type;
        /*if($user_type == 'partner'){
            $getAllNotification = \App\Notification::where('company_id', '=', $user_id)->orderBy('created_at', 'DESC')->limit(10)->get()->toArray();
            $newNotification = \App\Notification::where('company_id', '=', $user_id)
                ->where('read', '=', 'unseen')
                ->count();
        } else {
            $getAllNotification = \App\Notification::orderBy('created_at', 'DESC')->limit(10)->get()->toArray();
            $newNotification = \App\Notification::where('read', '=', 'unseen')->count();
        }*/

        $getAllNotification = \App\Notification::orderBy('created_at', 'DESC')->limit(10)->get();
        $newNotification = \App\Notification::where('read', '=', 'unseen')->count();

        $data['notification_list'] = $getAllNotification;
        $data['new_count'] = $newNotification;
        return view('notification.head-list',$data);
       // return view(array('data' => $getAllNotification, 'new' => $newNotification));
    }


    //notification list
    public function notificationIndex(){

        return view('notification.index');
    }


    //get order json data
    public function getNotificationJsonList(Request $request){
        /*if(\Auth::user()->user_type == 'partner'){
            $my_partner_id = \Auth::user()->company_id;
        } else {
            $my_partner_id = '';
        }

        $totalData = \App\Notification::where('user_to_notify', '=', $my_partner_id)
            ->count();
        $totalFiltered = $totalData;
        $limit = $request->input('length');
        $start = $request->input('start');
        if($my_partner_id){
            $getAllNotification = \App\Notification::where('company_id', '=', $my_partner_id)->orderBy('created_at', 'DESC')->get()->toArray();
        } else {
            $getAllNotification = \App\Notification::orderBy('created_at', 'DESC')->get()->toArray();
        }*/
        $totalData = \App\Notification::all()->count();
        $totalFiltered = $totalData;
        $getAllNotification = \App\Notification::orderBy('created_at', 'DESC')->get()->toArray();
        $data = array();

        foreach ($getAllNotification as $key => $value) {
            $notify_data = array();
            $notify_data = json_decode($value['notify_data'], true);
            $url = '';

            $data[$key]['sl'] = $key + 1;
            $data[$key]['title'] = isset($value['notify_title']) ? $value['notify_title'] : '';
            $data[$key]['message'] = isset($value['notify_data']) ? $value['notify_data'] : '';
            if(isset($value['notify_order_id'])){
                $url = url(\Auth::user()->user_type.'/order-details-html/') . '/' . $value['notify_order_id'];
                $data[$key]['url'] = '<a href="' . $url . '" class="btn btn-xs tooltips btn-primary"><i class="clip-zoom-in"></i></a>';
            }else $data[$key]['url'] =$url;

        }

        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data
        );
        return json_encode($json_data);
    }


    //monthly sales chart date
    public function monthlySalesChart(){
        $months = [];
        for ($i = 1; $i < 12; $i++) {
            $months[$i] = date("M y", strtotime( date( 'Y-m-01' )." -$i months"));
        }
        $this_month = date("M y");
        array_unshift($months , $this_month);
        $orders = \App\ServiceOrder::select(
            \DB::raw('sum(service_order_grand_total) as sums'),
            \DB::raw("DATE_FORMAT(created_at,'%b %y') as months"),
            \DB::raw("DATE_FORMAT(created_at,'%m-%y') as month_d")
        )
            ->whereIn('service_order_status',['requested', 'accepted'])
            ->groupBy('months')
            ->orderBy('month_d', 'desc')
            ->get()
            ->toArray()
        ;
        $monthly_data_arr = [];
        foreach ($months as $key => $month){
            $monthly_data_arr[$key] = 0;
            foreach($orders as $ord_key => $data){
                if(trim($month) == trim($data['months'])){
                    $monthly_data_arr[$key] = (float) $data['sums'];
                }
            }
        }
        echo json_encode(['months' => $months, 'sum_data' => $monthly_data_arr]);
    }


    //get partner wise order data
    public function getPartnerWiseOrder(){
        $get_partner_order = \App\ServiceOrder::selectRaw('count(service_orders.id) as total, service_partner_info.partner_name')
            ->leftJoin('service_order_items','service_order_items.service_orders_id','=','service_orders.id')
            ->leftJoin('service_partner_info','service_order_items.service_order_partner_id','=','service_partner_info.id')
            ->groupBy('service_order_items.service_order_partner_id')->get()->toArray();
        $order_arr = array();
        foreach ($get_partner_order as $key => $val){
            $order_arr[$key]= [
                 $val['partner_name'],
                 $val['total'],
            ];
        }
        echo json_encode($order_arr);
    }

    /**
     * Get All Customer List
     */

    public function getAllCustomerList(Request $request){
        try{
            $search_data = $request->all();
            $data['page_title'] = $this->page_title;
            if (isset($_REQUEST['tab']) && !empty($_REQUEST['tab'])) {
                $tab = $_REQUEST['tab'];
            } else {
                $tab = 'active_user';
            }
            $data['tab'] = $tab;

            #Deactive
            $query_string_block = \App\User::where('status','deactivate')->where('user_type','customer')->orderBy('updated_at','desc');
            if(!empty($search_data) &&
                (isset($search_data['search_type']) && $search_data['search_type']) &&
                (isset($search_data['search_keyword']) && $search_data['search_keyword'])){
                $query_string_block = $query_string_block->where($search_data['search_type'], 'LIKE', "%{$search_data['search_keyword']}%");
            }
            $data['block_users'] = $query_string_block->paginate(10);
            $data['block_users']->setPath(url(Request()->route()->getPrefix().'/customer/list'));
            $data['block_users_pagination']=$data['block_users']->appends(['tab'=>'blocked_user'])->render();
            $data['block_users_perPage']=$data['block_users']->perPage();

            #ActiveUser
            $query_string_active = \App\User::where('status','active')->where('user_type','customer')->orderBy('created_at','desc');
            if(!empty($search_data) &&
                (isset($search_data['search_type']) && $search_data['search_type']) &&
                (isset($search_data['search_keyword']) && $search_data['search_keyword'])){
                $query_string_active = $query_string_active->where($search_data['search_type'], 'LIKE', "%{$search_data['search_keyword']}%");
            }
            $data['active_users'] = $query_string_active->paginate(10);
            $data['active_users']->setPath(url(Request()->route()->getPrefix().'/customer/list'));
            $data['active_users_pagination']=$data['active_users']->appends(['tab'=>'active_user'])->render();
            $data['active_users_perPage']=$data['active_users']->perPage();

            //table column name
            $users_table = new \App\User();
            $data['search_type'] = $users_table->getTableColumns();
            $data['search_type_not_show'] = [
                 'name_slug', 'user_type', 'password', 'last_login',
                'social_id', 'user_profile_image', 'login_status', 'remember_token', 'device_token',
                'status', 'user_type_id', 'updated_at', 'deleted_at', 'customer_address'
            ];
            return view('admin.customer-management',$data);


        }catch(\Exception $e){

            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect(Request()->route()->getPrefix().'/dashboard')->with('errormessage',$message);
        }
    }

    /**
     *  User profile remove
     *
     * @param  [int] user_id
     * @return [string] true/false
     */
    public function userProfileRemovefromPanel($user_id){
        try{

            $now = date('Y-m-d H:i:s');
            $checked_user = \App\User::find($user_id);
            if(isset($checked_user->id)){

                if($checked_user->user_type=='customer')
                    \App\Customer::where('customer_user_id',$checked_user->id)->delete();
                elseif ($checked_user->user_type=='partner')
                    \App\ServicePartner::where('partner_user_id',$checked_user->id)->delete();

                \App\System::EventLogWrite('delete,user profile '.$user_id,json_encode($checked_user));
                $checked_user->delete();

            }else $data['remove'] = false;

            return 'Removed user successfully';

        }catch(\Exception $e){

            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);

            return $message;
        }
    }

}

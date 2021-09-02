<?php

namespace App;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Hash;
use Laravel\Passport\HasApiTokens;
use Tymon\JWTAuth\Contracts\JWTSubject;


class User extends Authenticatable implements JWTSubject
{
    use Notifiable,SoftDeletes,HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'name_slug',
        'first_name',
        'last_name',
        'email',
        'user_type',
        'mobile_number',
        'user_nid',
        'social_id',
        'user_profile_image',
        'user_address',
        'login_status',
        'status',
        'remember_token',
        'device_token',
        'device_type',
        'last_login'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
    ];

    /**
     * Change login status according to $status.
     *
     * @param string $status
     * @return mixed
     */

    public static function LogInStatusUpdate($status)
    {
        if(\Auth::check()){
            if($status=='login') {
                $change_status=1;
            } else {
                $change_status=0;
            }
            $loginstatuschange = \App\User::where('email',\Auth::user()->email)->update(array('login_status'=>$change_status));
            return $loginstatuschange;
        }
    }

    /**
     * Relation with roles
     * @return mixed
     */
    public function roles() {
        return $this->belongsToMany('App\Role');
    }

    public function permission() {
        return $this->belongsToMany('App\Permission');
    }

    public function role_user() {
        return $this->hasMany('App\RoleUser', 'user_id');
    }

    public function partner() {
        return $this->hasOne(\App\ServicePartner::class, 'partner_user_id');
    }

    public function customer() {
        return $this->hasOne(\App\Customer::class, 'customer_user_id');
    }

    public function order_item_request_customer() {
        return $this->hasMany(\App\ServiceOrder::class, 'customer_user_id');
    }

    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }

    /**
     * Find the user instance for the given username.
     *
     * @param  string  $username
     * @return \App\User
     */
    public function findForPassport($username)
    {
        return $this->where('id', $username)->first();
    }

    //get users table column name
    public function getTableColumns() {
        return $this->getConnection()->getSchemaBuilder()->getColumnListing($this->getTable());
    }
}

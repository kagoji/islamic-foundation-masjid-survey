@inject('ACL', 'App\Repositories\RolePermissionForBlade')
@php
    $getPrefix= Request()->route()->getPrefix();
    $prefix = !empty($getPrefix)? $getPrefix:\Auth::user()->user_type;
@endphp

<li class="{{isset($page_title) && ($page_title=='Dashboard') ? 'active' : ''}} ">
    <a href="{{url($prefix.'/dashboard')}}"><i class="clip-home-3"></i>
        <span class="title"> Dashboard </span>
        <span class="selected"></span>
    </a>
</li>
<li class="{{isset($page_title) && ($page_title=='Profile') ? 'active' : ''}} ">
    <a href="{{url($prefix.'/my/profile')}}"><i class="clip-user-2"></i>
        <span class="title"> My Profile </span>
        <span class="selected"></span>
    </a>
</li>

@if($ACL->hasRole('admin') || $ACL->hasRole('accounts'))
    <li class="{{isset($page_title) && ($page_title=='Service Config') ? 'active' : ''}} ">
        <a href="{{url($prefix.'/services')}}"><i class="clip-cog-2"></i>
            <span class="title"> Deal Near You </span>
            <span class="selected"></span>
        </a>
    </li>
    <li class="{{isset($page_title) && (strpos($page_title,'Customer List')!== false ) ? 'active' : ''}} ">
        <a href="{{url($prefix.'/customer/list')}}"><i class="clip-user-4"></i>
            <span class="title"> Customer </span>
            <span class="selected"></span>
        </a>
    </li>
    <li class="{{isset($page_title) && (strpos($page_title,'Service Partner List')!== false ) ? 'active' : ''}} ">
        <a href="{{url($prefix.'/service/partner/list')}}"><i class="clip-user-5"></i>
            <span class="title"> Tasker </span>
            <span class="selected"></span>
        </a>
    </li>

    <li class="{{isset($page_title) && (strpos($page_title,'Service Order List')!== false ) ? 'active' : ''}} ">
        <a href="{{url($prefix.'/service/partner/order')}}"><i class="fa fa-shopping-cart"></i>
            <span class="title"> Order </span>
            <span class="selected"></span>
        </a>
    </li>
    @if($ACL->hasRole('accounts'))
        <li class="{{isset($page_title) && ($page_title=='Withdrawal Tran List') ? 'active' : ''}} ">
            <a href="{{url('/accounts/withdrawal/transaction/list')}}"><i class="fa fa-credit-card"></i>
                <span class="title"> Withdrawal Tran List </span>
                <span class="selected"></span>
            </a>
        </li>

        <li class="{{isset($page_title) && ($page_title=='APP Balance Tran List') ? 'active' : ''}} ">
            <a href="{{url('/accounts/app-wallet/transaction/list')}}"><i class="clip-banknote"></i>
                <span class="title"> APP Balance Tran List </span>
                <span class="selected"></span>
            </a>
        </li>
    @endif
@endif


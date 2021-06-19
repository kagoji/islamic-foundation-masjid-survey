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
<li class="{{isset($page_title) && ($page_title=='Masjid Registration') ? 'active' : ''}} ">
    <a href="{{url($prefix.'/masjid/registration')}}"><i class="clip-user-2"></i>
        <span class="title"> Masjid Registration </span>
        <span class="selected"></span>
    </a>
</li>


<li class="{{isset($page_title) && ($page_title=='MasjidSurveyReports') ? 'active' : ''}} ">
    <a href="{{url($prefix.'/masjid/survey-reports')}}"><i class="clip-user-2"></i>
        <span class="title"> Survey Reports </span>
        <span class="selected"></span>
    </a>
</li>



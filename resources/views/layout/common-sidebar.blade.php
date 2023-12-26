@inject('ACL', 'App\Repositories\RolePermissionForBlade')
@php
    $getPrefix= Request()->route()->getPrefix();
    $prefix = !empty($getPrefix) ? $getPrefix : (\Auth::check() ? \Auth::user()->user_type : '');

@endphp

@if(\Auth::check())
    @if(\Auth::user()->user_type=='admin')
        <li class="{{isset($page_title) && ($page_title=='Dashboard') ? 'active' : ''}} ">
            <a href="{{url($prefix.'/dashboard')}}"><i class="clip-home-3"></i>
                <span class="title"> Dashboard </span>
                <span class="selected"></span>
            </a>
        </li>
        {{-- <li class="{{isset($page_title) && ($page_title=='Masjid Registration') ? 'active' : ''}} ">
            <a href="{{url($prefix.'/masjid/registration')}}"><i class="clip-data"></i>
                <span class="title"> Masjid Registration </span>
                <span class="selected"></span>
            </a>
        </li> --}}
        <li class="{{isset($page_title) && ($page_title=='Masjid Registration List') ? 'active' : ''}} ">
            <a href="{{url($prefix.'/masjid/registration/list')}}"><i class="clip-list-5"></i>
                <span class="title"> All Masjid List </span>
                <span class="selected"></span>
            </a>
        </li>

        <li class="{{isset($page_title) && ($page_title=='MasjidQuestionSurveyReports') ? 'active' : ''}} ">
            <a href="{{url($prefix.'/masjid/question/survey-reports')}}"><i class="clip-stats"></i>
                <span class="title"> Survey Reports </span>
                <span class="selected"></span>
            </a>
        </li>

        <li class="{{isset($page_title) && ($page_title=='Single Masjid Search Details') ? 'active' : ''}} ">
            <a href="{{url($prefix.'/single/masjid/search/details')}}"><i class="fa fa-university" aria-hidden="true"></i>
                <span class="title"> Masjid Search </span>
                <span class="selected"></span>
            </a>
        </li>

        <li class="{{isset($page_title) && ($page_title=='Single Masjid Khatib Details') ? 'active' : ''}} ">
            <a href="{{url($prefix.'/single/masjid/khatib/details')}}">
                <i class="fa fa-user" aria-hidden="true"></i>
                <span class="title"> Khatib Info </span>
                <span class="selected"></span>
            </a>
        </li>

        <li class="{{isset($page_title) && ($page_title=='Single Masjid Imam Details') ? 'active' : ''}} ">
            <a href="{{url($prefix.'/single/masjid/imam/details')}}">
                <i class="fa fa-shield" aria-hidden="true"></i>
                <span class="title"> Imam Info </span>
                <span class="selected"></span>
            </a>
        </li>


        <li class="{{isset($page_title) && ($page_title=='Single Masjid Muazzin Details') ? 'active' : ''}} ">
            <a href="{{url($prefix.'/single/masjid/muazzin/details')}}">
                <i class="fa fa-users" aria-hidden="true"></i>
                <span class="title"> Muazzin Info </span>
                <span class="selected"></span>
            </a>
        </li>

        <li class="{{isset($page_title) && ($page_title=='Question Position') ? 'active' : ''}} ">
            <a href="{{url($prefix.'/question/position')}}">
                <i class="clip-list-5"></i>
                <span class="title"> Question Position Info </span>
                <span class="selected"></span>
            </a>
        </li>

        <li class="{{isset($page_title) && ($page_title=='User Management') ? 'active' : ''}} ">
            <a href="javascript:void(0)"><i class="clip-user-plus"></i>
                <span class="title"> User Management </span><i class="icon-arrow"></i>
                <span class="selected"></span>
            </a>
            <ul class="sub-menu">
                <li>
                    <a href="{{url(Request()->route()->getPrefix().'/user/management?tab=create_user')}}">
                        <span class="title"> Create User </span>
                    </a>
                </li>
                
                <li>
                    <a href="{{url(Request()->route()->getPrefix().'/user/management?tab=admin_user')}}">
                        <span class="title"> Admin </span>
                    </a>
                </li>
                <li>
                    <a href="{{url(Request()->route()->getPrefix().'/user/management?tab=district_supervisor')}}">
                        <span class="title"> District Supervisor </span>
                    </a>
                </li>
                <li>
                    <a href="{{url(Request()->route()->getPrefix().'/user/management?tab=upazila_supervisor')}}">
                        <span class="title"> Upazila Supervisor </span>
                    </a>
                </li>
                <li>
                    <a href="{{url(Request()->route()->getPrefix().'/user/management?tab=survey_staff')}}">
                        <span class="title"> Surveyor </span>
                    </a>
                </li>
                <li>
                    <a href="{{url(Request()->route()->getPrefix().'/user/management?tab=blocked_user')}}">
                        <span class="title"> Blocked User </span>
                    </a>
                </li>
               {{--
                <li>
                    <a href="{{url(Request()->route()->getPrefix().'/user/management?tab=assign_permission')}}">
                        <span class="title"> Assign Permission </span>
                    </a>
                </li>
                --}}

            </ul>
        </li>
        <li class="{{isset($page_title) && ($page_title=='Profile') ? 'active' : ''}} ">
            <a href="{{url($prefix.'/my/profile')}}"><i class="clip-user-2"></i>
                <span class="title"> My Profile </span>
                <span class="selected"></span>
            </a>
        </li>




    @endif


    @if(\Auth::user()->user_type=='admin-staff')
        <li class="{{isset($page_title) && ($page_title=='Dashboard') ? 'active' : ''}} ">
            <a href="{{url($prefix.'/dashboard')}}"><i class="clip-home-3"></i>
                <span class="title"> Dashboard </span>
                <span class="selected"></span>
            </a>
        </li>




        <li class="{{isset($page_title) && ($page_title=='Masjid Registration List') ? 'active' : ''}} ">
            <a href="{{url($prefix.'/masjid/registration/list')}}"><i class="clip-list-5"></i>
                <span class="title"> All Masjid List </span>
                <span class="selected"></span>
            </a>
        </li>

        <li class="{{isset($page_title) && ($page_title=='MasjidQuestionSurveyReports') ? 'active' : ''}} ">
            <a href="{{url($prefix.'/masjid/question/survey-reports')}}"><i class="clip-stats"></i>
                <span class="title"> Survey Reports </span>
                <span class="selected"></span>
            </a>
        </li>

        <li class="{{isset($page_title) && ($page_title=='User Management') ? 'active' : ''}} ">
            <a href="javascript:void(0)"><i class="clip-user-plus"></i>
                <span class="title"> User Management </span><i class="icon-arrow"></i>
                <span class="selected"></span>
            </a>
            <ul class="sub-menu">
                <li>
                    <a href="{{url(Request()->route()->getPrefix().'/user/management?tab=create_user')}}">
                        <span class="title"> Create User </span>
                    </a>
                </li>
                <li>
                    <a href="{{url(Request()->route()->getPrefix().'/user/management?tab=blocked_user')}}">
                        <span class="title"> Blocked User </span>
                    </a>
                </li>
                <li>
                    <a href="{{url(Request()->route()->getPrefix().'/user/management?tab=active_user')}}">
                        <span class="title"> Active User </span>
                    </a>
                </li>


            </ul>
        </li>
        <li class="{{isset($page_title) && ($page_title=='Profile') ? 'active' : ''}} ">
            <a href="{{url($prefix.'/my/profile')}}"><i class="clip-user-2"></i>
                <span class="title"> My Profile </span>
                <span class="selected"></span>
            </a>
        </li>
    @endif


    @if(\Auth::user()->user_type=='survey-staff')
        <li class="{{isset($page_title) && ($page_title=='Dashboard') ? 'active' : ''}} ">
            <a href="{{url($prefix.'/dashboard')}}"><i class="clip-home-3"></i>
                <span class="title"> Dashboard </span>
                <span class="selected"></span>
            </a>
        </li>
        {{-- <li class="{{isset($page_title) && ($page_title=='Masjid Registration') ? 'active' : ''}} ">
            <a href="{{url($prefix.'/masjid/registration')}}"><i class="clip-data"></i>
                <span class="title"> Masjid Registration </span>
                <span class="selected"></span>
            </a>
        </li> --}}
        <li class="{{isset($page_title) && ($page_title=='Masjid Registration List') ? 'active' : ''}} ">
            <a href="{{url($prefix.'/masjid/registration/list')}}"><i class="clip-list-5"></i>
                <span class="title"> All Masjid List </span>
                <span class="selected"></span>
            </a>
        </li>
        <li class="{{isset($page_title) && ($page_title=='Profile') ? 'active' : ''}} ">
            <a href="{{url($prefix.'/my/profile')}}"><i class="clip-user-2"></i>
                <span class="title"> My Profile </span>
                <span class="selected"></span>
            </a>
        </li>

    @endif
    @if(\Auth::user()->user_type=='district-supervisor')
        <li class="{{isset($page_title) && ($page_title=='Dashboard') ? 'active' : ''}} ">
            <a href="{{url($prefix.'/dashboard')}}"><i class="clip-home-3"></i>
                <span class="title"> Dashboard </span>
                <span class="selected"></span>
            </a>
        </li>
        {{-- <li class="{{isset($page_title) && ($page_title=='Masjid Registration') ? 'active' : ''}} ">
            <a href="{{url($prefix.'/masjid/registration')}}"><i class="clip-data"></i>
                <span class="title"> Masjid Registration </span>
                <span class="selected"></span>
            </a>
        </li> --}}
        <li class="{{isset($page_title) && ($page_title=='Masjid Registration List') ? 'active' : ''}} ">
            <a href="{{url($prefix.'/masjid/registration/list')}}"><i class="clip-list-5"></i>
                <span class="title"> All Masjid List </span>
                <span class="selected"></span>
            </a>
        </li>
        <li class="{{isset($page_title) && ($page_title=='Profile') ? 'active' : ''}} ">
            <a href="{{url($prefix.'/my/profile')}}"><i class="clip-user-2"></i>
                <span class="title"> My Profile </span>
                <span class="selected"></span>
            </a>
        </li>

    @endif
    @if(\Auth::user()->user_type=='upazila-supervisor')
        <li class="{{isset($page_title) && ($page_title=='Dashboard') ? 'active' : ''}} ">
            <a href="{{url($prefix.'/dashboard')}}"><i class="clip-home-3"></i>
                <span class="title"> Dashboard </span>
                <span class="selected"></span>
            </a>
        </li>
        {{-- <li class="{{isset($page_title) && ($page_title=='Masjid Registration') ? 'active' : ''}} ">
            <a href="{{url($prefix.'/masjid/registration')}}"><i class="clip-data"></i>
                <span class="title"> Masjid Registration </span>
                <span class="selected"></span>
            </a>
        </li> --}}
        <li class="{{isset($page_title) && ($page_title=='Masjid Registration List') ? 'active' : ''}} ">
            <a href="{{url($prefix.'/masjid/registration/list')}}"><i class="clip-list-5"></i>
                <span class="title"> All Masjid List </span>
                <span class="selected"></span>
            </a>
        </li>
        <li class="{{isset($page_title) && ($page_title=='Profile') ? 'active' : ''}} ">
            <a href="{{url($prefix.'/my/profile')}}"><i class="clip-user-2"></i>
                <span class="title"> My Profile </span>
                <span class="selected"></span>
            </a>
        </li>

    @endif
@endif





<a data-toggle="dropdown" data-hover="dropdown" class="dropdown-toggle" data-close-others="true" href="#">
    <i class="clip-notification-2"></i>
    <span class="badge notificationCounter" notificationCount="{{isset($new_count)?$new_count:0}}">{{isset($new_count)?$new_count:0}}</span>
</a>
<ul class="dropdown-menu notifications">
    <li>
        <span class="dropdown-menu-title notificationCountertext"> You have {{isset($new_count)&&!empty($new_count)?$new_count: 'no' }} new notifications</span>
    </li>
    <li>
        <div class="drop-down-wrapper notificationList">

            @if(isset($notification_list)&& count($notification_list)>0)
                <ul>
                    @foreach($notification_list as $key => $notification)
                        <li>
                            <a href="javascript:void(0)">
                                <span class="label label-primary"><i class="fa fa-tasks"></i></span>
                                <span class="message">{{Str::limit($notification->notify_title,20,'..')}}</span>
                                <span class="time">{{\App\System::TimeDifferenceCal($notification->created_at)}}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
            {{--<ul>
                <li>
                    <a href="javascript:void(0)">
                        <span class="label label-primary"><i class="fa fa-tasks"></i></span>
                        <span class="message"> New user registration</span>
                        <span class="time"> 1 min</span>
                    </a>
                </li>
                <li>
                    <a href="javascript:void(0)">
                        <span class="label label-success"><i class="fa fa-comment"></i></span>
                        <span class="message"> New comment</span>
                        <span class="time"> 7 min</span>
                    </a>
                </li>
                <li>
                    <a href="javascript:void(0)">
                        <span class="label label-success"><i class="fa fa-comment"></i></span>
                        <span class="message"> New comment</span>
                        <span class="time"> 8 min</span>
                    </a>
                </li>
                <li>
                    <a href="javascript:void(0)">
                        <span class="label label-success"><i class="fa fa-comment"></i></span>
                        <span class="message"> New comment</span>
                        <span class="time"> 16 min</span>
                    </a>
                </li>
                <li>
                    <a href="javascript:void(0)">
                        <span class="label label-primary"><i class="fa fa-user"></i></span>
                        <span class="message"> New user registration</span>
                        <span class="time"> 36 min</span>
                    </a>
                </li>
                <li>
                    <a href="javascript:void(0)">
                        <span class="label label-warning"><i class="fa fa-shopping-cart"></i></span>
                        <span class="message"> 2 items sold</span>
                        <span class="time"> 1 hour</span>
                    </a>
                </li>
                <li class="warning">
                    <a href="javascript:void(0)">
                        <span class="label label-danger"><i class="fa fa-user"></i></span>
                        <span class="message"> User deleted account</span>
                        <span class="time"> 2 hour</span>
                    </a>
                </li>
                <li class="warning">
                    <a href="javascript:void(0)">
                        <span class="label label-danger"><i class="fa fa-shopping-cart"></i></span>
                        <span class="message"> Transaction was canceled</span>
                        <span class="time"> 6 hour</span>
                    </a>
                </li>
                <li>
                    <a href="javascript:void(0)">
                        <span class="label label-success"><i class="fa fa-comment"></i></span>
                        <span class="message"> New comment</span>
                        <span class="time"> yesterday</span>
                    </a>
                </li>
                <li>
                    <a href="javascript:void(0)">
                        <span class="label label-primary"><i class="fa fa-user"></i></span>
                        <span class="message"> New user registration</span>
                        <span class="time"> yesterday</span>
                    </a>
                </li>
                <li>
                    <a href="javascript:void(0)">
                        <span class="label label-primary"><i class="fa fa-user"></i></span>
                        <span class="message"> New user registration</span>
                        <span class="time"> yesterday</span>
                    </a>
                </li>
                <li>
                    <a href="javascript:void(0)">
                        <span class="label label-success"><i class="fa fa-comment"></i></span>
                        <span class="message"> New comment</span>
                        <span class="time"> yesterday</span>
                    </a>
                </li>
                <li>
                    <a href="javascript:void(0)">
                        <span class="label label-success"><i class="fa fa-comment"></i></span>
                        <span class="message"> New comment</span>
                        <span class="time"> yesterday</span>
                    </a>
                </li>
            </ul>--}}
        </div>
    </li>
    <li class="view-all">
        <a href="{{url('/notification')}}" >
            See all notifications <i class="fa fa-arrow-circle-o-right"></i>
        </a>
    </li>
</ul>
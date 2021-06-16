@extends('layout.master')
@section('content')
    <!--SHOW ERROR MESSAGE DIV-->
    @inject('ACL', 'App\Repositories\RolePermissionForBlade')
    <div class="row">
        <div class="col-md-12">
            <div class="table-responsive">
                <form name="customerSearchForm" method="GET" action="{{url(Request()->route()->getPrefix().'/customer/list')}}">
                    <table class="table table-borderless table-hover" id="sample-table-2">
                        <thead>
                        <tr>
                            <td style="font-size: 16px;text-align: center;">
                                Select Search Type
                            </td>
                            <td>
                                <select class="form-control search_type" name="search_type" id="search_type">
                                    <option value="">Select Search Type</option>
                                    @foreach($search_type as $type)
                                        @if(!in_array($type ,$search_type_not_show))
                                            <option value="{{$type}}">{{ucfirst(str_replace('_', ' ', $type))}}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="text" class="form-control search_keyword" name="search_keyword" id="search_keyword" placeholder="Enter keyword">
                            </td>
                            <td>
                                <button type="submit" class="btn btn-blue">
                                    Search
                                </button>
                            </td>
                        </tr>
                        </thead>
                    </table>
                </form>
            </div>
        </div>
    </div>
    <div class="row page_row">
        <div class="col-md-12">
            @if ($errors->count() > 0 )
                <div class="alert alert-danger">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    <h6>The following errors have occurred:</h6>
                    <ul>
                        @foreach( $errors->all() as $message )
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @if (Session::has('message'))
                <div class="alert alert-success" role="alert">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    {{ Session::get('message') }}
                </div>
            @endif
            @if (Session::has('errormessage'))
                <div class="alert alert-danger" role="alert">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    {{ Session::get('errormessage') }}
                </div>
            @endif
        </div>
    </div>
    <!--END ERROR MESSAGE DIV-->
    <div class="row ">
        <div class="col-sm-12">
            <div class="tabbable">
                <ul class="nav nav-tabs tab-padding tab-space-3 tab-blue" id="myTab4">

                    <li class="{{$tab=='active_user' ? 'active':''}}">
                        <a data-toggle="tab" href="#active_user">
                            Active User
                        </a>
                    </li>
                    <li class="{{($tab=='blocked_user') ? 'active' : ''}}">
                        <a data-toggle="tab" href="#blocked_user">
                            Blocked Users
                        </a>
                    </li>
                </ul>
                <div class="tab-content">
                    <!-- PANEL FOR CREATE USER -->
                    <!-- PANEL FOR BLOCK USER -->
                    <div id="blocked_user" class="tab-pane {{$tab=='blocked_user' ? 'active':''}}">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover" id="sample-table-1">
                                        <thead>
                                        <tr>
                                            <th>SL</th>
                                            <th>Name</th>
                                            <th>UserID</th>
                                            <th>MobileNumber</th>
                                            <th>Email</th>
                                            <th>DeviceType</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @if (!empty($block_users) && count($block_users)>0)
                                            <?php $page=isset($_GET['page'])? ($_GET['page']-1):0;?>
                                            @foreach ($block_users as $key => $blocked_user_list)
                                                <tr>
                                                    <td>{{ ($key+1+($block_users_perPage*$page)) }}</td>
                                                    <td>{{ $blocked_user_list->name }}</td>
                                                    <td>{{ $blocked_user_list->id }}</td>
                                                    <td>{{ $blocked_user_list->mobile_number }}</td>
                                                    <td>{{ $blocked_user_list->email }}</td>
                                                    <td>{{ $blocked_user_list->device_type }}</td>
                                                    <th><span class="label label-danger btn-squared">{{ $blocked_user_list->status }}</span></th>
                                                    <td>
                                                        <button class="btn btn-success btn-xs user_status btn-squared"
                                                                data-user-id="{{$blocked_user_list->id}}" data-status="active">
                                                            Activate
                                                        </button>
                                                        <button class="btn btn-xs btn-bricky customer_delete"  data-user-id="{{$blocked_user_list->id}}">
                                                            <i class="fa fa-trash-o"></i>
                                                            Delete
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="7">
                                                    <div class="alert alert-success" role="alert">
                                                        <center><h4>No Data Available !</h4></center>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endif
                                        </tbody>
                                    </table>
                                </div>
                                {!! isset($block_users_pagination)?$block_users_pagination:'' !!}
                            </div>
                        </div>
                    </div>
                    <!-- END PANEL FOR BLOCK USER -->
                    <!-- PANEL FOR ADMINS -->
                    <div id="active_user" class="tab-pane {{$tab=='active_user' ? 'active':''}}">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover" id="sample-table-1">
                                        <thead>
                                        <tr>
                                            <th>SL</th>
                                            <th>Name</th>
                                            <th>UserID</th>
                                            <th>MobileNumber</th>
                                            <th>Email</th>
                                            <th>DeviceType</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @if (!empty($active_users) && count($active_users)>0)
                                            <?php $page=isset($_GET['page'])? ($_GET['page']-1):0;?>
                                            @foreach ($active_users as $key => $active_users_list)
                                                <tr>
                                                    <td>{{ ($key+1+($active_users_perPage*$page)) }}</td>
                                                    <td><a target="_blank" href="{{ url('/admin/service/customer/' .$active_users_list->id . '/order' ) }}">{{ $active_users_list->name }}</a></td>
                                                    <td>{{ $active_users_list->id }}</td>
                                                    <td>{{ $active_users_list->mobile_number }}</td>
                                                    <td>{{ $active_users_list->email }}</td>
                                                    <td>{{ $active_users_list->device_type }}</td>
                                                    <td>
                                                        @if($active_users_list->status == "active")
                                                            <span class="label label-success btn-squared">{{ $active_users_list->status }}</span>
                                                        @else
                                                            <span class="label label-danger btn-squared">{{ $active_users_list->status }}</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($active_users_list->status=="active")
                                                            <button class="btn btn-danger btn-xs user_status btn-squared"
                                                                    data-user-id="{{$active_users_list->id}}" data-status="deactivate">
                                                                Deactivate
                                                            </button>
                                                        @else
                                                            <button class="btn btn-success btn-xs user_status btn-squared"
                                                                    data-user-id="{{$active_users_list->id}}" data-status="active">
                                                                Activate
                                                            </button>
                                                        @endif
                                                            <button class="btn btn-xs btn-bricky customer_delete"  data-user-id="{{$active_users_list->id}}">
                                                                <i class="fa fa-trash-o"></i>
                                                                Delete
                                                            </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="7">
                                                    <div class="alert alert-success" role="alert">
                                                        <center><h4>No Data Available !</h4></center>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endif
                                        </tbody>
                                    </table>
                                </div>
                                {!! isset($active_users_pagination)?$active_users_pagination:'' !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('JScript')
<script>
    $(function () {
        var site_url = $('.site_url').val();
        var site_prefix = $('.site_prefix').val();
        $('.user_status').on('click', function (e) {
            e.preventDefault();
            var id = $(this).data('user-id');
            var value = $(this).data('status');
            if(value == "active") {
                bootbox.dialog({
                    message: "Are you sure you want to Active this user ?",
                    title: "<i class='glyphicon glyphicon-eye-open'></i> Active !",
                    buttons: {
                        danger: {
                            label: "No!",
                            className: "btn-danger btn-squared",
                            callback: function() {
                                $('.bootbox').modal('hide');
                            }
                        },
                        success: {
                            label: "Yes!",
                            className: "btn-success btn-squared",
                            callback: function() {
                                $.ajax({
                                    type: 'GET',
                                    url: site_url+site_prefix+'/change/user/status/'+id+'/'+value,
                                }).done(function(response){
                                    bootbox.alert(response,
                                        function(){
                                            location.reload(true);
                                        }
                                    );

                                }).fail(function(response){
                                    bootbox.alert(response);
                                })
                            }
                        }
                    }
                });
            } else {
                bootbox.dialog({
                    message: "Are you sure you want to Deactivate this user ?",
                    title: "<i class='glyphicon glyphicon-eye-close'></i> Deactivate !",
                    buttons: {
                        danger: {
                            label: "No!",
                            className: "btn-danger btn-squared",
                            callback: function() {
                                $('.bootbox').modal('hide');
                            }
                        },
                        success: {
                            label: "Yes!",
                            className: "btn-success btn-squared",
                            callback: function() {
                                $.ajax({
                                    type: 'GET',
                                    url: site_url+site_prefix+'/change/user/status/'+id+'/'+value,
                                }).done(function(response){
                                    bootbox.alert(response,
                                        function(){
                                            location.reload(true);
                                        }
                                    );
                                }).fail(function(response){
                                    bootbox.alert(response);
                                })
                            }
                        }
                    }
                });
            }
        });

        $('.customer_delete').on('click', function (e) {
            e.preventDefault();
            var id = $(this).data('user-id');
            bootbox.dialog({
                message: "Are you sure you want to Delete this user ?",
                title: "<i class='glyphicon glyphicon-eye-open'></i> Delete !",
                buttons: {
                    danger: {
                        label: "No!",
                        className: "btn-danger btn-squared",
                        callback: function() {
                            $('.bootbox').modal('hide');
                        }
                    },
                    success: {
                        label: "Yes!",
                        className: "btn-success btn-squared",
                        callback: function() {
                            $.ajax({
                                type: 'GET',
                                url: site_url+site_prefix+'/user/profile/remove/'+id,
                            }).done(function(response){
                                bootbox.alert(response,
                                    function(){
                                        location.reload(true);
                                    }
                                );

                            }).fail(function(response){
                                bootbox.alert(response);
                            })
                        }
                    }
                }
            });
        });

    });
</script>
@endsection

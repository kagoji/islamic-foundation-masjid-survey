@extends('layout.master')
@section('content')
    <!--SHOW ERROR MESSAGE DIV-->
    @inject('ACL', 'App\Repositories\RolePermissionForBlade')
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
                    <li class="{{($tab=='create_user') ? 'active' : ''}}">
                        <a data-toggle="tab" href="#create_user">
                            Create User
                        </a>
                    </li>
                    @if(\Auth::user()->user_type=='admin')
                        <li class="{{$tab=='admin_user' ? 'active':''}}">
                            <a data-toggle="tab" href="#admin_user">
                                Admin User
                            </a>
                        </li>
                    @endif
                    <li class="{{$tab=='district_supervisor' ? 'active':''}}">
                        <a data-toggle="tab" href="#district_supervisor">
                            District Supervisor
                        </a>
                    </li>
                    <li class="{{$tab=='upazila_supervisor' ? 'active':''}}">
                        <a data-toggle="tab" href="#upazila_supervisor">
                            Upazila Supervisor
                        </a>
                    </li>
                    <li class="{{$tab=='survey_staff' ? 'active':''}}">
                        <a data-toggle="tab" href="#survey_staff">
                            Surveyor
                        </a>
                    </li>
                    <li class="{{($tab=='blocked_user') ? 'active' : ''}}">
                        <a data-toggle="tab" href="#blocked_user">
                            Blocked Users
                        </a>
                    </li>

                    {{--<li class="{{$tab=='assign_permission' ? 'active':''}}">
                        <a data-toggle="tab" href="#assign_permission">
                            Assign Permission
                        </a>
                    </li>--}}
                </ul>
                <div class="tab-content">
                    <!-- PANEL FOR CREATE USER -->
                    <div id="create_user" class="tab-pane {{$tab=='create_user' ? 'active':''}}">
                        <div class="row">
                            <div class="col-md-12">
                                <form id="user-form"  action="{{url(Request()->route()->getPrefix().'/user/create')}}" method="post"
                                       enctype="multipart/form-data" class="user-form">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <h3>Account Info</h3>
                                            <hr>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="firstname2" class="control-label">
                                                    Name
                                                    <span class="symbol" aria-required="true"></span>
                                                </label>
                                                <input id="first_name" type="text" placeholder="Name"
                                                       class="form-control" name="name"/>
                                            </div>
                                            <div class="form-group">
                                                <label for="email2" class="control-label">
                                                    Email Address
                                                    <span class="symbol" aria-required="true"></span>
                                                </label>
                                                <input type="email" placeholder="email@example.com" class="form-control" name="email">
                                            </div>
                                            <div class="form-group">
                                                <label for="email2" class="control-label">
                                                    Mobile
                                                    <span class="symbol" aria-required="true"></span>
                                                </label>
                                                <input type="text" placeholder="017XXXXXXXX" class="form-control" name="mobile_number">
                                            </div>
                                            <div class="form-group">
                                                <label for="email2" class="control-label">
                                                    NID
                                                    <span class="symbol" aria-required="true"></span>
                                                </label>
                                                <input type="text" placeholder="XXXXXXXX" class="form-control" name="user_nid">
                                            </div>
                                            <div class="form-group">
                                                <label for="email2" class="control-label">
                                                    Address
                                                    <span class="symbol" aria-required="true"></span>
                                                </label>
                                                <textarea class="form-control" name="user_address" cols="10" rows="3"></textarea>
                                            </div>
                                            <div class="form-group">
                                                <label class="control-label">
                                                    Select role
                                                    <span class="symbol" aria-required="true"></span>
                                                </label>
                                                <select  class="form-control search-select" name="roles" required>
                                                    <option value="">Roles </option>
                                                    @if(isset($roles)&&count($roles)>0)
                                                        @foreach($roles as $role)
                                                            {{--  @if($role->name !='customer') --}}
                                                             <option value="{{$role->id}}"> {{ucfirst($role->name)}} </option>
                                                            {{-- @endif --}}
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                            {{-- <div class="form-group">
                                                <label for="form-field-select-4">
                                                    Select permissions
                                                </label>
                                                <select multiple="multiple" id="form-field-select-4" class="form-control search-select" name="permissions[]" required>
                                                    <option value="">Permissions</option>
                                                    @if(isset($permissions) && count($permissions))
                                                        @foreach($permissions as $permis)
                                                            <option value="{{ $permis->id }}">{{ucfirst($permis->name)}}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div> --}}
                                            
                                        </div>
                                        <div class="col-md-6">
                                            
                                            <div class="form-group">
                                                <label class="control-label">
                                                    Select District
                                                    <span class="symbol" aria-required="true"></span>
                                                </label>
                                                <select  class="form-control search-select district_change district_list" name="user_district_id" >
                                                    <option value="">জেলা </option>
                                                    @if(isset($all_districts) && !empty($all_districts) && count($all_districts)>0)
                                                        @foreach($all_districts as $key =>$districts)
                                                            <option data-code="{{$districts->district_code}}"  value="{{$districts->id}}">{{$districts->district_bn_name}} / {{$districts->district_name}}
                                                                -{{$districts->district_code}}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="form-field-select-4">
                                                    Select Upazila
                                                </label>
                                                <select  class="upazila_change form-control  upazila_list"
                                                    name="user_upazila_id">
                                                    <option value="">উপজেলা </option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label class="control-label">
                                                    Password
                                                    <span class="symbol" aria-required="true"></span>
                                                </label>
                                                <input type="password" name="password" placeholder="********"
                                                       class="form-control" id="password" value="" />
                                            </div>
                                            <div class="form-group">
                                                <label class="control-label">
                                                    Confirm Password
                                                    <span class="symbol required" aria-required="true"></span>
                                                </label>
                                                <input type="password" id="confirm_password" class="form-control" name="confirm_password"
                                                       placeholder="********" value=""   />
                                            </div>
                                            <div class="form-group">
                                                <label> User Profile Image </label>
                                                <div class="fileupload fileupload-new" data-provides="fileupload">
                                                    <div class="fileupload-new thumbnail profile_img_size" >
                                                        <img width="150px" height="150px" src="{{asset('assets/images/user/admin/profile.png')}}" alt="">
                                                    </div>
                                                    <div class="fileupload-preview fileupload-exists thumbnail profile_img_size"
                                                         style="line-height: 20px;">
                                                    </div>
                                                    <div class="user-edit-image-buttons">
													<span class="btn btn-light-grey btn-file">
														<span class="fileupload-new image-filechange">
                                                            <i class="fa fa-picture"></i> Select image
                                                        </span>
														<span class="fileupload-exists image-filechange">
                                                            <i class="fa fa-picture"></i> Change
                                                        </span>
														<input type="file" name="image_url" value="" />
													</span>
                                                        <a href="#" class="btn fileupload-exists btn-light-grey"
                                                           data-dismiss="fileupload">
                                                            <i class="fa fa-times"></i> Remove
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p>
                                                By clicking Register, you are agreeing to the Policy and Terms &amp; Conditions.
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="hidden" name="_token" value="{{csrf_token()}}">
                                            <button class="btn btn-teal btn-block" type="submit">
                                                Register <i class="fa fa-arrow-circle-right"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- END PANEL FOR CREATE USER -->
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
                                            <th>Name Slug</th>
                                            <th>Email</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @if (!empty($block_users) && count($block_users)>0)
                                            @foreach ($block_users as $key => $blocked_user_list)
                                                <tr>
                                                    <td>{{ $key+1 }}</td>
                                                    <td>{{ $blocked_user_list->name }}</td>
                                                    <td>{{ $blocked_user_list->name_slug }}</td>
                                                    <td>{{ $blocked_user_list->email }}</td>
                                                    <th><span class="label label-danger btn-squared">{{ $blocked_user_list->status }}</span></th>
                                                    <td>
                                                        <button class="btn btn-success btn-xs user_status btn-squared"
                                                                data-user-id="{{$blocked_user_list->id}}" data-status="active">
                                                            Activate
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="9">
                                                    <div class="alert alert-success" role="alert">
                                                        <center><h4>No Data Available !</h4></center>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- END PANEL FOR BLOCK USER -->
                    <!-- PANEL FOR ADMINS -->
                    <div id="admin_user" class="tab-pane {{$tab=='admin_user' ? 'active':''}}">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover" id="sample-table-1">
                                        <thead>
                                        <tr>
                                            <th>SL</th>
                                            <th>Name</th>
                                            <th>Name Slug</th>
                                            <th>Email</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @if (!empty($active_users) && count($active_users)>0)
                                            @foreach ($active_users as $key => $active_users_list)
                                                <tr>
                                                    <td>{{ $key+1 }}</td>
                                                    <td>{{ $active_users_list->name }}</td>
                                                    <td>{{ $active_users_list->name_slug }}</td>
                                                    <td>{{ $active_users_list->email }}</td>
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
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="9">
                                                    <div class="alert alert-success" role="alert">
                                                        <center><h4>No Data Available !</h4></center>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- PANEL FOR district_supervisor -->
                    <div id="district_supervisor" class="tab-pane {{$tab=='district_supervisor' ? 'active':''}}">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover" id="sample-table-1">
                                        <thead>
                                        <tr>
                                            <th>SL</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>District</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                            @if (!empty($district_supervisor) && count($district_supervisor)>0)
                                                @foreach ($district_supervisor as $key => $user_list)
                                                    <tr>
                                                        <td>{{ $key+1 }}</td>
                                                        <td>{{ $user_list->name }}</td>
                                                        <td>{{ $user_list->email }}</td>
                                                        <td>{{ $user_list->user_district }}</td>
                                                        <td>
                                                            @if($user_list->status == "active")
                                                                <span class="label label-success btn-squared">{{ $user_list->status }}</span>
                                                            @else
                                                                <span class="label label-danger btn-squared">{{ $user_list->status }}</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if ($user_list->status=="active")
                                                                <button class="btn btn-danger btn-xs user_status btn-squared"
                                                                        data-user-id="{{$user_list->id}}" data-status="deactivate">
                                                                    Deactivate
                                                                </button>
                                                            @else
                                                                <button class="btn btn-success btn-xs user_status btn-squared"
                                                                        data-user-id="{{$user_list->id}}" data-status="active">
                                                                    Activate
                                                                </button>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="6">
                                                        <div class="alert alert-success" role="alert">
                                                            <center><h4>No District supervisor Available !</h4></center>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- END PANEL district_supervisor -->
                    <!-- PANEL FOR upazila_supervisor -->
                    <div id="upazila_supervisor" class="tab-pane {{$tab=='upazila_supervisor' ? 'active':''}}">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover" id="sample-table-1">
                                        <thead>
                                        <tr>
                                            <th>SL</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>District</th>
                                            <th>Upazila</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                            @if (!empty($upazila_supervisor) && count($upazila_supervisor)>0)
                                                @foreach ($upazila_supervisor as $key => $user_list)
                                                    <tr>
                                                        <td>{{ $key+1 }}</td>
                                                        <td>{{ $user_list->name }}</td>
                                                        <td>{{ $user_list->email }}</td>
                                                        <td>{{ $user_list->user_district }}</td>
                                                        <td>{{ $user_list->user_upazila }}</td>
                                                        <td>
                                                            @if($user_list->status == "active")
                                                                <span class="label label-success btn-squared">{{ $user_list->status }}</span>
                                                            @else
                                                                <span class="label label-danger btn-squared">{{ $user_list->status }}</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if ($user_list->status=="active")
                                                                <button class="btn btn-danger btn-xs user_status btn-squared"
                                                                        data-user-id="{{$user_list->id}}" data-status="deactivate">
                                                                    Deactivate
                                                                </button>
                                                            @else
                                                                <button class="btn btn-success btn-xs user_status btn-squared"
                                                                        data-user-id="{{$user_list->id}}" data-status="active">
                                                                    Activate
                                                                </button>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="7">
                                                        <div class="alert alert-success" role="alert">
                                                            <center><h4>No Upazila supervisor Available !</h4></center>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- END PANEL upazila_supervisor -->
                    <!-- PANEL FOR upazila_supervisor -->
                    <div id="survey_staff" class="tab-pane {{$tab=='survey_staff' ? 'active':''}}">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover" id="sample-table-1">
                                        <thead>
                                        <tr>
                                            <th>SL</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>District</th>
                                            <th>Upazila</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                            @if (!empty($survey_staff) && count($survey_staff)>0)
                                                @foreach ($survey_staff as $key => $user_list)
                                                    <tr>
                                                        <td>{{ $key+1 }}</td>
                                                        <td>{{ $user_list->name }}</td>
                                                        <td>{{ $user_list->email }}</td>
                                                        <td>{{ $user_list->user_district }}</td>
                                                        <td>{{ $user_list->user_upazila }}</td>
                                                        <td>
                                                            @if($user_list->status == "active")
                                                                <span class="label label-success btn-squared">{{ $user_list->status }}</span>
                                                            @else
                                                                <span class="label label-danger btn-squared">{{ $user_list->status }}</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if ($user_list->status=="active")
                                                                <button class="btn btn-danger btn-xs user_status btn-squared"
                                                                        data-user-id="{{$user_list->id}}" data-status="deactivate">
                                                                    Deactivate
                                                                </button>
                                                            @else
                                                                <button class="btn btn-success btn-xs user_status btn-squared"
                                                                        data-user-id="{{$user_list->id}}" data-status="active">
                                                                    Activate
                                                                </button>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="7">
                                                        <div class="alert alert-success" role="alert">
                                                            <center><h4>No Surveyor Available !</h4></center>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- END PANEL upazila_supervisor -->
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
        $('#user-form').validate({
            rules: {
                name: {
                    required: true
                },
                email: {
                    required: true,
                    email: true
                },
                user_mobile: {
                    required: true
                },
                user_type: {
                    required:true
                },
                password : {
                    minlength : 4,
                    required : true
                },
                confirm_password : {
                    required : true,
                    minlength : 4,
                    equalTo : "#password"
                },
                user_role: {
                    required: true
                }
            },
            highlight: function (element) {
                $(element).closest('.form-group').removeClass('has-success').addClass('has-error');
            },
            unhighlight: function (element) {
                $(element).closest('.form-group').removeClass('has-error').addClass('has-success');
            },
            errorElement: 'span',
            errorClass: 'help-block',
            errorPlacement: function (error, element) {
                if (element.parent('.input-group').length) {
                    error.insertAfter(element.parent());
                } else {
                    error.insertAfter(element);
                    element.attr("placeholder",error.text());
                }
            }
        });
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

        $('.assign_user').on('click', function (e) {
            e.preventDefault();
            user_id = $('.assign_user option:selected').val();
            current_url = site_url+'/admin/user/management?tab=assign_permission';
            if(user_id.length > 0){
                window.location.href = current_url +'&user_id='+user_id;
            }else window.location.href = current_url;
        });
        /*GetUpazila By District*/
        $('.district_change').on('change', function (e) {
                e.preventDefault();
                var optionSelected = $(this).find("option:selected");
                var district_id = optionSelected.val();
                var district_code = optionSelected.data('code');

                console.log('Dis ID '+district_id);
                console.log('Dis CODE'+district_code);
                if (district_id != "0") {
                    $.ajax({
                        type: 'GET',
                        url: site_url + site_prefix + '/get-upazila/by-district-'+district_id,
                    }).done(function (response) {

                        let str = district_code.toString();
                        var digits = str.split("");
                        $('#digit-3').val(digits[0]);
                        $('#digit-4').val(digits[1]);

                        $('.upazila_list').html(response)
                    }).fail(function (response) {

                    })
                }
            });

        /*GetUnion by Upazila*/
        $('.upazila_change').on('change', function (e) {
                e.preventDefault();
                var optionSelected = $(this).find("option:selected");
                var upazila_id = optionSelected.val();
                var upazila_code = optionSelected.data('code');

                console.log('Upz ID '+upazila_id);
                console.log('Upz CODE'+upazila_code);
                if (upazila_id != "0") {
                    $.ajax({
                        type: 'GET',
                        url: site_url + site_prefix + '/get-union/by-upazila-'+upazila_id,
                    }).done(function (response) {

                        let str = upazila_code.toString();
                        var digits = str.split("");
                        $('#digit-5').val(digits[0]);
                        $('#digit-6').val(digits[1]);

                        $('.union_list').html(response)
                    }).fail(function (response) {

                    })
                }
            });
    });
</script>
@endsection

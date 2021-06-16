@extends('layout.master')
@section('content')
    @inject('ACL', 'App\Repositories\RolePermissionForBlade')
    <style>
        .zoom:hover {
            -ms-transform: scale(1.5); /* IE 9 */
            -webkit-transform: scale(1.5); /* Safari 3-8 */
            transform: scale(1.5);
        }
    </style>
    <div class="row">
        <div class="col-md-12">
            <div class="table-responsive">
                <form name="partnerSearchForm" method="GET" action="{{url(Request()->route()->getPrefix().'/service/partner/list')}}">
                    <table class="table table-borderless table-hover partnerSearchTable" id="sample-table-2">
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
                                                <option value="{{$type}}">
{{--                                                    @if($type == (isset($selected_search['search_type']) ? $selected_search['search_type'] : '')) selected @endif>--}}
                                                    {{ucfirst(str_replace('_', ' ', $type))}}
                                                </option>
                                            @endif
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <input type="text" class="form-control search_keyword_input" name="search_keyword" id="search_keyword_input" placeholder="Enter keyword">
                                    <select class="form-control search_keyword_select hide" name="search_keyword_select" id="search_keyword_select">
                                        <option value="">Select Keyword</option>

                                    </select>
                                </td>
                                <td>
                                    <button type="submit" class="btn btn-blue">
                                        Search
                                    </button>
                                </td>
                            </tr>
                            @if(isset($selected_search['search_type']) && $selected_search['search_type'] &&
                                isset($selected_search['search_keyword']) && $selected_search['search_keyword'])
                                <th>
                                    <td colspan="4">Showing search result for "{{$selected_search['search_type']}}",
                                        "{{$selected_search['search_keyword']}}"</td>
                                </th>
                            @endif
                        </thead>
                    </table>
                </form>
            </div>
        </div>
    </div>
    <div class="row">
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
    <div class="row ">
        <div class="col-md-12">
            <ul id="myTab" class="nav nav-tabs tab-bricky">
                <li class="active">
                    <a>
                        <i class="green clip-puzzle-2"></i>  Taskers
                    </a>
                </li>

            </ul>
            <div class="tab-content">
                <div class="tab-pane active" id="add_push">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <i class="fa fa-external-link-square"></i>
                                    Tasker List
                                    <div class="panel-tools">
                                        <a class="btn btn-xs btn-link panel-collapse collapses" href="#">
                                        </a>
                                        <a class="btn btn-xs btn-link panel-close" href="#">
                                            <i class="fa fa-times"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="panel-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover table-bordered table-striped nopadding" id="sample-table-1">
                                            <thead>
                                            <tr>
                                                <th>SL</th>
                                                <th>TaskerName</th>
                                                <th>Image</th>
                                                <th>UserID</th>
                                                <th>Email</th>
                                                <th>Mobile</th>
                                                <th>BusinessType</th>
                                                <th>Document status</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @if(!empty($partner_all_data) && count($partner_all_data) > 0)
                                                <?php $page=isset($_GET['page'])? ($_GET['page']-1):0;?>
                                                @foreach($partner_all_data as $key => $list)
                                                    <tr >
                                                        <td>{{ ($key+1+($perPage*$page)) }}</td>
                                                        <td>{{$list->partner_name}}</td>
                                                        <td>
                                                            <img
                                                                alt="partner"
                                                                src="{{\App\Image::thumbnailUrl($list->image_name)}}"
                                                                style="width: 50px; height: 50px;"
                                                            >
                                                        </td>
                                                        <td>{{$list->partner_user_id}}</td>
                                                        <td>{{$list->partner_email}}</td>
                                                        <td>{{$list->partner_mobile_number}}</td>
                                                        <td>@php
                                                        echo isset($list->partner_business_type)?'<span class="label label-primary">'.strtoupper($list->partner_business_type).'</span>':'<span class="label label-primary">PERSONAL</span>';@endphp</td>
                                                        <td><b>{{$list->document_verification_status ? ucwords($list->document_verification_status) : 'Pending'}}</b></td>
                                                        <td>
                                                            @if(isset($list->partner_status)&&($list->partner_status=='active'))
                                                                <span class="label label-success">Active</span>
                                                            @elseif(isset($list->partner_status)&&($list->partner_status=='pending'))
                                                            <span class="label label-info">Pending</span>
                                                            @elseif(isset($list->partner_status)&&($list->partner_status=='de-active'))
                                                            <span class="label label-danger">DeActivated</span>
                                                                @else
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <button type="button" class="btn btn-purple">
                                                                    <i class="fa fa-wrench"></i>
                                                                    Setting
                                                                </button>
                                                                <button data-toggle="dropdown" class="btn btn-purple dropdown-toggle">
                                                                    <span class="caret"></span>
                                                                </button>
                                                                <ul class="dropdown-menu" role="menu">

                                                                    @if($ACL->hasPermission('edit'))<li> <a href="{{url('/admin/service/partner/edit',$list->id)}}"> <i class="fa fa-pencil "></i> Edit</a> </li>@endif
                                                                    @if($ACL->hasPermission('view'))<li><a href="{{url('/admin/service/partner/view',$list->id)}}" ><i class="clip-zoom-in" ></i>PartnerView</a> </li>@endif
                                                                        @if($ACL->hasPermission('delete'))<li> <a data-class-id="{{$list->partner_user_id}}" class="partner_delete"><i class="fa  fa-trash-o" ></i> Delete</a> </li>@endif
                                                                    <li class="divider"></li>
                                                                    @if(isset($list->partner_status)&&($list->partner_status=='active'))
                                                                            @if($ACL->hasPermission('edit'))<li> <a  data-partner-id="{{$list->id}}" data-change-status="de-active" class="partner_status_change"> <i class="clip-user-block"></i> DeActive</a> </li>@endif
                                                                                @if($ACL->hasPermission('edit'))<li> <a  data-partner-id="{{$list->id}}" data-change-status="pending" class="partner_status_change"> <i class="clip-user-cancel"></i> Pending</a> </li>@endif
                                                                        @elseif(isset($list->partner_status)&&($list->partner_status=='pending'))
                                                                            @if($ACL->hasPermission('edit'))<li> <a data-partner-id="{{$list->id}}" data-change-status="de-active" class="partner_status_change"> <i class="clip-user-block"></i> DeActive</a> </li>@endif
                                                                        @if($ACL->hasPermission('edit'))<li> <a  data-partner-id="{{$list->id}}" data-change-status="active" class="partner_status_change"> <i class="clip-checkmark-2"></i> Active</a> </li>@endif
                                                                        @elseif(isset($list->partner_status)&&($list->partner_status=='de-active'))
                                                                            @if($ACL->hasPermission('edit'))<li> <a  data-partner-id="{{$list->id}}" data-change-status="active" class="partner_status_change"> <i class="clip-checkmark-2"></i> Active</a> </li>@endif
                                                                                @if($ACL->hasPermission('edit'))<li> <a  data-partner-id="{{$list->id}}" data-change-status="pending" class="partner_status_change"> <i class="clip-user-cancel"></i> Pending</a> </li>@endif
                                                            @else
                                                                            @if($ACL->hasPermission('edit'))<li> <a data-partner-id="{{$list->id}}" data-change-status="de-active" class="partner_status_change"> <i class="clip-user-block"></i> DeActive</a> </li>@endif
                                                                            @if($ACL->hasPermission('edit'))<li> <a  data-partner-id="{{$list->id}}" data-change-status="active" class="partner_status_change"> <i class="clip-checkmark-2"></i> Active</a> </li>@endif

                                                                    @endif
                                                                        <li class="divider"></li>
                                                                        <li> <a data-partner-id="{{$list->id}}" class="document_verify_btn"> <i class="clip-file-check"></i> Documents</a>

                                                                </ul>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr class="text-center">
                                                    <td colspan="5">No Data available</td>
                                                </tr>
                                            @endif
                                            </tbody>
                                        </table>
                                        <?php echo isset($pagination) ? $pagination:"";?>
                                    </div>
                                </div>
                            </div>

                    </div>

                </div>
            </div>
            </div>
        </div>
    </div>
    <!-- start: Form to View category -->
    <div id="viewVerificationDocs" class="modal fade viewVerificationDocsModal" tabindex="-1" data-width="600" style="display: none;">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                <i class="clip-close-3"></i>
            </button>

            <h4 class="modal-title">View Tasker Verification Docs</h4>

        </div>
        <div class="modal-body">

            <div class="container">
                <div class="row">
                    <div class="col-xs-12 verificationImageDiv">


                    </div>
                    <input type="hidden" name="verification_id" class="verification_id">
                </div>
            </div>

        </div>
        <div class="modal-footer">
            <button type="button" data-dismiss="modal" class="btn btn-success accptBtn">
                Accept
            </button>
            <button type="button" data-dismiss="modal" class="btn btn-danger rjctBtn">
                Reject
            </button>
        </div>
    </div>
@endsection
@section('JScript')
    <script>
        $(function () {
            var site_url = $('.site_url').val();
            var site_prefix = $('.site_prefix').val();

            // news delete
            $('.partner_delete').on('click', function (e) {
                e.preventDefault();
                var id = $(this).data('class-id');
                bootbox.dialog({
                    message: "Are you sure you want to delete this Tasker ?",
                    title: "<i class='glyphicon glyphicon-trash'></i> Delete !",
                    buttons: {
                        success: {
                            label: "No",
                            className: "btn-success btn-squared",
                            callback: function() {
                                $('.bootbox').modal('hide');
                            }
                        },
                        danger: {
                            label: "Delete!",
                            className: "btn-danger btn-squared",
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

        $('.partner_status_change').on('click', function (e) {
            var site_url = $('.site_url').val();
            var site_prefix = $('.site_prefix').val();
            e.preventDefault();
            var id = $(this).data('partner-id');
            var value = $(this).data('change-status');
                bootbox.dialog({
                    message: "Are you sure you want to "+value+" this user ?",
                    title: "<i class='glyphicon glyphicon-eye-open'></i> "+value+"!",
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
                                    url: site_url+site_prefix+'/service/partner/status-'+value+'/id-'+id,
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
        </script>
@endsection

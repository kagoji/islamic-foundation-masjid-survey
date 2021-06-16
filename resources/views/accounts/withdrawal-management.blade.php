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
    <div class="row">
        <div class="col-md-12">
            <div id="pricing_table_example1" class="row">
                <div class="col-sm-12">
                    <div class="pricing-table col-sm-2 col-xs-12" style="background: none repeat scroll 0 0 #569099">
                        <h3>Today Request<span>{{isset($withdrawal_info['today_request'])?$withdrawal_info['today_request']:0}}</span></h3>
                    </div>
                    <div class="pricing-table col-sm-2 col-xs-12" style="background: none repeat scroll 0 0 #57517b">
                        <h3>Total Request<span>{{isset($withdrawal_info['total_request'])?$withdrawal_info['total_request']:0}}</span></h3>
                    </div>
                    <div class="pricing-table col-sm-2 col-xs-12" style="background: none repeat scroll 0 0 #afaa6d">
                        <h3>Today InTransit<span>{{isset($withdrawal_info['today_in_transit'])?$withdrawal_info['today_in_transit']:0}}</span></h3>
                    </div>
                    <div class="pricing-table col-sm-2 col-xs-12" style="background: none repeat scroll 0 0 #57517b">
                        <h3>Total InTransit<span>{{isset($withdrawal_info['total_in_transit'])?$withdrawal_info['total_in_transit']:0}}</span></h3>
                    </div>
                    <div class="pricing-table col-sm-2 col-xs-12" style="background: none repeat scroll 0 0 #57517b">
                        <h3>Today Paid<span>{{isset($withdrawal_info['today_paid'])?$withdrawal_info['today_paid']:0}}</span></h3>
                    </div>
                    <div class="pricing-table col-sm-2 col-xs-12" style="background: none repeat scroll 0 0 #3D9400">
                        <h3>Total Paid<span>{{isset($withdrawal_info['total_paid'])?$withdrawal_info['total_paid']:0}}</span></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <hr>
    <div class="row ">
        <div class="col-sm-12">
            <div class="tabbable">
                <ul class="nav nav-tabs tab-padding tab-space-3 tab-blue" id="myTab4">

                    <li class="{{isset($tab)&&($tab=='requested') ? 'active' : ''}}">
                        <a href="{{url(Request()->route()->getPrefix().'/withdrawal/transaction/list?tab=requested')}}">
                            Requested
                        </a>
                    </li>
                    <li class="{{isset($tab)&&($tab=='in_transit') ? 'active' : ''}}">
                        <a href="{{url(Request()->route()->getPrefix().'/withdrawal/transaction/list?tab=in_transit')}}">
                            In Transit
                        </a>
                    </li>
                    <li class="{{isset($tab)&&($tab=='paid') ? 'active' : ''}}">
                        <a href="{{url(Request()->route()->getPrefix().'/withdrawal/transaction/list?tab=paid')}}">
                            Paid
                        </a>
                    </li>

                </ul>
                <div class="tab-content">
                    <!-- PANEL FOR BLOCK USER -->
                    <div id="blocked_user" class="tab-pane active">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover" id="sample-table-1">
                                        <thead>
                                        <tr>
                                            <th>SL</th>
                                            <th>Date</th>
                                            <th>TaskerName</th>
                                            <th>MobileNumber</th>
                                            <th>Amount</th>
                                            <th>BankName</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @if (isset($withdrawal_tran['withdrawal_tran_list']) && count($withdrawal_tran['withdrawal_tran_list'])>0)
                                            <?php $page=isset($_GET['page'])? ($_GET['page']-1):0;?>
                                            @foreach ($withdrawal_tran['withdrawal_tran_list'] as $key => $withdrawal_tran_list)
                                                <tr>
                                                    <td>{{ ($key+1+($withdrawal_tran['withdrawal_tran_list_perPage']*$page)) }}</td>
                                                    <td>{{ date('Y-m-d',strtotime($withdrawal_tran_list->withdrawal_tran_date)) }}</td>
                                                    <td>{{ $withdrawal_tran_list->partner_name }}</td>
                                                    <td>{{ $withdrawal_tran_list->partner_mobile_number }}</td>
                                                    <td><b>{{ $withdrawal_tran_list->withdrawal_tran_currency }}</b> {{ $withdrawal_tran_list->withdrawal_tran_amount }}</td>
                                                    <td>{{ $withdrawal_tran_list->bank_name }}</td>
                                                    <th><span class="label label-default btn-squared">{{ strtoupper($withdrawal_tran_list->withdrawal_tran_status) }}</span></th>
                                                    <td>
                                                        @if($ACL->hasPermission('edit'))
                                                            <button class="btn btn-success btn-xs withdrawalView btn-squared"
                                                                    data-withdrawal-id="{{$withdrawal_tran_list->withdrawal_tran_id}}">
                                                                ViewDetails
                                                            </button>
                                                            @if($withdrawal_tran_list->withdrawal_tran_status=='requested')
                                                                <button class="btn btn-info btn-xs withdrawalAccept btn-squared"
                                                                        data-withdrawal-id="{{$withdrawal_tran_list->withdrawal_tran_id}}">
                                                                    <i class="fa fa-check-square-o"></i>
                                                                    Accept
                                                                </button>
                                                            @endif
                                                            @if($withdrawal_tran_list->withdrawal_tran_status=='in_transit')
                                                                <button class="btn btn-primary btn-xs withdrawalMakePaid btn-squared"
                                                                        data-withdrawal-id="{{$withdrawal_tran_list->withdrawal_tran_id}}">
                                                                    <i class="fa fa-check-square-o"></i>
                                                                    Make Payment
                                                                </button>
                                                            @endif
                                                        @endif

                                                    </td>
                                                </tr>

                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="8">
                                                    <div class="alert alert-success" role="alert">
                                                        <center><h4>No Data Available !</h4></center>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endif
                                        </tbody>
                                    </table>
                                </div>
                                {!! isset($withdrawal_tran['withdrawal_tran_list_pagination'])?$withdrawal_tran['withdrawal_tran_list_pagination']:'' !!}
                            </div>
                        </div>
                    </div>
                    <!-- END PANEL FOR BLOCK USER -->

                </div>
            </div>
        </div>
    </div>

    <!-- Modal Withdrawal Details -->
    <div id="viewWithdrawalRequest" class="modal fade viewWithdrawalModal" tabindex="-1" data-width="600" style="display: none;">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                <i class="clip-close-3"></i>
            </button>

            <h4 class="modal-title">Withdrawal Transaction Details</h4>

        </div>
        <div class="modal-body">

            <div class="container">
                <div class="row">
                    <div class="col-xs-12 withdrawalDetails">


                    </div>
                    <input type="hidden" name="withdrawal_tran_id" class="withdrawal_tran_id">
                </div>
            </div>

        </div>
        <div class="modal-footer">
            @if(isset($tab)&&($tab=='requested'))
                <button type="button" data-dismiss="modal" class="btn btn-success acceptRequestBtn">
                    Accept
                </button>
                <button type="button" data-dismiss="modal" class="btn btn-danger rejectRequestBtn">
                    Reject
                </button>
            @endif
            @if(isset($tab)&&($tab=='in_transit'))
                <button type="button" data-dismiss="modal" id="setWithdrawal" class="btn btn-primary withdrawalMakePaid" data-withdrawal-id="">
                    Make Payment
                </button>
            @endif

            <button type="button" data-dismiss="modal" class="btn btn-default">
                Cancel
            </button>

        </div>
    </div>

    <!-- Modal Withdrawal Reject -->
    <div id="viewWithdrawalRejectModal" class="modal fade" tabindex="-1" data-width="600" style="display: none;">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                <i class="clip-close-3"></i>
            </button>

            <h4 class="modal-title">Withdrawal Reject</h4>

        </div>
        <div class="modal-body">
            <div class="container">
                <div class="row">
                    <div class="col-xs-12">
                        <div class="form-group">
                            <label for="firstname2" class="control-label">
                                Reject Description
                                <span class="symbol" aria-required="true"></span>
                            </label>
                            <textarea class="reject_description form-control" cols="5" rows="3"></textarea>
                        </div>
                    </div>
                    <input type="hidden" name="withdrawal_tran_id" class="withdrawal_tran_id">
                </div>
            </div>

        </div>
        <div class="modal-footer">
            <button type="button"  class="btn btn-success rejectSubmit">
                Submit
            </button>
            <button type="button" data-dismiss="modal" class="btn btn-danger">
                Cancel
            </button>
        </div>
    </div>
@endsection

@section('JScript')
<script>
    $(function () {
        var site_url = $('.site_url').val();
        var site_prefix = $('.site_prefix').val();


        //view withdrawal Request
        $('.withdrawalView').on('click', function (e){
            e.preventDefault();
            var withdrawal_id = $(this).attr('data-withdrawal-id');
            $.get(site_url + site_prefix+'/withdrawal/transaction/details/'+ withdrawal_id, function (data){

                $('#viewWithdrawalRequest').find('.withdrawalDetails').html(data);
                $('#viewWithdrawalRequest').find('.withdrawal_tran_id').val(withdrawal_id);
                $('#setWithdrawal').attr('data-withdrawal-id',withdrawal_id);

                $('#viewWithdrawalRequest').modal();
            }, 'html')
        });

        // Withdrawal Accept
        $('#viewWithdrawalRequest').find('.acceptRequestBtn').on('click', function(e){
            e.preventDefault();
            var withdrawal_id = $('#viewWithdrawalRequest').find('.withdrawal_tran_id').val()

            $.get(site_url + site_prefix+'/withdrawal/transaction/update-status/id-'+withdrawal_id+'/status-in_transit',
                 function (data){
                    //alert(data.message)
                    location.reload();
                }, 'json')
        });

        // Withdrawal Accept
        $('.withdrawalAccept').on('click', function(e){
            e.preventDefault();
            var withdrawal_id = $(this).attr('data-withdrawal-id');
            bootbox.dialog({
                message: "Are you sure you want to Accept Withdrawal request ?",
                title: "<i class='glyphicon glyphicon-eye-open'></i> Accept !",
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
                                url: site_url+site_prefix+'/withdrawal/transaction/update-status/id-'+withdrawal_id+'/status-in_transit',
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
            })

        });

        // Withdrawal Reject
        $('#viewWithdrawalRequest').find('.rejectRequestBtn').on('click', function(e){
            e.preventDefault();
            var withdrawal_id = $('#viewWithdrawalRequest').find('.withdrawal_tran_id').val();
            $('#viewWithdrawalRejectModal').find('.withdrawal_tran_id').val(withdrawal_id);
            $('#viewWithdrawalRejectModal').modal();

        });
        $('#viewWithdrawalRejectModal').find('.rejectSubmit').on('click', function(e){
            e.preventDefault();
            var withdrawal_id = $('#viewWithdrawalRejectModal').find('.withdrawal_tran_id').val();
            var reject_description = $('#viewWithdrawalRejectModal').find('.reject_description').val();
            $.post(site_url+site_prefix+'/withdrawal/transaction/reject',
                {tran_id : withdrawal_id, reject_description : reject_description}, function (data){

                    if(data.status=='fail'){
                        $.each(data.errormessage, function( key, value ) {
                            alert( key + ": " + value );
                        });
                    }else{
                        $('#viewWithdrawalRejectModal').modal('hide');
                        location.reload(true);
                    }

                }, 'json')
        });


        // Withdrawal Make Payment
        $('.withdrawalMakePaid').on('click', function(e){
            e.preventDefault();
            var withdrawal_id = $(this).attr('data-withdrawal-id');
            bootbox.dialog({
                message: "Are you sure you want to Make Payment ?",
                title: "<i class='glyphicon glyphicon-eye-open'></i> Make Payment !",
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
                                url: site_url+site_prefix+'/withdrawal/transaction/update-status/id-'+withdrawal_id+'/status-paid',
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
            })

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

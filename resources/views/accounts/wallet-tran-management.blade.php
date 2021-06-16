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


    <div class="row space12">
        <ul class="mini-stats col-sm-12">
            <li class="col-sm-2">
                <div class="values">
                    <strong> € {{isset($wallet_info[0]->TodaysOrders)?$wallet_info[0]->TodaysOrders:0.0}}</strong>
                    <span class="label label-default btn-squared">Today Order Amount</span>
                </div>
            </li>
            <li class="col-sm-2">
                <div class="values">
                    <strong>€ {{isset($wallet_info[0]->TodaysCommission)?$wallet_info[0]->TodaysCommission:0.0}}</strong>
                    <span class="label label-default btn-success">Today Commission Amount</span>
                </div>
            </li>
            <li class="col-sm-2">
                <div class="values">
                    <strong>€ {{isset($wallet_info[0]->TodaysDealPromotion)?$wallet_info[0]->TodaysDealPromotion:0.0}}</strong>
                    <span class="label label-default btn-secondary">Today Deal Promotion Amount</span>
                </div>
            </li>
            <li class="col-sm-2">
                <div class="values">
                    <strong>€ {{isset($wallet_info[0]->TodaysLocked)?$wallet_info[0]->TodaysLocked:0.0}}</strong>
                    <span class="label label-default btn-primary">Today Locked Amount</span>
                </div>
            </li>
            <li class="col-sm-2">
                <div class="values">
                    <strong>€ {{isset($wallet_info[0]->TodaysAvailable)?$wallet_info[0]->TodaysAvailable:0.0}}</strong>
                    <span class="label label-default btn-green">Today Available Amount</span>
                </div>
            </li>

        </ul>
    </div>

    <hr>
    <div class="row ">
        <div class="col-sm-12">
            <div class="tabbable">
                <ul class="nav nav-tabs tab-padding tab-space-3 tab-blue" id="myTab4">

                    <li class="{{isset($tab)&&($tab=='order') ? 'active' : ''}}">
                        <a href="{{url(Request()->route()->getPrefix().'/app-wallet/transaction/list?tab=order')}}">
                            Order Tran
                        </a>
                    </li>
                    <li class="{{isset($tab)&&($tab=='commission') ? 'active' : ''}}">
                        <a href="{{url(Request()->route()->getPrefix().'/app-wallet/transaction/list?tab=commission')}}">
                            Commission Tran
                        </a>
                    </li>
                    <li class="{{isset($tab)&&($tab=='deal_promotion') ? 'active' : ''}}">
                        <a href="{{url(Request()->route()->getPrefix().'/app-wallet/transaction/list?tab=deal_promotion')}}">
                            DealPromotion Tran
                        </a>
                    </li>
                    <li class="{{isset($tab)&&($tab=='locked') ? 'active' : ''}}">
                        <a href="{{url(Request()->route()->getPrefix().'/app-wallet/transaction/list?tab=locked')}}">
                            Locked Tran
                        </a>
                    </li>

                    <li class="{{isset($tab)&&($tab=='available') ? 'active' : ''}}">
                        <a href="{{url(Request()->route()->getPrefix().'/app-wallet/transaction/list?tab=available')}}">
                            Available Tran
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
                                            <th>Description</th>
                                            <th>Amount</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @if (isset($app_tran['app_tran_list']) && count($app_tran['app_tran_list'])>0)
                                            <?php $page = isset($_GET['page']) ? ($_GET['page'] - 1) : 0;?>
                                            @foreach ($app_tran['app_tran_list'] as $key => $app_tran_list)
                                                <tr>
                                                    <td>{{ ($key+1+($app_tran['app_tran_list_perPage']*$page)) }}</td>
                                                    <td>{{ date('Y-m-d',strtotime($app_tran_list->done_tran_date)) }}</td>
                                                    <td>{{ $app_tran_list->partner_name }}</td>
                                                    <td>{{ $app_tran_list->partner_mobile_number }}</td>
                                                    <td>{{ $app_tran_list->done_tran_service_desc }}</td>
                                                    @if($app_tran_list->done_tran_account_type=='credit')

                                                        <th>
                                                            <span class="alert-success"> + {{ number_format((float)$app_tran_list->done_tran_amount,2,'.','') }}</span>
                                                        </th>
                                                    @else
                                                        <th>
                                                            <span class="alert-danger"> - {{ number_format((float)$app_tran_list->done_tran_amount,2,'.','') }}</span>
                                                        </th>
                                                    @endif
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
                                {!! isset($app_tran['app_tran_list_pagination'])?$app_tran['app_tran_list_pagination']:'' !!}
                            </div>
                        </div>
                    </div>
                    <!-- END PANEL FOR BLOCK USER -->

                </div>
            </div>
        </div>
    </div>

    <!-- Modal Withdrawal Details -->
    <div id="viewWithdrawalRequest" class="modal fade viewWithdrawalModal" tabindex="-1" data-width="600"
         style="display: none;">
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
                <button type="button" data-dismiss="modal" id="setWithdrawal" class="btn btn-primary withdrawalMakePaid"
                        data-withdrawal-id="">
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
            <button type="button" class="btn btn-success rejectSubmit">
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
            $('.withdrawalView').on('click', function (e) {
                e.preventDefault();
                var withdrawal_id = $(this).attr('data-withdrawal-id');
                $.get(site_url + site_prefix + '/withdrawal/transaction/details/' + withdrawal_id, function (data) {

                    $('#viewWithdrawalRequest').find('.withdrawalDetails').html(data);
                    $('#viewWithdrawalRequest').find('.withdrawal_tran_id').val(withdrawal_id);
                    $('#setWithdrawal').attr('data-withdrawal-id', withdrawal_id);

                    $('#viewWithdrawalRequest').modal();
                }, 'html')
            });

            // Withdrawal Accept
            $('#viewWithdrawalRequest').find('.acceptRequestBtn').on('click', function (e) {
                e.preventDefault();
                var withdrawal_id = $('#viewWithdrawalRequest').find('.withdrawal_tran_id').val()

                $.get(site_url + site_prefix + '/withdrawal/transaction/update-status/id-' + withdrawal_id + '/status-in_transit',
                    function (data) {
                        //alert(data.message)
                        location.reload();
                    }, 'json')
            });

            // Withdrawal Accept
            $('.withdrawalAccept').on('click', function (e) {
                e.preventDefault();
                var withdrawal_id = $(this).attr('data-withdrawal-id');
                bootbox.dialog({
                    message: "Are you sure you want to Accept Withdrawal request ?",
                    title: "<i class='glyphicon glyphicon-eye-open'></i> Accept !",
                    buttons: {
                        danger: {
                            label: "No!",
                            className: "btn-danger btn-squared",
                            callback: function () {
                                $('.bootbox').modal('hide');
                            }
                        },
                        success: {
                            label: "Yes!",
                            className: "btn-success btn-squared",
                            callback: function () {
                                $.ajax({
                                    type: 'GET',
                                    url: site_url + site_prefix + '/withdrawal/transaction/update-status/id-' + withdrawal_id + '/status-in_transit',
                                }).done(function (response) {
                                    bootbox.alert(response,
                                        function () {
                                            location.reload(true);
                                        }
                                    );

                                }).fail(function (response) {
                                    bootbox.alert(response);
                                })
                            }
                        }
                    }
                })

            });

            // Withdrawal Reject
            $('#viewWithdrawalRequest').find('.rejectRequestBtn').on('click', function (e) {
                e.preventDefault();
                var withdrawal_id = $('#viewWithdrawalRequest').find('.withdrawal_tran_id').val();
                $('#viewWithdrawalRejectModal').find('.withdrawal_tran_id').val(withdrawal_id);
                $('#viewWithdrawalRejectModal').modal();

            });
            $('#viewWithdrawalRejectModal').find('.rejectSubmit').on('click', function (e) {
                e.preventDefault();
                var withdrawal_id = $('#viewWithdrawalRejectModal').find('.withdrawal_tran_id').val();
                var reject_description = $('#viewWithdrawalRejectModal').find('.reject_description').val();
                $.post(site_url + site_prefix + '/withdrawal/transaction/reject',
                    {tran_id: withdrawal_id, reject_description: reject_description}, function (data) {

                        if (data.status == 'fail') {
                            $.each(data.errormessage, function (key, value) {
                                alert(key + ": " + value);
                            });
                        } else {
                            $('#viewWithdrawalRejectModal').modal('hide');
                            location.reload(true);
                        }

                    }, 'json')
            });


            // Withdrawal Make Payment
            $('.withdrawalMakePaid').on('click', function (e) {
                e.preventDefault();
                var withdrawal_id = $(this).attr('data-withdrawal-id');
                bootbox.dialog({
                    message: "Are you sure you want to Make Payment ?",
                    title: "<i class='glyphicon glyphicon-eye-open'></i> Make Payment !",
                    buttons: {
                        danger: {
                            label: "No!",
                            className: "btn-danger btn-squared",
                            callback: function () {
                                $('.bootbox').modal('hide');
                            }
                        },
                        success: {
                            label: "Yes!",
                            className: "btn-success btn-squared",
                            callback: function () {
                                $.ajax({
                                    type: 'GET',
                                    url: site_url + site_prefix + '/withdrawal/transaction/update-status/id-' + withdrawal_id + '/status-paid',
                                }).done(function (response) {
                                    bootbox.alert(response,
                                        function () {
                                            location.reload(true);
                                        }
                                    );

                                }).fail(function (response) {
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
                if (value == "active") {
                    bootbox.dialog({
                        message: "Are you sure you want to Active this user ?",
                        title: "<i class='glyphicon glyphicon-eye-open'></i> Active !",
                        buttons: {
                            danger: {
                                label: "No!",
                                className: "btn-danger btn-squared",
                                callback: function () {
                                    $('.bootbox').modal('hide');
                                }
                            },
                            success: {
                                label: "Yes!",
                                className: "btn-success btn-squared",
                                callback: function () {
                                    $.ajax({
                                        type: 'GET',
                                        url: site_url + site_prefix + '/change/user/status/' + id + '/' + value,
                                    }).done(function (response) {
                                        bootbox.alert(response,
                                            function () {
                                                location.reload(true);
                                            }
                                        );

                                    }).fail(function (response) {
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
                                callback: function () {
                                    $('.bootbox').modal('hide');
                                }
                            },
                            success: {
                                label: "Yes!",
                                className: "btn-success btn-squared",
                                callback: function () {
                                    $.ajax({
                                        type: 'GET',
                                        url: site_url + site_prefix + '/change/user/status/' + id + '/' + value,
                                    }).done(function (response) {
                                        bootbox.alert(response,
                                            function () {
                                                location.reload(true);
                                            }
                                        );
                                    }).fail(function (response) {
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
                            callback: function () {
                                $('.bootbox').modal('hide');
                            }
                        },
                        success: {
                            label: "Yes!",
                            className: "btn-success btn-squared",
                            callback: function () {
                                $.ajax({
                                    type: 'GET',
                                    url: site_url + site_prefix + '/user/profile/remove/' + id,
                                }).done(function (response) {
                                    bootbox.alert(response,
                                        function () {
                                            location.reload(true);
                                        }
                                    );

                                }).fail(function (response) {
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

@extends('layout.master')
@section('content')
    @inject('ACL', 'App\Repositories\RolePermissionForBlade')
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


    <div class="panel panel-default">
        <div class="panel-heading">
            <i class="clip-users-2"></i>
            Masjid Search
            <div class="panel-tools">
                <a class="btn btn-xs btn-link panel-collapse collapses" data-toggle="tooltip" data-placement="top"
                   title="Show / Hide" href="#">
                </a>
                <a class="btn btn-xs btn-link panel-close red-tooltip" data-toggle="tooltip" data-placement="top"
                   title="Close" href="#">
                    <i class="fa fa-times"></i>
                </a>
            </div>
        </div>
        <div class="panel-body">
            <div class="row">
                <form method="get" action="{{url($prefix.'/masjid/registration/list')}}">
                    <div class="col-md-3">
                        <div class="form-group ">
                            <label for="form-field-select-33">
                                Surveyor
                            </label>
                            <select id="form-field-select-33" class="form-control search-select" name="surveyor">
                                @if(isset($all_surveyor) && !empty($all_surveyor) && count($all_surveyor)>0)
                                    <option value="">ALL</option>
                                    @foreach($all_surveyor as $key =>$surveyor)
                                        <option {{isset($_REQUEST['surveyor']) && ($_REQUEST['surveyor']==$surveyor->id)?'selected':''}} value="{{$surveyor->id}}">{{$surveyor->name}}
                                            -{{$surveyor->mobile_number}}</option>
                                    @endforeach
                                @endif
                            </select>

                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group ">
                            <label for="form-field-23">
                                Districts
                            </label>
                            {{--<select id="form-field-select-33" class="district_change form-control search-select"
                                    name="district">
                                @if(isset($all_districts) && !empty($all_districts) && count($all_districts)>0)
                                    <option value="">ALL</option>
                                    @foreach($all_districts as $key =>$district)
                                        <option {{isset($_REQUEST['district']) && ($_REQUEST['district']==$district->id)?'selected':''}} value="{{$district->id}}">{{$district->district_bn_name}}
                                            -{{$district->district_code}}</option>
                                    @endforeach
                                @endif
                            </select> --}}

                            <select id="form-field-select-34" class="district_change form-control district_list"
                                                name="district">
                                <option value="0">জেলা </option>
                                @if(isset($all_districts) && !empty($all_districts) && count($all_districts)>0)
                                    @foreach($all_districts as $key =>$districts)
                                        <option data-code="{{$districts->district_code}}"  value="{{$districts->id}}">{{$districts->district_bn_name}}
                                            -{{$districts->district_code}}</option>
                                    @endforeach
                                @endif

                            </select>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form-group ">
                            <label for="form-field-23">
                                Upazila
                            </label>

                           {{--<select name="upazila" class="form-control upazila_list">
                                @if(isset($all_upazilas) && !empty($all_upazilas) && count($all_upazilas)>0)
                                    <option value="">Select Upazila</option>
                                    @foreach($all_upazilas as $key =>$upazila)
                                        <option {{isset($_REQUEST['upazila']) && ($_REQUEST['upazila']==$upazila->id)?'selected':''}} value="{{$upazila->id}}">{{$upazila->upazila_bn_name}}
                                            -{{$upazila->upazila_code}}</option>
                                    @endforeach
                                @else
                                    <option value="">No Data selected</option>
                                @endif

                            </select>--}}

                            <select id="form-field-select-35" class="upazila_change form-control  upazila_list"
                                                name="upazila">
                                <option value="0">উপজেলা </option>
                            </select>


                        </div>
                    </div>
                    <div class="col-md-1" style="margin-top:22px;">
                        <div class="form-group">
                            <input type="submit" class="btn btn-primary" data-toggle1="tooltip" title="View Report"
                                   value="View">
                        </div>
                    </div>

                </form>
                @if(isset($all_masjid_list)&& count($all_masjid_list)>0)
                    @php
                        $response_data = \Request::getQueryString();
                    @endphp
                    <div class="col-md-2" style="margin-top:22px;">
                        <a href="{{url($prefix.'/masjid-reports/list/excel-download?'.$response_data)}}"
                           class="btn btn-green tooltips" data-toggle1="tooltip" title=""
                           style="margin-left:10px;" data-original-title="Excel Download"><i class="clip-file-excel"
                                                                                             aria-hidden="true"></i>
                        </a>
                    </div>
                @endif
            </div>

        </div>
    </div>

    <div class="row ">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-external-link-square"></i>
                    Masjid List
                    <div class="panel-tools">
                        <a class="btn btn-xs btn-link panel-collapse collapses" href="#">
                        </a>
                        <a class="btn btn-xs btn-link panel-close" href="#">
                            <i class="fa fa-times"></i>
                        </a>
                    </div>
                </div>
                <div class="panel-body">
                    <span class="alert alert-info pull-right"
                          style="padding: 5px;"><b>Total :{{isset($totalRecord)?$totalRecord:0}}</b></span>
                    <table class="table table-hover table-bordered" style="font-size: 12px !important;">
                        <thead class="thead-dark">
                        <tr>
                            <th class="hidden-xs">Sl</th>
                            <th class="hidden-xs">Reg No.</th>
                            <th class="hidden-xs">Name</th>
                            <th class="hidden-xs">District</th>
                            <th class="hidden-xs">Upazila</th>
                            <th class="hidden-xs">ReporterName</th>
                            <th class="hidden-xs">Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @if(isset($all_masjid_list) && count($all_masjid_list)>0)
                            <?php $page = isset($_GET['page']) ? ($_GET['page'] - 1) : 0;?>
                            @foreach($all_masjid_list as $key => $masjid)
                                <tr>
                                    <td>{{ ($key+1+($perPage*$page)) }}</td>
                                    <td>{{ isset($masjid->masjid_registration_no)?$masjid->masjid_registration_no:'' }}</td>
                                    <td>{{ isset($masjid->masjid_name)?$masjid->masjid_name:'' }}</td>
                                    <td>{{ isset($masjid->masjid_district_name)?$masjid->masjid_district_name:'' }}</td>
                                    <td>{{ isset($masjid->masjid_upazila_name)?$masjid->masjid_upazila_name:'' }}</td>
                                    <td>{{ isset($masjid->profile_creator_name)?$masjid->profile_creator_name:'' }}</td>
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
                                                @if(\Auth::check() && (\Auth::user()->user_type=='admin' || (isset($masjid->profile_created_by)&&($masjid->profile_created_by==\Auth::user()->id))))
                                                    <li>
                                                        <a href="{{url($prefix.'/masjid/survey/questions',base64_encode($masjid->id))}}"
                                                           target="_blank"><i class="fa fa-pencil "></i> Edit</a></li>
                                                    @if(\Auth::check() && (\Auth::user()->user_type=='admin'))
                                                        <li><a data-masjid-id="{{$masjid->id}}" class="masjid_delete"><i
                                                                        class="fa  fa-trash-o"></i> Delete</a></li>
                                                        <li class="divider"></li>
                                                    @endif
                                                @endif
                                                <li>
                                                    <!-- <a href="{{url($prefix.'/masjid/details/information/'.base64_encode($masjid->id))}}" target="_blank"> <i class="clip-file-check"></i> View Details</a> -->
                                                    <a href="{{url($prefix.'/single/masjid/details/pdf/'.base64_encode($masjid->id))}}" target="_blank"> <i class="clip-file-check"></i> View Details</a>
                                                </li>
                                            </ul>
                                        </div>

                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="7">No data available</td>
                            </tr>
                        @endif

                        </tbody>
                    </table>
                    {!! isset($pagination)&&!empty($pagination)?$pagination:'' !!}
                </div>
            </div>

            <!-- END Categoreis -->
        </div>
    </div>

@endsection
@section('JScript')
    <script>
        $(function () {
            var site_url = $('.site_url').val();
            var site_prefix = $('.site_prefix').val();

            // Masjid delete
            $('.masjid_delete').on('click', function (e) {
                e.preventDefault();
                var id = $(this).data('masjid-id');
                bootbox.dialog({
                    message: "Are you sure you want to delete this Masjid Info ?",
                    title: "<i class='glyphicon glyphicon-trash'></i> Delete !",
                    buttons: {
                        success: {
                            label: "No",
                            className: "btn-success btn-squared",
                            callback: function () {
                                $('.bootbox').modal('hide');
                            }
                        },
                        danger: {
                            label: "Delete!",
                            className: "btn-danger btn-squared",
                            callback: function () {
                                $.ajax({
                                    type: 'GET',
                                    url: site_url + site_prefix + '/masjid/delete/' + id,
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

                        let str = district_code;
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

                        let str = upazila_code;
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


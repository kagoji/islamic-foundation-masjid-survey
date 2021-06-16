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
    <div class="row ">
        <div class="col-md-12">
            <ul id="myTab" class="nav nav-tabs tab-bricky">
                <li class="active">
                    <a>
                        <i class="green clip-puzzle-2"></i> SetUp Business Hour
                    </a>
                </li>

            </ul>
            <div class="tab-content">
                <div class="tab-pane active" id="add_push">
                    <div class="row">

                        <div class="col-md-6">
                            <form method="post" action="" class="businessHourForm">
                                <input type="hidden" name="_token" value="{{csrf_token()}}">
                                <div class="form-group">
                                    <label for="form-field-23">Day Plan *</label>
                                    <select class="form-control working_day_plan" name="working_day_plan">
                                        <option value="0">Continual day</option>
                                        <option value="1">Random day</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="form-field-23">Start partner *</label>
                                    <select class="form-control service_item_partner_id" name="service_item_partner_id">
                                        <option value="">Select Partner</option>
                                        @foreach($partners as $key => $val)
                                            <option value="{{ $val['id'] }}">{{$val['partner_name']}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group week_days_select_total">
                                    <label for="form-field-23">Days In a Week *</label>
                                    <div class="col-xs-12 form-group days_in_a_week_div">
                                        <button type="button" class="btn btn-sm btn-primary days_in_a_week_btn" style="margin-left: -16px !important;" week_data="1">
                                             <span class="badge badge-light">1</span>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-primary days_in_a_week_btn"  week_data="2">
                                            <span class="badge badge-light">2</span>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-primary days_in_a_week_btn" week_data="3">
                                            <span class="badge badge-light">3</span>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-primary days_in_a_week_btn" week_data="4">
                                            <span class="badge badge-light">4</span>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-primary days_in_a_week_btn" week_data="5">
                                            <span class="badge badge-light">5</span>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-primary days_in_a_week_btn" week_data="6">
                                            <span class="badge badge-light">6</span>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-primary days_in_a_week_btn" week_data="7">
                                            <span class="badge badge-light">7</span>
                                        </button>
                                        <input type="hidden" name="days_in_a_week" class="days_in_a_week">
                                    </div>
                                </div>
                                <div class="form-group week_days_select hide">
                                    <label for="form-field-23">Select Work days *</label>
                                    <div class="col-xs-12 form-group day_in_a_week_div">
                                        @foreach($weekdays as $key => $val)
                                            <button type="button" class="btn btn-sm btn-primary day_in_a_week_btn" @if($key == 1) style="margin-left: -16px !important;" @endif week_data="{{$key}}">
                                                <span class="badge badge-light">{{ $val }}</span>
                                            </button>
                                        @endforeach
                                        <input type="hidden" name="day_in_a_week" class="day_in_a_week">
                                    </div>
                                </div>
                                <div class="form-group working_hours_div">
                                    <label for="form-field-23">Working Hours *</label>
                                    <div class="input-group">
                                        <select class="form-control work_hour" name="work_hour">
                                            @for($i = 0; $i < 24; $i++)
                                                <option value="{{sprintf("%02s", $i)}}">{{sprintf("%02s", $i)}}</option>
                                            @endfor
                                        </select>
                                        <span class="input-group-addon">:</span>
                                        <select class="form-control work_minute" name="work_minute">
                                            @for($i = 0; $i < 60; $i++)
                                                <option value="{{sprintf("%02s", $i)}}">{{sprintf("%02s", $i)}}</option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group starting_day_div">
                                    <label for="form-field-23">Start Day *</label>
                                    <select class="form-control starting_day" name="starting_day">
                                        <option value="">Select Day</option>
                                        @foreach($weekdays as $key => $val)
                                            <option value="{{ $key }}">{{$val}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="form-field-23">Start Time *</label>
                                    <div class="input-group">
                                        <select class="form-control start_hour" name="start_hour">
                                            @for($i = 0; $i < 24; $i++)
                                                <option value="{{sprintf("%02s", $i)}}">{{sprintf("%02s", $i)}}</option>
                                            @endfor
                                        </select>
                                        <span class="input-group-addon">:</span>
                                        <select class="form-control start_minute" name="start_minute">
                                            @for($i = 0; $i < 60; $i++)
                                                <option value="{{sprintf("%02s", $i)}}">{{sprintf("%02s", $i)}}</option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group end_time_div hide">
                                    <label for="form-field-23">End Time *</label>
                                    <div class="input-group">
                                        <select class="form-control end_hour_select_day" name="end_hour_select_day">
                                            @for($i = 0; $i < 24; $i++)
                                                <option value="{{sprintf("%02s", $i)}}">{{sprintf("%02s", $i)}}</option>
                                            @endfor
                                        </select>
                                        <span class="input-group-addon">:</span>
                                        <select class="form-control end_minute_select_day" name="end_minute_select_day">
                                            @for($i = 0; $i < 60; $i++)
                                                <option value="{{sprintf("%02s", $i)}}">{{sprintf("%02s", $i)}}</option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <input type="reset" class="btn btn-danger" value="Reset">
                                    <input type="submit" class="btn btn-primary saveAdminPartnerSchedule" value="Save">
                                </div>
                            </form>
                        </div>

                        <div class="col-md-6">

                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <i class="fa fa-external-link-square"></i>
                                    Partner Schedule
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
                                        <table class="table table-hover table-bordered table-striped nopadding schedule_details">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">Day</th>
                                                    <th class="text-center">Business Hour Start</th>
                                                    <th class="text-center">Business Hour End</th>
                                                    <th class="text-center">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="text-center">
                                                    <td colspan="4">No Data available</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- start: Form to create business hour -->
    <div id="responsive" class="modal fade bznsDtlModal" tabindex="-1" data-width="600" style="display: none;">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                <i class="clip-close-3"></i>
            </button>
            <h4 class="modal-title">Edit Business Hour Details</h4>
        </div>
        <div class="modal-body">
            <form method="post" action="" class="businessDtlsHourForm">
                <input type="hidden" name="_token" value="{{csrf_token()}}">
                <input type="hidden" name="dtl_id" class="dtl_id">
                <input type="hidden" name="busns_hr_id" class="busns_hr_id">
                <div class="form-group">
                    <label for="form-field-23">Start Day *</label>
                    <select class="form-control starting_day" name="starting_day">
                        <option value="">Working Day</option>
                        @foreach($weekdays as $key => $val)
                            <option value="{{ $key }}">{{$val}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="form-field-23">Start Time *</label>
                    <div class="input-group">
                        <select class="form-control start_hour" name="start_hour">
                            @for($i = 0; $i < 24; $i++)
                                <option value="{{sprintf("%02s", $i)}}">{{sprintf("%02s", $i)}}</option>
                            @endfor
                        </select>
                        <span class="input-group-addon">:</span>
                        <select class="form-control start_minute" name="start_minute">
                            @for($i = 0; $i < 60; $i++)
                                <option value="{{sprintf("%02s", $i)}}">{{sprintf("%02s", $i)}}</option>
                            @endfor
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label for="form-field-23">End Time *</label>
                    <div class="input-group">
                        <select class="form-control end_hour" name="end_hour">
                            @for($i = 0; $i < 24; $i++)
                                <option value="{{sprintf("%02s", $i)}}">{{sprintf("%02s", $i)}}</option>
                            @endfor
                        </select>
                        <span class="input-group-addon">:</span>
                        <select class="form-control end_minute" name="end_minute">
                            @for($i = 0; $i < 60; $i++)
                                <option value="{{sprintf("%02s", $i)}}">{{sprintf("%02s", $i)}}</option>
                            @endfor
                        </select>
                    </div>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" data-dismiss="modal" class="btn btn-light-grey ">
                Close
            </button>
            <button type="button" class="btn btn-blue saveAdminBznsDtlBtn">
                Save Service
            </button>
        </div>
    </div>
@endsection
@section('JScript')
    <script>

    </script>
@endsection

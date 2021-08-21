@extends('layout.master')
@section('content')

    <link rel="stylesheet" href="{{ asset('assets/css/chartCustom.css') }}" type="text/css"/>

    <!--SHOW ERROR MESSAGE DIV-->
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
                <form method="get" action="{{url($prefix.'/masjid/question/survey-reports')}}">

                    <div class="col-md-12">

                        <div class="panel panel-default">

                                <div class="panel-body " >

                                    <table class="table table-hover table-bordered digit-group" data-group-name="digits"
                                        data-autosubmit="false" autocomplete="off">
                                        <thead>
                                    <!-- <tr>
                                            <th colspan="2">বিভাগ কোড</th>
                                            <th colspan="2">জেলা কোড</th>
                                            <th colspan="3">উপজেলা কোড</th>
                                            <th colspan="4">ইউনিয়ন কোড</th>
                                        </tr>
                                    -->
                                        <tr>
                                            <th colspan="2">
                                                <select id="form-field-select-33" class="division_change form-control search-select"
                                                name="division">
                                                <option value="0">বিভাগ </option>
                                                    @if(isset($all_divisions) && !empty($all_divisions) && count($all_divisions)>0)
                                                        @foreach($all_divisions as $key =>$divisions)
                                                            <option data-code="{{$divisions->division_code}}"  value="{{$divisions->id}}">{{$divisions->division_bn_name}}
                                                                -{{$divisions->division_code}}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </th>
                                            <th colspan="2">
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
                                            </th>
                                            <th colspan="2">
                                                <select id="form-field-select-35" class="upazila_change form-control  upazila_list"
                                                name="upazila">
                                                    <option value="0">উপজেলা </option>
                                                </select>
                                            </th>
                                            <th colspan="2">
                                                <select id="form-field-select-36" class="union_change form-control union_list"
                                                name="union">
                                                    <option value="0">ইউনিয়ন </option>
                                                </select>
                                            </th>
                                        </tr>
                                        </thead>
                                    </table>
                                    <div class="form-group has-feedback col-md-5">
                                        <label for="form-field-select-4">
                                            <strong>Select Option : </strong>
                                        </label>
                                        <div class="selectWrap">
                                            <select multiple id="form-field-select-4" class="form-control search-select" name="search_question_id[]" required>
                                                <option {{(isset($_GET['search_question_id']) && ($_GET['search_question_id']==0)) ? 'selected' : ''}} value="0">
                                                    Please Select A Question
                                                </option>

                                                @if(!empty($question_list) && count($question_list) > 0)
                                                    @foreach($question_list as $key => $list)
                                                        @if( $list->survey_questions_title!='মসজিদের নাম')
                                                            <option {{(isset($_GET['search_question_id']) && ($_GET['search_question_id'] == $list->id)) ? 'selected' : ''}} value="{{$list->id}}">{{$list->survey_questions_title}}</option>
                                                        @endif
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="" style="margin-top:25px;">
                                    <div class="form-group text-center">
                                        <input type="submit" class="btn btn-primary btn-squared btnSubmit"
                                               value="Search">
                                    </div>
                                </div>
                            </div>

                        </div>


                </form>


            </div>
        </div>
    </div>
    @if(isset($all_masjid_list))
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
                    @if(isset($all_masjid_list)&& count($all_masjid_list)>0)
                        @php
                            $response_data = \Request::getQueryString();
                        @endphp
                        <div class="col-md-2 pull-right" >
                            <a href="{{url($prefix.'/masjid-question-answer-reports/list/excel-download?'.$response_data)}}"
                            class="btn btn-green tooltips" data-toggle1="tooltip" title=""
                            style="margin-left:10px;" data-original-title="Excel Download"><i class="clip-file-excel"
                                                                                                aria-hidden="true"></i>
                            </a>
                        </div>
                    @endif
                    <span class="alert alert-info pull-right"
                          style="padding: 5px;"><b>Total :{{isset($all_masjid_list)?count($all_masjid_list):0}}</b></span>
                    <table class="table table-hover table-bordered" style="font-size: 12px !important;">
                        <thead class="thead-dark">
                        <tr>
                            <th class="hidden-xs">Sl</th>
                            @if(isset($all_masjid_list) && count($all_masjid_list)>0)
                                @foreach($all_masjid_list as $key => $masjid)
                                    @foreach($masjid as $op_key => $option)
                                        @if($key==0)
                                            <th>{{$op_key}}</th>
                                        @endif
                                    @endforeach
                                @endforeach
                            @else
                                <th class="hidden-xs">Reg No.</th>
                                <th class="hidden-xs">Name</th>
                                <th class="hidden-xs">District</th>
                                <th class="hidden-xs">Upazila</th>
                                <th class="hidden-xs">ReporterName</th>
                            @endif
                        </tr>

                        </thead>
                        <tbody>
                        @if(isset($all_masjid_list) && count($all_masjid_list)>0)

                            @foreach($all_masjid_list as $key => $masjid)
                                <tr>
                                    <td>{{$key}}</td>
                                    @foreach($masjid as $op_key => $option)

                                            <th>{{$option}}</th>

                                    @endforeach
                                <tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="6">No data available</td>
                            </tr>
                        @endif

                        </tbody>
                    </table>
                </div>
            </div>

            <!-- END Categoreis -->
        </div>
    </div>
    @endif

@endsection
@section('JScript')
    <script>

        $(function () {
            var site_url = $('.site_url').val();
            var site_prefix = $('.site_prefix').val();

            /*GetDistrict By Division*/
            $('.division_change').on('change', function (e) {
                e.preventDefault();
                var optionSelected = $(this).find("option:selected");
                var division_id = optionSelected.val();
                var division_code = optionSelected.data('code');

                console.log('Div ID '+division_id);
                console.log('Div CODE'+division_code);
                if (division_id != "0") {
                    $.ajax({
                        type: 'GET',
                        url: site_url + site_prefix + '/get-district/by-division-'+division_id,
                    }).done(function (response) {

                        let str = division_code;
                        var digits = str.split("");
                        $('#digit-1').val(digits[0]);
                        $('#digit-2').val(digits[1]);

                        $('.district_list').html(response)
                    }).fail(function (response) {

                    })
                }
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

            /*GetUnion by Upazila*/
            $('.union_change').on('change', function (e) {
                e.preventDefault();
                var optionSelected = $(this).find("option:selected");
                var union_id = optionSelected.val();
                var union_code = optionSelected.data('code');

                console.log('Uni ID '+union_id);
                console.log('Uni CODE'+union_code);
                if (union_id != "0") {

                    let str = union_code;
                    var digits = str.split("");
                    $('#digit-7').val(digits[0]);
                    $('#digit-8').val(digits[1]);

                }
            });

        })

        $(document).ready(function () {
            $('[data-toggle="tooltip"]').tooltip();
        });

    </script>


    <script>
        $(document).ready(function () {
            $('.graphTabItem').click(function () {
                $('.graphTabItem').removeClass('active');
                $(this).addClass('active');
            });
        });
    </script>
@endsection

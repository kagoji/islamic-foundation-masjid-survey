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

                    <div class="col-md-5">
                        <div class="form-group has-feedback ">
                            <label for="search_from">
                                <strong>Search by Question : </strong>
                            </label>
                            <div class="selectWrap">
                                <select class="form-control search-select"
                                        name="search_question_id">
                                    <option {{(isset($_GET['search_question_id']) && ($_GET['search_question_id']==0)) ? 'selected' : ''}} value="0">
                                        Please Select A Question
                                    </option>

                                    @if(!empty($question_list) && count($question_list) > 0)
                                        @foreach($question_list as $key => $list)
                                            <option {{(isset($_GET['search_question_id']) && ($_GET['search_question_id'] == $list->id)) ? 'selected' : ''}} value="{{$list->id}}">{{$list->survey_questions_title}}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2" style="margin-top:25px;">
                        <div class="form-group">
                            <input type="submit" class="btn btn-primary btn-squared btnSubmit"
                                   value="Search">
                        </div>
                    </div>
                </form>
                @if(isset($all_masjid_list)&& count($all_masjid_list)>0)
                    @php
                        $response_data = \Request::getQueryString();
                    @endphp
                    <div class="col-md-2" style="margin-top:22px;">
                        <a href="{{url($prefix.'/masjid-question-answer-reports/list/excel-download?'.$response_data)}}"
                           class="btn btn-green tooltips" data-toggle1="tooltip" title=""
                           style="margin-left:10px;" data-original-title="Excel Download"><i class="clip-file-excel"
                                                                                             aria-hidden="true"></i>
                        </a>
                    </div>
                @endif

            </div>
        </div>
    </div>
    @if(isset($all_masjid_list) && count($all_masjid_list)>0)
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
                            <th class="hidden-xs">{{isset($all_masjid_list[0]->answer_question_title)&&!empty($all_masjid_list[0]->answer_question_title)?$all_masjid_list[0]->answer_question_title:'FieldName'}}</th>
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
                                    <td>{{ isset($masjid->survey_question_answer)?$masjid->survey_question_answer:'' }}</td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="6">No data available</td>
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
    @endif

@endsection
@section('JScript')
    <script>

        $(function () {
            var site_url = $('.site_url').val();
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
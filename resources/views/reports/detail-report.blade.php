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


    <div class="campBody">
        <div class="campTabBody">
            <div class="container">
                <div class="row m-35 pc-40">
                    <div class="col-sm-6 col-xs-12 p-35 pc-40">
                        <div class="tabbable">
                            <div class="panel-body">
                                <form method="get" action="{{url($prefix.'/masjid/survey-reports')}}">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <div class="form-group has-feedback ">
                                                <label for="search_from">
                                                    <strong>Search by Campaign : </strong>
                                                </label>
                                                <div class="selectWrap">
                                                    <select class="form-control search-select"
                                                            name="search_question_id">
                                                        <option {{(isset($_GET['search_question_id']) && ($_GET['search_question_id']==0)) ? 'selected' : ''}} value="0">
                                                            ALL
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
                                        <div class="col-md-4" style="margin-top:25px;">
                                            <div class="form-group">
                                                <input type="submit" class="btn btn-primary btn-squared btnSubmit"
                                                       value="Search">
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xs-12 p-35 pc-40">
                        <div class="panel-body campainTab">
                            <div class="form-group">
                                <label for="search_from">
                                    <strong> &nbsp; </strong>
                                </label>
                                @if(!empty($_GET['search_campaign_id']))
                                    <ul class="nav nav-tabs">
                                        <li role="presentation" class="active">
                                            <a href="{{url('question/campaign/participate/countdown')}}">
                                                <span data-toggle="tooltip" title="Overall report of the survey.">General</span>
                                            </a>
                                        </li>
                                        <li role="presentation"><a
                                                    href="{{url('corelation/report?search_campaign_id='.(isset($_GET['search_campaign_id']) ? $_GET['search_campaign_id'] : ''))}}">
                                                <span data-toggle="tooltip" title="Several analytical reports.">Analytical</span>
                                            </a></li>
                                    </ul>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- Tab panes -->
        <div class="tab-content surveyResultTabContent">
            <div role="tabpanel" class="tab-pane generalTabContent active" id="General">
                <div class="tabBodyWrap">


                    <div class="surveyResultBody">
                        <div class="container">
                            <div class="row pc-40">
                                <div class="col-xs-12 pc-40">
                                    <h2 class="Title">{{isset($target_info->campaign_title)? $target_info->campaign_title : ''}} </h1>
                                        <h3 class="secTitle">Survey Results </h3>
                                </div>
                            </div>
                            <div class="row m-35 pc-40">
                                <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
                                    <div class="row">
                                        <div class="col-md-6 col-sm-12 col-xs-12">
                                            <div class="singleBox bgGray br20 p20">
                                                <h1 class="singleBoxTitle">{{isset($response_rate)? $response_rate : 0}}
                                                    %</h1>
                                                <!-- <h5 class="singleBoxSubTitle">Response Rate</h5> -->
                                                <h5 class="singleBoxSubTitle">Completation Status</h5>
                                                <div class="icon">
                                                    <img src="{{asset('assets/images/sustainability.png')}}" alt="icon"
                                                         class="img-responsive">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-sm-12 col-xs-12">
                                            <div class="singleBox bgGray br20 p20">
                                                <h1 class="singleBoxTitle">{{isset($total_participate)? $total_participate : ''}}</h1>
                                                <h5 class="singleBoxSubTitle">Number of Participant</h5>
                                                <div class="icon">
                                                    <img src="{{asset('assets/images/Paticipatation.png')}}" alt="icon"
                                                         class="img-responsive">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
                                    <div class="singleBox bgGray br20 SurveyorCountBoxContent">
                                        <div class="SurveyorCountBox">
                                            <h3 class="SurveyorTitle text-center">{{isset($total_assign_surveyer)? $total_assign_surveyer : ''}}</h3>
                                            <p class="SurveyorType text-center">Assigned Surveyor</p>
                                        </div>
                                        <div class="SurveyorCountBox">
                                            <h3 class="SurveyorTitle text-center">{{isset($total_participate)? $total_participate : ''}}</h3>
                                            <p class="SurveyorType text-center">Individual User</p>
                                        </div>
                                        <div class="SurveyorCountBox">
                                            <h3 class="SurveyorTitle text-center">{{isset($total_anonymous_participate)? $total_anonymous_participate : ''}}</h3>
                                            <p class="SurveyorType text-center">Anonymous User</p>
                                        </div>
                                        <div class="SurveyorCountBox">
                                            <h3 class="SurveyorTitle text-center">{{isset($total_hidden_participate)? $total_hidden_participate : ''}}</h3>
                                            <p class="SurveyorType text-center">Hidden User</p>
                                        </div>
                                        <div class="SurveyorCountBox active">
                                            <h3 class="SurveyorTitle text-center">{{isset($total_num_of_surveyer)? $total_num_of_surveyer : ''}}</h3>
                                            <p class="SurveyorType text-center">Total Surveyor</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row m-35 pc-40">
                                <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
                                    <div class="row">
                                        <div class="col-md-3 col-sm-6 col-xs-12">
                                            <div class="singleBox bgGray br20 SurveyorCountBoxContent">
                                                <div class="SurveyorCountBox">
                                                    <h3 class="SurveyorTitle text-center">{{isset($ago)? $ago : ''}}</h3>
                                                    <p class="SurveyorType text-center">Days ago <br> Survey Started</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-sm-6 col-xs-12">
                                            <div class="singleBox bgGray br20 SurveyorCountBoxContent">
                                                <div class="SurveyorCountBox">
                                                    <h3 class="SurveyorTitle text-center">{{isset($left)? $left : ''}}</h3>
                                                    <p class="SurveyorType text-center">Days <br> Time Left</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-sm-6 col-xs-12">
                                            <div class="singleBox bgGray br20 SurveyorCountBoxContent">
                                                <div class="SurveyorCountBox text-center">
                                                    <h3 class="SurveyorTitle">{{isset($target_info->campaign_target_user)? $target_info->campaign_target_user : ''}}</h3>
                                                    <p class="SurveyorType">Target Number of Survey</p>
                                                </div>
                                            </div>
                                        </div>
                                    <!-- <div class="col-md-3 col-sm-6 col-xs-12">
												<div class="singleBox bgGray br20 SurveyorCountBoxContent">
													<div class="SurveyorCountBox">
														<h3 class="SurveyorTitle">{{isset($response_rate)? $response_rate : 0}}%</h3>
														<p class="SurveyorType">Completation <br> Status</p>
													</div>
												</div>
											</div> -->
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
                                    <div class="singleBox bgGray br20 SurveyorCountBoxContent">
                                        <div class="SurveyorCountBox reportDate">
                                            <h3 class="SurveyorTitle text-center">{{isset($report_date)? date("d M", strtotime($report_date)) : ''}}</h3>
                                            <p class="SurveyorType text-center">
                                                <small>{{isset($report_date)? date("Y", strtotime($report_date)) : ''}}</small>
                                                <br> Report Date
                                            </p>
                                        </div>
                                        <div class="SurveyorCountBox">
                                            <h3 class="SurveyorTitle text-center">{{isset($target_info->campaign_start_date)? date("d M", strtotime($target_info->campaign_start_date)) : ''}}</h3>
                                            <p class="SurveyorType text-center">
                                                <small>{{isset($target_info->campaign_end_date)? date("Y", strtotime($target_info->campaign_end_date)) : ''}}</small>
                                                <br> Survey Start Date
                                            </p>
                                        </div>
                                        <div class="SurveyorCountBox">
                                            <h3 class="SurveyorTitle text-center">{{isset($target_info->campaign_end_date)? date("d M", strtotime($target_info->campaign_end_date)) : ''}}</h3>
                                            <p class="SurveyorType text-center">
                                                <small>{{isset($target_info->campaign_end_date)? date("Y", strtotime($target_info->campaign_end_date)) : ''}}</small>
                                                <br> Survey End Date
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row m-35 pc-40">
                                <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
                                    <h3 class="secTitle">Survey Report: Masjid Registration Summary</h3>
                                </div>
                                <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
                                    <div class="graphTypeWrap">
                                        <h3 class="secTitle">Select Graph Type</h3>
                                        <div class="graphTabContent">
                                            <ul class="nav nav-tabs" role="tablist">
                                                <li role="presentation" class="active"><a href="#Pie"
                                                                                          aria-controls="Pie" role="tab"
                                                                                          data-toggle="tab">Pie</a></li>
                                                <li role="presentation"><a href="#Bar" aria-controls="Bar" role="tab"
                                                                           data-toggle="tab">Bar</a></li>
                                                <li role="presentation"><a href="#Line" aria-controls="Line" role="tab"
                                                                           data-toggle="tab">Line</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <script type="text/javascript" src="{{asset('/assets/js/loader.js')}}"></script>
                    <div class="chartMainBody">
                        <div class="container">
                            <div class="row">
                                <div class="col-xs-12 p-70">
                                    <div class="tab-content">
                                        <div role="tabpanel" class="tab-pane active" id="Pie">
                                            <div class="row mc-40">
                                            @if(!empty($summary_report))

                                                @foreach($summary_report as $key => $report)

                                                    <!-- ####piechart###### -->
                                                        <script type="text/javascript">
                                                            google.charts.load('current', {
                                                                'packages': ['corechart']
                                                            });
                                                            google.charts.setOnLoadCallback(drawChart_<?php echo $key+1; ?>);

                                                            function drawChart_<?php echo $key+1; ?>() {

                                                                var data = google.visualization.arrayToDataTable([
                                                                    ['Option', 'Answer'],
                                                                    @foreach($report['survey_questions_option_list'] as $node => $list)
                                                                    ['<?php echo $list['survey_questions_option']; ?>', <?php echo $list['question_option_count']; ?>],
                                                                    @endforeach
                                                                ]);

                                                                var options = {
                                                                    // title: '<?php echo $report['survey_questions_title']; ?>',
                                                                    pieHole: 0.5,
                                                                };

                                                                var chart = new google.visualization.PieChart(document.getElementById('piechart<?php echo $key+1; ?>'));

                                                                chart.draw(data, options);
                                                            }
                                                        </script>
                                                        <!-- ####end piechart###### -->
                                                        <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 pc-40 mb40">

                                                            <div class="row">

                                                                <div class="col-md-12">
                                                                    <div class="panel panel-default chartBody">
                                                                        <div class="panel-heading">
                                                                            <div class="qTitleWrap">
                                                                                <div class="qnumber">Q<?php echo $key+1; ?></div>
                                                                                <h3 class="qTitle">
                                                                                    {{$report['survey_questions_title']}}
                                                                                </h3>
                                                                            </div>
                                                                        </div>
                                                                        <div class="panel-body">
                                                                            <div id="piechart<?php echo $key+1; ?>" style="width: 100%; height: 350px; align-content: center;"></div>
                                                                            <table class="table table-striped table-bordered table-hover table-full-width">
                                                                                <thead>
                                                                                <tr>
                                                                                    <th class="hidden-xs">Sl</th>
                                                                                    <th>Option</th>
                                                                                    <th>Answered</th>
                                                                                    <th>Answer Percantage</th>
                                                                                </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                                @foreach($report['survey_questions_option_list'] as $node => $list)
                                                                                    <tr>
                                                                                        <td class="hidden-xs">1</td>
                                                                                        <td>{{isset($list['survey_questions_option'])? $list['survey_questions_option'] : ''}}</td>
                                                                                        <td>{{isset($list['question_option_count'])? $list['question_option_count'] : ''}}</td>
                                                                                        <td>
                                                                                            <div class="ansPercen">
                                                                                                <p style="width: {{isset($list['question_option_percent'])? $list['question_option_percent'] : '0'}}%;">&nbsp;</p> {{isset($list['question_option_percent'])? $list['question_option_percent'] : '0'}}%
                                                                                            </div>
                                                                                        </td>
                                                                                    </tr>
                                                                                @endforeach
                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                    </div>
                                                                    <!-- end: DYNAMIC TABLE PANEL -->
                                                                </div>
                                                            </div>

                                                        </div>
                                                    @endforeach

                                                @endif

                                            </div>
                                        </div>
                                        <div role="tabpanel" class="tab-pane" id="Bar">

                                            <div class="row m-35 mc-40">

                                            @if(!empty($summary_report))

                                                @foreach($summary_report as $key => $report)


                                                    <!-- ####columnbarchart###### -->

                                                        <script type="text/javascript">
                                                            google.charts.load('current', {
                                                                'packages': ['bar']
                                                            });
                                                            google.charts.setOnLoadCallback(drawStuff<?php echo $key+1; ?>);

                                                            function drawStuff<?php echo $key+1; ?>() {
                                                                var data = new google.visualization.arrayToDataTable([
                                                                    ['Option', 'Answer', {
                                                                        role: "style"
                                                                    }],
                                                                @php
                                                                    $color=['#b87333','#fc33ff','#ffa533']
                                                                @endphp
                                                                @foreach($report['survey_questions_option_list'] as $node => $list)
                                                                    ['<?php echo $list['survey_questions_option']; ?>', <?php echo $list['question_option_count']; ?>,'<?php echo $color[rand(0,2)];?>'],
                                                                    @endforeach

                                                                ]);


                                                                var options = {
                                                                    width: 450,
                                                                    height: 400,
                                                                    legend: {
                                                                        position: 'none'
                                                                    },
                                                                    chart: {
                                                                        // title: '<?php echo $report['survey_questions_title']; ?>'
                                                                    },
                                                                    axes: {
                                                                        x: {
                                                                            0: {
                                                                                side: 'bottom',
                                                                                label: 'Option'
                                                                            }
                                                                        }
                                                                    },
                                                                    bar: {
                                                                        groupWidth: "30%"
                                                                    }
                                                                };

                                                                var chart = new google.charts.Bar(document.getElementById('top_x_div<?php echo $key+1; ?>'));
                                                                chart.draw(data, google.charts.Bar.convertOptions(options));
                                                            };
                                                        </script>

                                                        <!-- ####end columnbarchart###### -->


                                                        <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 p-35 pc-40 mb40">

                                                            <div class="row">

                                                                <div class="col-md-12">
                                                                    <div class="panel panel-default chartBody">
                                                                        <div class="panel-heading">
                                                                            <div class="qTitleWrap">
                                                                                <div class="qnumber">Q<?php echo $key+1; ?></div>
                                                                                <h3 class="qTitle">
                                                                                    {{$report['survey_questions_title']}}
                                                                                </h3>
                                                                            </div>

                                                                        </div>
                                                                        <div class="panel-body">
                                                                            <div class="top_x_div_bar" id="top_x_div<?php echo $key+1; ?>" style="width: 100% !important; height: 400px; align-content: center;">barchart_values<?php echo $key+1; ?></div><br />

                                                                            <table class="table table-striped table-bordered table-hover table-full-width">
                                                                                <thead>
                                                                                <tr>
                                                                                    <th class="hidden-xs">Sl</th>
                                                                                    <th>Option</th>
                                                                                    <th>Answered</th>
                                                                                    <th>Answer Percantage</th>
                                                                                </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                                @foreach($report['survey_questions_option_list'] as $node => $list)
                                                                                    <tr>
                                                                                        <td class="hidden-xs">1</td>
                                                                                        <td>{{isset($list['survey_questions_option'])? $list['survey_questions_option'] : ''}}</td>
                                                                                        <td>{{isset($list['question_option_count'])? $list['question_option_count'] : ''}}</td>
                                                                                        <td>
                                                                                            <div class="ansPercen">
                                                                                                <p style="width: {{isset($list['question_option_percent'])? $list['question_option_percent'] : '0'}}%;">&nbsp;</p> {{isset($list['question_option_percent'])? $list['question_option_percent'] : '0'}}%
                                                                                            </div>
                                                                                        </td>
                                                                                    </tr>
                                                                                @endforeach
                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                    </div>
                                                                    <!-- end: DYNAMIC TABLE PANEL -->
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                @endif

                                            </div>
                                        </div>
                                        <div role="tabpanel" class="tab-pane" id="Line">

                                            <div class="row m-35 mc-40">


                                            @if(!empty($summary_report))

                                                @foreach($summary_report as $key => $report)

                                                    <!-- ####linechart###### -->
                                                        <script type="text/javascript">
                                                            google.charts.load('current', {
                                                                'packages': ['corechart']
                                                            });
                                                            google.charts.setOnLoadCallback(drawChart<?php echo $key; ?>);

                                                            function drawChart<?php echo $key; ?>() {
                                                                var data = google.visualization.arrayToDataTable([
                                                                    ['Option', 'Answer'],
                                                                    @foreach($report['survey_questions_option_list'] as $node => $list)
                                                                    ['<?php echo $list['survey_questions_option']; ?>', <?php echo $list['question_option_count']; ?>],
                                                                    @endforeach

                                                                ]);

                                                                var options = {
                                                                    // title: '<?php echo $report['survey_questions_title']; ?>',
                                                                    curveType: 'function',
                                                                    legend: {
                                                                        position: 'bottom'
                                                                    },
                                                                    pointSize: 10,
                                                                    width: '100%',
                                                                    height: 350
                                                                };

                                                                var chart = new google.visualization.LineChart(document.getElementById('curve_chart<?php echo $key+1; ?>'));

                                                                chart.draw(data, options);
                                                            }
                                                        </script>
                                                        <!-- ####end linechart###### -->


                                                        <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 p-35 pc-40 mb40">

                                                            <div class="row">

                                                                <div class="col-md-12">
                                                                    <div class="panel panel-default chartBody">
                                                                        <div class="panel-heading">
                                                                            <div class="qTitleWrap">
                                                                                <div class="qnumber">Q<?php echo $key+1; ?></div>
                                                                                <h3 class="qTitle">
                                                                                    {{$report['survey_questions_title']}}
                                                                                </h3>
                                                                            </div>

                                                                        </div>
                                                                        <div class="panel-body">
                                                                            <div id="curve_chart<?php echo $key+1; ?>" style="width: 100%; height: 400px"></div>

                                                                            <table class="table table-striped table-bordered table-hover table-full-width">
                                                                                <thead>
                                                                                <tr>
                                                                                    <th class="hidden-xs">Sl</th>
                                                                                    <th>Option</th>
                                                                                    <th>Answered</th>
                                                                                    <th>Answer Percantage</th>
                                                                                </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                                @foreach($report['survey_questions_option_list'] as $node => $list)
                                                                                    <tr>
                                                                                        <td class="hidden-xs">1</td>
                                                                                        <td>{{isset($list['survey_questions_option'])? $list['survey_questions_option'] : ''}}</td>
                                                                                        <td>{{isset($list['question_option_count'])? $list['question_option_count'] : ''}}</td>
                                                                                        <td>
                                                                                            <div class="ansPercen">
                                                                                                <p style="width: {{isset($list['question_option_percent'])? $list['question_option_percent'] : '0'}}%;">&nbsp;</p> {{isset($list['question_option_percent'])? $list['question_option_percent'] : '0'}}%
                                                                                            </div>
                                                                                        </td>
                                                                                    </tr>
                                                                                @endforeach
                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                    </div>
                                                                    <!-- end: DYNAMIC TABLE PANEL -->
                                                                </div>
                                                            </div>

                                                        </div>
                                                    @endforeach
                                                @endif

                                            </div>
                                        </div>

                                    </div>
                                </div>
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
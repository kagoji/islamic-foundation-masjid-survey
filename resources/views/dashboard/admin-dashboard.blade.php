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
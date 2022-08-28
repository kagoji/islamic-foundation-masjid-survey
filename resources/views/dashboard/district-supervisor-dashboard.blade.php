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
        <!-- Tab panes -->
        <div class="tab-content surveyResultTabContent">
            <div role="tabpanel" class="tab-pane generalTabContent active" id="General">
                <div class="tabBodyWrap">
                    <div class="surveyResultBody">
                        <div class="container">
                            {{--<div class="row pc-40">
                                <div class="col-xs-12 pc-40">
                                    <h2 class="Title">Islamic Foundation Survey</h1>
                                    <h3 class="secTitle">Reports</h3>
                                </div>
                            </div>
                            <div class="row m-35 pc-40">
                                <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
                                    <div class="row">
                                        <div class="col-md-6 col-sm-12 col-xs-12">
                                            <div class="singleBox bgGray br20 p20">
                                                <h1 class="singleBoxTitle">{{isset($total_registered)? $total_registered : 0}}</h1>
                                                <!-- <h5 class="singleBoxSubTitle">Response Rate</h5> -->
                                                <h5 class="singleBoxSubTitle">Total Registered</h5>
                                                <div class="icon">
                                                    <img src="{{asset('assets/images/sustainability.png')}}" alt="icon"
                                                         class="img-responsive">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-sm-12 col-xs-12">
                                            <div class="singleBox bgGray br20 p20">
                                                <h1 class="singleBoxTitle">{{isset($total_surveyor)? $total_surveyor : 0}}</h1>
                                                <h5 class="singleBoxSubTitle">Number of Surveyor</h5>
                                                <div class="icon">
                                                    <img src="{{asset('assets/images/Paticipatation.png')}}" alt="icon"
                                                         class="img-responsive">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="row m-35 pc-40">
                                <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
                                    <div class="singleBox bgGray br20 SurveyorCountBoxContent">
                                        <div class="SurveyorCountBox">
                                            <h3 class="SurveyorTitle text-center">{{isset($total_district)? $total_district : 0}}</h3>
                                            <p class="SurveyorType text-center">Total District</p>
                                        </div>
                                        <div class="SurveyorCountBox">
                                            <h3 class="SurveyorTitle text-center">{{isset($total_upazila)? $total_upazila : 0}}</h3>
                                            <p class="SurveyorType text-center">Total Upazila</p>
                                        </div>
                                        <div class="SurveyorCountBox">
                                            <h3 class="SurveyorTitle text-center">{{isset($today_registered)? $today_registered : 0}}</h3>
                                            <p class="SurveyorType text-center">Today Total Registry</p>
                                        </div>
                                        <div class="SurveyorCountBox">
                                            <h3 class="SurveyorTitle text-center">{{isset($weekly_registered)? $weekly_registered : 0}}</h3>
                                            <p class="SurveyorType text-center">Weekly Total Registry</p>
                                        </div>
                                        <div class="SurveyorCountBox active">
                                            <h3 class="SurveyorTitle text-center">{{isset($monthly_registered)? $monthly_registered : 0}}</h3>
                                            <p class="SurveyorType text-center">Monthly Total Registry</p>
                                        </div>
                                    </div>
                                </div>
                            </div> --}}
{{-- sssssssssssssssss --}}
                            <div class="row pc-40">
                                <div class="col-xs-12 pc-40">
                                    <h2 class="Title">Islamic Foundation Survey</h2>
                                    <h3 class="secTitle">Summary Reports</h3>
                              </div>
                            </div>
                            <div class="row m-35 pc-40">
                                <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
                                    <div class="row">
                                        <div class="col-md-6 col-sm-12 col-xs-12">
                                            <div class="singleBox bgGray br20 p20">
                                                <h1 class="singleBoxTitle">{{isset($total_registered)? $total_registered : 0}}</h1>
                                                <!-- <h5 class="singleBoxSubTitle">Response Rate</h5> -->
                                                <h5 class="singleBoxSubTitle">Total Registered</h5>
                                                <div class="icon">
                                                    <img src="{{asset('assets/images/sustainability.png')}}" alt="icon"
                                                         class="img-responsive">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-sm-12 col-xs-12">
                                            <div class="singleBox bgGray br20 p20">
                                                <h1 class="singleBoxTitle">{{isset($total_draft)? $total_draft : 0}}</h1>
                                                <h5 class="singleBoxSubTitle">Current Draft</h5>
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
                                            <h3 class="SurveyorTitle text-center">{{isset($total_survey)? $total_survey : 0}}</h3>
                                            <p class="SurveyorType text-center">Total Survey</p>
                                        </div>
                                        <div class="SurveyorCountBox">
                                            <h3 class="SurveyorTitle text-center">{{isset($total_upazila)? $total_upazila : 0}}</h3>
                                            <p class="SurveyorType text-center">Total Upazila</p>
                                        </div>
                                        <div class="SurveyorCountBox">
                                            <h3 class="SurveyorTitle text-center">{{isset($total_union)? $total_union : 0}}</h3>
                                            <p class="SurveyorType text-center">Total Union</p>
                                        </div>
                                        <div class="SurveyorCountBox">
                                            <h3 class="SurveyorTitle text-center">{{isset($today_registered)? $today_registered : 0}}</h3>
                                            <p class="SurveyorType text-center">Today Total Registry</p>
                                        </div>
                                        {{-- <div class="SurveyorCountBox">
                                            <h3 class="SurveyorTitle text-center">{{isset($weekly_registered)? $weekly_registered : 0}}</h3>
                                            <p class="SurveyorType text-center">Weekly Total Registry</p>
                                        </div> --}}
                                        <div class="SurveyorCountBox">
                                            <h3 class="SurveyorTitle text-center">{{isset($monthly_registered)? $monthly_registered : 0}}</h3>
                                            <p class="SurveyorType text-center">Monthly Total Registry</p>
                                        </div>
                                    </div>
                                </div>
            
                            </div>
                            <div class="row m-35 pc-40">
            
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
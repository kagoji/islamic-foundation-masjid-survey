@extends('layout.master')
@section('Css')
    <style type="text/css">
        .registration_number {
            margin: 0;
            font-family: 'Raleway', sans-serif;
            font-weight: 200;
        }

        .registration_number {
            background-color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }

        .digit-group input {

            width: 30px;
            height: 50px;
            background-color: #736E2B;
            border: none;
            line-height: 50px;
            text-align: center;
            font-size: 24px;
            font-family: 'Raleway', sans-serif;
            font-weight: 200;
            color: white;
            margin: 0 2px;
        }

        .digit-group .splitter {
            padding: 0 5px;
            color: white;
            font-size: 24px;
        }

        .prompt {
            margin-bottom: 20px;
            font-size: 20px;
            color: black;
        }
    </style>
@endsection
@section('content')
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
        <div class="col-md-10">


            <div class="panel panel-default">
                <div class="panel-heading">
                    Masjid khatib Details Search
                </div>
                <div class="panel-body">
                    <div class="row">
                        <form method="get" action="{{url($prefix.'/single/masjid/khatib/details')}}">

                            <div class="col-md-3">
                                <div class="form-group ">
                                    <label for="form-field-select-33">
                                        NID
                                    </label>
                                    <input type="text" id="form-field-3" class="form-control" name="user_nid" value="{{isset($_GET['user_nid']) ? $_GET['user_nid'] : ''}}">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group ">
                                    <label for="form-field-select-33">
                                        Mobile
                                    </label>
                                    <input type="text" id="form-field-3" class="form-control" name="user_mobile" value="{{isset($_GET['user_mobile']) ? $_GET['user_mobile'] : ''}}">
                                </div>
                            </div>

                            <div class="col-md-2" style="margin-top:22px;">
                                <div class="form-group">
                                    <input type="submit" class="btn btn-primary" data-toggle1="tooltip" title="View Report"
                                           value="Search">
                                </div>
                            </div>

                        </form>

                    </div>

                </div>
            </div>

            @if( (isset($_GET['user_nid']) && !empty($_GET['user_nid'])) || (isset($_GET['user_mobile']) && !empty($_GET['user_mobile'])))

                <div class="panel panel-default">
                    <div class="panel-heading">
                        মসজিদের খতিব সম্পর্কিত তথ্য

                        @if(isset($masjid_info) && !empty($masjid_info))
                            <span style="float: right;">
                                <a href="{{url($prefix.'/single/masjid/khatib/details/pdf?user_nid='.$_GET['user_nid'].'&user_mobile='.$_GET['user_mobile'])}}" data-toggle1="tooltip" data-original-title="PDF Download" target="_blank">
                                    <i class="fa fa-print" aria-hidden="true"></i> Print
                                </a>
                            </span>
                        @endif

                    </div>
                    <div class="panel-body ">

                        <div class="row">

                            <div class="col-md-12">

                                <style>
                                    .mainBody {
                                        max-width: 640px;
                                        width: 100%;
                                        margin: 0 auto;
                                    }

                                    @media print {
                                        @page {
                                            /*margin-top: 0;*/
                                            margin-bottom: 0;
                                        }
                                    }
                                </style>

                                <div class="mainBody">

                                    <table width="100%">
                                        <tr>
                                            <td style="padding-bottom: 10px;" align="center">
                                                <div class="logo">
                                                    <img src="{{asset('img/logo.png')}}" alt="logo" width="640px">
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="padding-bottom: 10px;" align="center">
                                                <h1>&nbsp;</h1>
                                            </td>
                                        </tr>


                                        @php
                                            $q_counter=1;
                                        @endphp
                                        <tr>
                                            <td style="padding-bottom: 10px;" align="center">
                                                <div class="mosqImg"
                                                     style="max-width: 300px;width: 100%; border: 1px solid #ccc; margin: 0 auto; height: 200px; display:flex; align-items: center; justify-content: center; overflow: hidden">
                                                    <div class="mosqImgInner">
                                                        @if(isset($masjid_info->masjid_image) && $masjid_info->masjid_image != '')
                                                            <img src="{{asset($masjid_info->masjid_image)}}" alt="Mosque Photo" style="max-width: 250px;width: 100%; height: auto;">
                                                        @else
                                                            <img src="{{asset('img/mosq.png')}}" alt="Mosque Photo" style="max-width: 250px;width: 100%; height: auto;">
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </table>
                                    <br>
                                    <br>

                                    <table width="100%">

                                        <tr>
                                            <td style="padding-bottom: 10px;" width="310px">
                                                <strong>{{\App\System::EnglishToBangla(($q_counter))}} ) মসজিদের রেজিস্ট্রেশন নম্বর</strong>
                                            </td>
                                            <td style="padding-bottom: 10px;">:</td>
                                            <td style="padding-bottom: 10px;">
                                                {{isset($masjid_info->masjid_registration_no)? \App\System::EnglishToBangla(($masjid_info->masjid_registration_no)) :''}}
                                            </td>
                                        </tr>


                                        @if(isset($masjid_profile_collection) && count($masjid_profile_collection)>0)

                                            @foreach($masjid_profile_collection as $node => $question_set)

                                                @foreach($question_set as $key => $question)

                                                    @if(($question->survey_questions_title == "মসজিদের ঠিকানা") || (($question->survey_questions_title == "মসজিদের নাম (ইংরেজি)" || $question->survey_questions_title == "মসজিদের নাম (বাংলা)")))

                                                        @php

                                                            $answered_option_id = \App\System::MultiArraySerach($question->question_option_id,'answer_option_id',$masjid_profile_answer_list);

                                                        @endphp

                                                        @if(($answered_option_id!=-1) && (isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer']) && !empty($masjid_profile_answer_list[$answered_option_id]['survey_question_answer'])))

                                                            {{--Question Related Information--}}
                                                            @if($key==0)
                                                                @if(isset($question->survey_questions_option_type) && ($question->survey_questions_option_type !='plaintext') && (isset($question->option_value_type) && ($question->option_value_type=='plain') && ($question->is_others!=1)))

                                                                    <tr><td colspan="3">&nbsp;</td></tr>
                                                                    <tr>
                                                                        <td style="padding-bottom: 10px;" colspan="3">
                                                                            <strong>{{\App\System::EnglishToBangla(($q_counter+1))}} ) {{$question->survey_questions_title}} </strong>
                                                                        </td>
                                                                    </tr>

                                                                    @php
                                                                        $q_counter++;
                                                                    @endphp
                                                                
                                                                @endif

                                                            @endif

                                                            @if(isset($question->survey_questions_option_type) && ($question->survey_questions_option_type=='plaintext'))

                                                                @php
                                                                    $q_counter++;
                                                                @endphp

                                                                <tr><td colspan="3">&nbsp;</td></tr>
                                                                <tr>
                                                                    <td style="padding-bottom: 10px;" width="250px"><strong>{{\App\System::EnglishToBangla(($q_counter))}} ) {{$question->survey_questions_title}} </strong></td>
                                                                    <td style="padding-bottom: 10px;" width="30px">:</td>
                                                                    <td style="padding-bottom: 10px;">{{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:''}}</td>
                                                                </tr>
                                                            @else

                                                                @if(isset($question->option_value_type) && ($question->option_value_type=='plain') && ($question->is_others!=1))

                                                                    <tr>
                                                                        <td style="padding-bottom: 10px;" width="250px"> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}</td>
                                                                        <td style="padding-bottom: 10px;" width="30px">:</td>
                                                                        <td style="padding-bottom: 10px;">{{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:''}}</td>
                                                                    </tr>

                                                                @elseif($question->is_others==1)


                                                                    @if(isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer']) && !empty($masjid_profile_answer_list[$answered_option_id]['survey_question_answer']))

                                                                        @php
                                                                            $q_counter++;
                                                                        @endphp

                                                                        <tr><td colspan="3">&nbsp;</td></tr>
                                                                        <tr>
                                                                            <td style="padding-bottom: 10px;" width="250px"><strong>{{\App\System::EnglishToBangla(($q_counter))}} ) {{$question->survey_questions_title}} </strong></td>
                                                                            <td style="padding-bottom: 10px;" width="30px">:</td>
                                                                            <td style="padding-bottom: 10px;">{{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:''}}</td>
                                                                        </tr>
                                                                
                                                                    @endif

                                                                @else

                                                                    @if(isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer']) && !empty($masjid_profile_answer_list[$answered_option_id]['survey_question_answer']))

                                                                        @php
                                                                            $text = isset($question->survey_questions_title)? $question->survey_questions_title : '';
                                                                            $answer = ($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:'';
                                                                            $final_answer = "";
                                                                            $q_counter++;
                                                                        @endphp

                                                                        @if((strstr($text, "আছে কিনা") || strstr($text, "কিনা")) && !empty($answer))

                                                                
                                                                            @php


                                                                                if((strstr($text, "কিনা"))){

                                                                                    $final_text = explode('কিনা', $text);

                                                                                    if($answer == 'না'){

                                                                                        $final_answer = 'না';
                                                                                        
                                                                                    }else{

                                                                                        $final_answer = '';

                                                                                    }

                                                                                }

                                                                                if((strstr($text, "আছে কিনা"))){

                                                                                    $final_text = explode('আছে কিনা', $text);

                                                                                    if($answer == 'না'){

                                                                                        $final_answer = 'নাই';
                                                                                        
                                                                                    }else{

                                                                                        $final_answer = 'আছে';

                                                                                    }

                                                                                }


                                                                            @endphp

                                                                            <tr><td colspan="3">&nbsp;</td></tr>
                                                                            <tr>
                                                                                <td style="padding-bottom: 10px;" width="280px" colspan="3"><strong>{{\App\System::EnglishToBangla(($q_counter))}} ) {{$final_text[0].' '.$final_answer}}</strong></td>
                                                                            </tr>

                                                                        @else

                                                                            <tr><td colspan="3">&nbsp;</td></tr>
                                                                            <tr>
                                                                                <td style="padding-bottom: 10px;" width="250px"><strong>{{\App\System::EnglishToBangla(($q_counter))}} ) {{$question->survey_questions_title}}</strong></td>
                                                                                <td style="padding-bottom: 10px;" width="30px">:</td>
                                                                                <td style="padding-bottom: 10px;">{{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:''}}</td>
                                                                            </tr>

                                                                        @endif

                                                                    @endif

                                                                @endif

                                                            @endif

                                                        @endif

                                                    @endif


                                                @endforeach

                                            @endforeach

                                        @endif

                                         <!-- <tr>
                                            <td style="padding-bottom: 10px;" colspan="3">
                                                <center><h2>মসজিদের খতিব সম্পর্কিত সম্পর্কিত তথ্য</h2></center>
                                            </td>
                                        </tr> -->

                                        @if(isset($masjid_khatib_collection) && count($masjid_khatib_collection)>0)

                                            @foreach($masjid_khatib_collection as $node => $question_set)

                                                @foreach($question_set as $key => $question)

                                                    @php
                                                        $answered_option_id = \App\System::MultiArraySerach($question->question_option_id,'answer_option_id',$masjid_khatib_answer_list);

                                                    @endphp

                                                    @if(($answered_option_id!=-1) && (isset($masjid_khatib_answer_list[$answered_option_id]['survey_question_answer']) && !empty($masjid_khatib_answer_list[$answered_option_id]['survey_question_answer'])))

                                                        {{--Question Related Information--}}
                                                        @if($key==0)
                                                            @if(isset($question->survey_questions_option_type) && ($question->survey_questions_option_type !='plaintext') && (isset($question->option_value_type) && ($question->option_value_type=='plain') && ($question->is_others!=1)))
                                                                <tr>
                                                                    <td style="padding-bottom: 10px;" colspan="3">
                                                                        <strong>{{\App\System::EnglishToBangla(($q_counter+1))}} ) {{$question->survey_questions_title}} </strong>
                                                                    </td>
                                                                </tr>
                                                                @php
                                                                    $q_counter++;
                                                                @endphp
                                                            @endif

                                                        @endif

                                                        @if(isset($question->survey_questions_option_type) && ($question->survey_questions_option_type=='plaintext'))

                                                                @php
                                                                    $q_counter++;
                                                                @endphp

                                                                <tr><td colspan="3">&nbsp;</td></tr>
                                                                <tr>
                                                                    <td style="padding-bottom: 10px;" width="310px">
                                                                        <strong>{{\App\System::EnglishToBangla(($q_counter))}} ) {{$question->survey_questions_title}}  </strong>
                                                                    </td>

                                                                    <td style="padding-bottom: 10px;">:</td>
                                                                    <td style="padding-bottom: 10px;">
                                                                        {{($answered_option_id!=-1)&&isset($masjid_khatib_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_khatib_answer_list[$answered_option_id]['survey_question_answer']:''}}
                                                                    </td>
                                                                </tr>

                                                        @else

                                                            @if(isset($question->option_value_type) && ($question->option_value_type=='plain') && ($question->is_others!=1))

                                                                <tr><td colspan="3">&nbsp;</td></tr>
                                                                <tr>
                                                                    <td style="padding-bottom: 10px;" width="310px"> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}</td>
                                                                    <td style="padding-bottom: 10px;">:</td>
                                                                    <td style="padding-bottom: 10px;" >
                                                                        {{($answered_option_id!=-1)&&isset($masjid_khatib_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_khatib_answer_list[$answered_option_id]['survey_question_answer']:''}}
                                                                    </td>
                                                                </tr>

                                                            @elseif($question->is_others==1)

                                                                @if(isset($masjid_khatib_answer_list[$answered_option_id]['survey_question_answer']) && !empty($masjid_khatib_answer_list[$answered_option_id]['survey_question_answer']))

                                                                    @php
                                                                        $q_counter++;
                                                                    @endphp
                                                                    <tr><td colspan="3">&nbsp;</td></tr>
                                                                    <tr>
                                                                        <td style="padding-bottom: 10px;" width="250px"><strong>{{\App\System::EnglishToBangla(($q_counter))}} ) {{$question->survey_questions_title}} </strong></td>
                                                                        <td style="padding-bottom: 10px;" width="30px">:</td>
                                                                        <td style="padding-bottom: 10px;">{{($answered_option_id!=-1)&&isset($masjid_khatib_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_khatib_answer_list[$answered_option_id]['survey_question_answer']:''}}</td>
                                                                    </tr>

                                                                @endif


                                                            @else


                                                                @if(isset($masjid_khatib_answer_list[$answered_option_id]['survey_question_answer']) && !empty($masjid_khatib_answer_list[$answered_option_id]['survey_question_answer']))

                                                                    @php
                                                                        $text = isset($question->survey_questions_title)? $question->survey_questions_title : '';
                                                                        $answer = ($answered_option_id!=-1)&&isset($masjid_khatib_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_khatib_answer_list[$answered_option_id]['survey_question_answer']:'';
                                                                        $final_answer = "";
                                                                        $q_counter++;
                                                                    @endphp

                                                                    @if((strstr($text, "আছে কিনা") || strstr($text, "কিনা")) && !empty($answer))

                                                                        @php

                                                                            if((strstr($text, "কিনা"))){

                                                                                $final_text = explode('কিনা', $text);

                                                                                if($answer == 'না'){

                                                                                    $final_answer = 'না';
                                                                                    
                                                                                }else{

                                                                                    $final_answer = '';

                                                                                }

                                                                            }

                                                                            if((strstr($text, "আছে কিনা"))){

                                                                                $final_text = explode('আছে কিনা', $text);


                                                                                if($answer == 'না'){

                                                                                    $final_answer = 'নাই';
                                                                                    
                                                                                }else{

                                                                                    $final_answer = 'আছে';

                                                                                }

                                                                            }


                                                                        @endphp

                                                                        <tr><td colspan="3">&nbsp;</td></tr>
                                                                        <tr>
                                                                            <td style="padding-bottom: 10px;" width="280px" colspan="2"><strong>{{\App\System::EnglishToBangla(($q_counter))}} ) {{$final_text[0].' '.$final_answer}}</strong></td>
                                                                            <td style="padding-bottom: 10px;"></td>
                                                                        </tr>

                                                                    @else

                                                                        <tr><td colspan="3">&nbsp;</td></tr>
                                                                        <tr>
                                                                            <td style="padding-bottom: 10px;" width="250px"><strong>{{\App\System::EnglishToBangla(($q_counter))}} ) {{$question->survey_questions_title}}</strong></td>
                                                                            <td style="padding-bottom: 10px;" width="30px">:</td>
                                                                            <td style="padding-bottom: 10px;">{{($answered_option_id!=-1)&&isset($masjid_khatib_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_khatib_answer_list[$answered_option_id]['survey_question_answer']:''}}</td>
                                                                        </tr>

                                                                    @endif

                                                                @endif


                                                            @endif

                                                        @endif

                                                    @endif

                                                @endforeach

                                            @endforeach

                                        @endif

                                    </table>
                                    <br>
                                    <br>
                                    <br>

                                </div>


                            </div>
                        </div>

                    </div>
                </div>

            @endif

            <!-- END Categoreis -->
        </div>
    </div>
@endsection

@section('JScript')
    <script>
        $(function () {

            //InputfieldMarker
            $('.digit-group').find('input').each(function () {
                $(this).attr('maxlength', 1);
                $(this).on('keyup', function (e) {
                    var parent = $($(this).parent());

                    if (e.keyCode === 8 || e.keyCode === 37) {
                        var prev = parent.find('input#' + $(this).data('previous'));

                        if (prev.length) {
                            $(prev).select();
                        }
                    } else if ((e.keyCode >= 48 && e.keyCode <= 57) || (e.keyCode >= 65 && e.keyCode <= 90) || (e.keyCode >= 96 && e.keyCode <= 105) || e.keyCode === 39) {
                        var next = parent.find('input#' + $(this).data('next'));

                        if (next.length) {
                            $(next).select();
                        } else {
                            if (parent.data('autosubmit')) {
                                parent.submit();
                            }
                        }
                    }
                });
            });


        });

    </script>
@endsection
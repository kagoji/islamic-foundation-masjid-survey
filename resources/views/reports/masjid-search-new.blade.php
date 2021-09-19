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

        .mainBody {
            max-width: 640px;
            width: 100%;
            margin: 0 auto;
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
                    Masjid Search
                </div>
                <div class="panel-body">
                    <div class="row">
                        <form method="get" action="{{url($prefix.'/single/masjid/search/details')}}">
                            <div class="col-md-4">
                                <div class="form-group ">
                                    <label for="form-field-select-33">
                                        Masjid Registration No
                                    </label>
                                    <input type="text" id="form-field-3" class="form-control" name="masjid_registration_no" value="{{isset($_GET['masjid_registration_no']) ? $_GET['masjid_registration_no'] : ''}}">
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

            @if(isset($_GET['masjid_registration_no']) && !empty($_GET['masjid_registration_no']))

                <div class="panel panel-default">
                    <div class="panel-heading">
                        মসজিদের জরিপ ফর্ম

                        @if(isset($masjid_info) && !empty($masjid_info))
                            <span style="float: right;">
                                <a href="{{url($prefix.'/single/masjid/details/pdf/'.base64_encode($masjid_info->id))}}" target="_blank">
                                    <i class="fa fa-print" aria-hidden="true"></i> Print
                                </a>
                            </span>
                        @endif

                    </div>
                    <div class="panel-body ">

                        <div class="row">

                            <div class="col-md-12">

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
                                            {{--MultiINit--}}
                                            @php
                                                #Multi Init
                                                $multi =0;
                                                $multi_set=[];
                                                $multi_ans_list=[];

                                            @endphp
                                            @foreach($masjid_profile_collection as $node => $question_set)

                                                @foreach($question_set as $key => $question)

                                                    {{--Multiple Answer Init--}}
                                                    @php
                                                        if (isset($question->survey_questions_option_type) && ($question->survey_questions_option_type !='multiple')) {
                                                            $multi = 0;
                                                            $multi_set=[];
                                                            $multi_ans_list=[];
                                                        }else {
                                                            if(empty($multi_set)&& !in_array($question->question_id,$multi_set)){
                                                                $multi = 1;
                                                            }
                                                        }
                                                    @endphp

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
                                                        @elseif (isset($question->survey_questions_option_type) && ($question->survey_questions_option_type=='multiple'))

                                                            @php
                                                                $answer_count = \App\Model\MasjidSurveyQuestionAnswer::getMultipleTypeQuestionAnswerCount($masjid_info->masjid_registration_no,$question->question_id);

                                                            @endphp

                                                            @if(($multi>1) && in_array($question->question_id,$multi_set))
                                                                @php
                                                                $multi_ans_list[]= ($answered_option_id!=-1) && isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer']) ?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:'';
                                                                $multi_set[]=$question->question_id;
                                                                @endphp

                                                            @else
                                                                @if($multi==1 &&empty($multi_set))
                                                                    @php
                                                                    $q_counter++;
                                                                    $multi_ans_list[]= ($answered_option_id!=-1) && isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer']) ?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:'';
                                                                        $multi++;
                                                                        $multi_set[]=$question->question_id;
                                                                    @endphp
                                                                @endif
                                                            @endif

                                                            @if($answer_count !=0 && count($multi_ans_list)==$answer_count)
                                                                <tr><td colspan="3">&nbsp;</td></tr>
                                                                <tr>
                                                                    <td style="padding-bottom: 10px;" width="250px"><strong>{{\App\System::EnglishToBangla(($q_counter))}} ) {{$question->survey_questions_title}} </strong></td>
                                                                    <td style="padding-bottom: 10px;" width="30px">:</td>
                                                                    <td style="padding-bottom: 10px;">{{implode(',',$multi_ans_list)}}</td>
                                                                </tr>
                                                            @endif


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

                                                @endforeach

                                            @endforeach

                                        @endif





                                        @if(isset($masjid_staff_collection) && count($masjid_staff_collection)>0)

                                            <tr>
                                                <td style="padding-bottom: 10px;" colspan="3">
                                                    <center><h2>মসজিদের জনবল সম্পর্কিত তথ্য</h2></center>
                                                </td>
                                            </tr>

                                            {{--MultiINit--}}
                                            @php
                                                #Multi Init
                                                $multi =0;
                                                $multi_set=[];
                                                $multi_ans_list=[];

                                            @endphp

                                            @foreach($masjid_staff_collection as $node => $question_set)

                                                @foreach($question_set as $key => $question)

                                                    {{--Multiple Answer Init--}}
                                                    @php
                                                        if (isset($question->survey_questions_option_type) && ($question->survey_questions_option_type !='multiple')) {
                                                            $multi = 0;
                                                            $multi_set=[];
                                                            $multi_ans_list=[];
                                                        }else {
                                                            if(empty($multi_set)&& !in_array($question->question_id,$multi_set)){
                                                                $multi = 1;
                                                            }
                                                        }
                                                    @endphp

                                                    @php
                                                        $answered_option_id = \App\System::MultiArraySerach($question->question_option_id,'answer_option_id',$masjid_staff_answer_list);
                                                    @endphp

                                                    @if(($answered_option_id!=-1) && (isset($masjid_staff_answer_list[$answered_option_id]['survey_question_answer']) && !empty($masjid_staff_answer_list[$answered_option_id]['survey_question_answer'])))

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
                                                                        <strong>{{\App\System::EnglishToBangla(($q_counter))}}) {{$question->survey_questions_title}}  </strong>
                                                                    </td>

                                                                    <td style="padding-bottom: 10px;">:</td>
                                                                    <td style="padding-bottom: 10px;">
                                                                        {{($answered_option_id!=-1)&&isset($masjid_staff_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_staff_answer_list[$answered_option_id]['survey_question_answer']:''}}
                                                                    </td>
                                                                </tr>
                                                        @elseif (isset($question->survey_questions_option_type) && ($question->survey_questions_option_type=='multiple'))

                                                            @php
                                                                $answer_count = \App\Model\MasjidSurveyQuestionAnswer::getMultipleTypeQuestionAnswerCount($masjid_info->masjid_registration_no,$question->question_id);

                                                            @endphp

                                                            @if(($multi>1) && in_array($question->question_id,$multi_set))
                                                                @php
                                                                    $multi_ans_list[]= ($answered_option_id!=-1) && isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer']) ?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:'';
                                                                    $multi_set[]=$question->question_id;
                                                                @endphp

                                                            @else
                                                                @if($multi==1 &&empty($multi_set))
                                                                    @php
                                                                    $q_counter++;
                                                                    $multi_ans_list[]= ($answered_option_id!=-1) && isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer']) ?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:'';
                                                                        $multi++;
                                                                        $multi_set[]=$question->question_id;
                                                                    @endphp
                                                                @endif
                                                            @endif

                                                            @if($answer_count !=0 && count($multi_ans_list)==$answer_count)
                                                                <tr><td colspan="3">&nbsp;</td></tr>
                                                                <tr>
                                                                    <td style="padding-bottom: 10px;" width="250px"><strong>{{\App\System::EnglishToBangla(($q_counter))}} ) {{$question->survey_questions_title}} </strong></td>
                                                                    <td style="padding-bottom: 10px;" width="30px">:</td>
                                                                    <td style="padding-bottom: 10px;">{{implode(',',$multi_ans_list)}}</td>
                                                                </tr>
                                                            @endif

                                                        @else

                                                            @if(isset($question->option_value_type) && ($question->option_value_type=='plain') && ($question->is_others!=1))

                                                                <tr><td colspan="3">&nbsp;</td></tr>
                                                                <tr>
                                                                    <td style="padding-bottom: 10px;" width="310px"> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}</td>
                                                                    <td style="padding-bottom: 10px;">:</td>
                                                                    <td style="padding-bottom: 10px;" >
                                                                        {{($answered_option_id!=-1)&&isset($masjid_staff_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_staff_answer_list[$answered_option_id]['survey_question_answer']:''}}
                                                                    </td>
                                                                </tr>

                                                            @elseif($question->is_others==1)

                                                                @if(isset($masjid_staff_answer_list[$answered_option_id]['survey_question_answer']) && !empty($masjid_staff_answer_list[$answered_option_id]['survey_question_answer']))

                                                                    @php
                                                                        $q_counter++;
                                                                    @endphp

                                                                    <tr><td colspan="3">&nbsp;</td></tr>
                                                                    <tr>
                                                                        <td style="padding-bottom: 10px;" width="250px"><strong>{{\App\System::EnglishToBangla(($q_counter))}} ) {{$question->survey_questions_title}} </strong></td>
                                                                        <td style="padding-bottom: 10px;" width="30px">:</td>
                                                                        <td style="padding-bottom: 10px;">{{($answered_option_id!=-1)&&isset($masjid_staff_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_staff_answer_list[$answered_option_id]['survey_question_answer']:''}}</td>
                                                                    </tr>

                                                                @endif

                                                            @else

                                                                @if(isset($masjid_staff_answer_list[$answered_option_id]['survey_question_answer']) && !empty($masjid_staff_answer_list[$answered_option_id]['survey_question_answer']))

                                                                    @php
                                                                        $text = isset($question->survey_questions_title)? $question->survey_questions_title : '';
                                                                        $answer = ($answered_option_id!=-1)&&isset($masjid_staff_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_staff_answer_list[$answered_option_id]['survey_question_answer']:'';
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
                                                                            <td style="padding-bottom: 10px;">{{($answered_option_id!=-1)&&isset($masjid_staff_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_staff_answer_list[$answered_option_id]['survey_question_answer']:''}}</td>
                                                                        </tr>

                                                                    @endif

                                                                @endif

                                                            @endif

                                                        @endif

                                                    @endif


                                                @endforeach

                                            @endforeach

                                        @endif



                                        @if(isset($masjid_khatib_collection) && count($masjid_khatib_collection)>0)

                                            <tr>
                                                <td style="padding-bottom: 10px;" colspan="3">
                                                    <center><h2>মসজিদের খতিব সম্পর্কিত সম্পর্কিত তথ্য</h2></center>
                                                </td>
                                            </tr>

                                            {{--MultiINit--}}
                                            @php
                                                #Multi Init
                                                $multi =0;
                                                $multi_set=[];
                                                $multi_ans_list=[];

                                            @endphp

                                            @foreach($masjid_khatib_collection as $node => $question_set)

                                                @foreach($question_set as $key => $question)

                                                    {{--Multiple Answer Init--}}
                                                    @php
                                                        if (isset($question->survey_questions_option_type) && ($question->survey_questions_option_type !='multiple')) {
                                                            $multi = 0;
                                                            $multi_set=[];
                                                            $multi_ans_list=[];
                                                        }else {
                                                            if(empty($multi_set)&& !in_array($question->question_id,$multi_set)){
                                                                $multi = 1;
                                                            }
                                                        }
                                                    @endphp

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
                                                                        <strong>{{\App\System::EnglishToBangla(($q_counter))}}) {{$question->survey_questions_title}}  </strong>
                                                                    </td>

                                                                    <td style="padding-bottom: 10px;">:</td>
                                                                    <td style="padding-bottom: 10px;">
                                                                        {{($answered_option_id!=-1)&&isset($masjid_khatib_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_khatib_answer_list[$answered_option_id]['survey_question_answer']:''}}
                                                                    </td>
                                                                </tr>

                                                        @elseif (isset($question->survey_questions_option_type) && ($question->survey_questions_option_type=='multiple'))

                                                            @php
                                                                $answer_count = \App\Model\MasjidSurveyQuestionAnswer::getMultipleTypeQuestionAnswerCount($masjid_info->masjid_registration_no,$question->question_id);

                                                            @endphp

                                                            @if(($multi>1) && in_array($question->question_id,$multi_set))
                                                                @php
                                                                    $multi_ans_list[]= ($answered_option_id!=-1) && isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer']) ?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:'';
                                                                    $multi_set[]=$question->question_id;
                                                                @endphp

                                                            @else
                                                                @if($multi==1 &&empty($multi_set))
                                                                    @php
                                                                    $q_counter++;
                                                                    $multi_ans_list[]= ($answered_option_id!=-1) && isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer']) ?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:'';
                                                                        $multi++;
                                                                        $multi_set[]=$question->question_id;
                                                                    @endphp
                                                                @endif
                                                            @endif

                                                            @if($answer_count !=0 && count($multi_ans_list)==$answer_count)
                                                                <tr><td colspan="3">&nbsp;</td></tr>
                                                                <tr>
                                                                    <td style="padding-bottom: 10px;" width="250px"><strong>{{\App\System::EnglishToBangla(($q_counter))}} ) {{$question->survey_questions_title}} </strong></td>
                                                                    <td style="padding-bottom: 10px;" width="30px">:</td>
                                                                    <td style="padding-bottom: 10px;">{{implode(',',$multi_ans_list)}}</td>
                                                                </tr>
                                                            @endif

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



                                        @if(isset($masjid_imam_collection) && count($masjid_imam_collection)>0)

                                            <tr>
                                                <td style="padding-bottom: 10px;" colspan="3">
                                                    <center><h2>মসজিদের ইমাম সম্পর্কিত তথ্য</h2></center>
                                                </td>
                                            </tr>
                                            {{--MultiINit--}}
                                            @php
                                                #Multi Init
                                                $multi =0;
                                                $multi_set=[];
                                                $multi_ans_list=[];

                                            @endphp

                                            @foreach($masjid_imam_collection as $node => $question_set)

                                                @foreach($question_set as $key => $question)

                                                    {{--Multiple Answer Init--}}
                                                    @php
                                                        if (isset($question->survey_questions_option_type) && ($question->survey_questions_option_type !='multiple')) {
                                                            $multi = 0;
                                                            $multi_set=[];
                                                            $multi_ans_list=[];
                                                        }else {
                                                            if(empty($multi_set)&& !in_array($question->question_id,$multi_set)){
                                                                $multi = 1;
                                                            }
                                                        }
                                                    @endphp

                                                    @php
                                                        $answered_option_id = \App\System::MultiArraySerach($question->question_option_id,'answer_option_id',$masjid_imam_answer_list);

                                                    @endphp

                                                    @if(($answered_option_id!=-1) && (isset($masjid_imam_answer_list[$answered_option_id]['survey_question_answer']) && !empty($masjid_imam_answer_list[$answered_option_id]['survey_question_answer'])))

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
                                                                        <strong>{{\App\System::EnglishToBangla(($q_counter))}}) {{$question->survey_questions_title}}  </strong>
                                                                    </td>

                                                                    <td style="padding-bottom: 10px;">:</td>
                                                                    <td style="padding-bottom: 10px;">
                                                                        {{($answered_option_id!=-1)&&isset($masjid_imam_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_imam_answer_list[$answered_option_id]['survey_question_answer']:''}}
                                                                    </td>
                                                                </tr>

                                                        @elseif (isset($question->survey_questions_option_type) && ($question->survey_questions_option_type=='multiple'))

                                                                @php
                                                                    $answer_count = \App\Model\MasjidSurveyQuestionAnswer::getMultipleTypeQuestionAnswerCount($masjid_info->masjid_registration_no,$question->question_id);

                                                                @endphp

                                                                @if(($multi>1) && in_array($question->question_id,$multi_set))
                                                                    @php
                                                                    $multi_ans_list[]= ($answered_option_id!=-1) && isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer']) ?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:'';
                                                                    $multi_set[]=$question->question_id;
                                                                    @endphp

                                                                @else
                                                                    @if($multi==1 &&empty($multi_set))
                                                                        @php
                                                                        $q_counter++;
                                                                        $multi_ans_list[]= ($answered_option_id!=-1) && isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer']) ?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:'';
                                                                            $multi++;
                                                                            $multi_set[]=$question->question_id;
                                                                        @endphp
                                                                    @endif
                                                                @endif

                                                                @if($answer_count !=0 && count($multi_ans_list)==$answer_count)
                                                                    <tr><td colspan="3">&nbsp;</td></tr>
                                                                    <tr>
                                                                        <td style="padding-bottom: 10px;" width="250px"><strong>{{\App\System::EnglishToBangla(($q_counter))}} ) {{$question->survey_questions_title}} </strong></td>
                                                                        <td style="padding-bottom: 10px;" width="30px">:</td>
                                                                        <td style="padding-bottom: 10px;">{{implode(',',$multi_ans_list)}}</td>
                                                                    </tr>
                                                                @endif

                                                        @else

                                                            @if(isset($question->option_value_type) && ($question->option_value_type=='plain') && ($question->is_others!=1))

                                                                <tr><td colspan="3">&nbsp;</td></tr>
                                                                <tr>
                                                                    <td style="padding-bottom: 10px;" width="310px"> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}</td>
                                                                    <td style="padding-bottom: 10px;">:</td>
                                                                    <td style="padding-bottom: 10px;" >
                                                                        {{($answered_option_id!=-1)&&isset($masjid_imam_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_imam_answer_list[$answered_option_id]['survey_question_answer']:''}}
                                                                    </td>
                                                                </tr>

                                                            @elseif($question->is_others==1)

                                                                @if(isset($masjid_imam_answer_list[$answered_option_id]['survey_question_answer']) && !empty($masjid_imam_answer_list[$answered_option_id]['survey_question_answer']))

                                                                    @php
                                                                        $q_counter++;
                                                                    @endphp
                                                                    <tr><td colspan="3">&nbsp;</td></tr>
                                                                    <tr>
                                                                        <td style="padding-bottom: 10px;" width="250px"><strong>{{\App\System::EnglishToBangla(($q_counter))}} ) {{$question->survey_questions_title}} </strong></td>
                                                                        <td style="padding-bottom: 10px;" width="30px">:</td>
                                                                        <td style="padding-bottom: 10px;">{{($answered_option_id!=-1)&&isset($masjid_imam_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_imam_answer_list[$answered_option_id]['survey_question_answer']:''}}</td>
                                                                    </tr>

                                                                @endif

                                                            @else


                                                                @if(isset($masjid_imam_answer_list[$answered_option_id]['survey_question_answer']) && !empty($masjid_imam_answer_list[$answered_option_id]['survey_question_answer']))

                                                                    @php
                                                                        $text = isset($question->survey_questions_title)? $question->survey_questions_title : '';
                                                                        $answer = ($answered_option_id!=-1)&&isset($masjid_imam_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_imam_answer_list[$answered_option_id]['survey_question_answer']:'';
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
                                                                            <td style="padding-bottom: 10px;">{{($answered_option_id!=-1)&&isset($masjid_imam_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_imam_answer_list[$answered_option_id]['survey_question_answer']:''}}</td>
                                                                        </tr>

                                                                    @endif

                                                                @endif


                                                            @endif

                                                        @endif

                                                    @endif

                                                @endforeach

                                            @endforeach

                                        @endif



                                        @if(isset($masjid_muazzin_collection) && count($masjid_muazzin_collection)>0)

                                            <tr>
                                                <td style="padding-bottom: 10px;" colspan="3">
                                                    <center><h2>মসজিদের মুয়াজ্জিন সম্পর্কিত তথ্য</h2></center>
                                                </td>
                                            </tr>
                                            {{--MultiINit--}}
                                            @php
                                                #Multi Init
                                                $multi =0;
                                                $multi_set=[];
                                                $multi_ans_list=[];

                                            @endphp

                                            @foreach($masjid_muazzin_collection as $node => $question_set)

                                                @foreach($question_set as $key => $question)

                                                    {{--Multiple Answer Init--}}
                                                    @php
                                                        if (isset($question->survey_questions_option_type) && ($question->survey_questions_option_type !='multiple')) {
                                                            $multi = 0;
                                                            $multi_set=[];
                                                            $multi_ans_list=[];
                                                        }else {
                                                            if(empty($multi_set)&& !in_array($question->question_id,$multi_set)){
                                                                $multi = 1;
                                                            }
                                                        }
                                                    @endphp

                                                    @php
                                                        $answered_option_id = \App\System::MultiArraySerach($question->question_option_id,'answer_option_id',$masjid_muazzin_answer_list);

                                                    @endphp

                                                    @if(($answered_option_id!=-1) && (isset($masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer']) && !empty($masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer'])))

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
                                                                        <strong>{{\App\System::EnglishToBangla(($q_counter))}}) {{$question->survey_questions_title}}  </strong>
                                                                    </td>

                                                                    <td style="padding-bottom: 10px;">:</td>
                                                                    <td style="padding-bottom: 10px;">
                                                                        {{($answered_option_id!=-1)&&isset($masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer']:''}}
                                                                    </td>
                                                                </tr>

                                                        @elseif (isset($question->survey_questions_option_type) && ($question->survey_questions_option_type=='multiple'))

                                                                @php
                                                                    $answer_count = \App\Model\MasjidSurveyQuestionAnswer::getMultipleTypeQuestionAnswerCount($masjid_info->masjid_registration_no,$question->question_id);

                                                                @endphp

                                                                @if(($multi>1) && in_array($question->question_id,$multi_set))
                                                                    @php
                                                                    $multi_ans_list[]= ($answered_option_id!=-1) && isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer']) ?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:'';
                                                                    $multi_set[]=$question->question_id;
                                                                    @endphp

                                                                @else
                                                                    @if($multi==1 &&empty($multi_set))
                                                                        @php
                                                                        $q_counter++;
                                                                        $multi_ans_list[]= ($answered_option_id!=-1) && isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer']) ?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:'';
                                                                            $multi++;
                                                                            $multi_set[]=$question->question_id;
                                                                        @endphp
                                                                    @endif
                                                                @endif

                                                                @if($answer_count !=0 && count($multi_ans_list)==$answer_count)
                                                                    <tr><td colspan="3">&nbsp;</td></tr>
                                                                    <tr>
                                                                        <td style="padding-bottom: 10px;" width="250px"><strong>{{\App\System::EnglishToBangla(($q_counter))}} ) {{$question->survey_questions_title}} </strong></td>
                                                                        <td style="padding-bottom: 10px;" width="30px">:</td>
                                                                        <td style="padding-bottom: 10px;">{{implode(',',$multi_ans_list)}}</td>
                                                                    </tr>
                                                                @endif

                                                        @else

                                                            @if(isset($question->option_value_type) && ($question->option_value_type=='plain') && ($question->is_others!=1))

                                                                <tr><td colspan="3">&nbsp;</td></tr>
                                                                <tr>
                                                                    <td style="padding-bottom: 10px;" width="310px"> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}</td>
                                                                    <td style="padding-bottom: 10px;">:</td>
                                                                    <td style="padding-bottom: 10px;" >
                                                                        {{($answered_option_id!=-1)&&isset($masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer']:''}}
                                                                    </td>
                                                                </tr>

                                                            @elseif($question->is_others==1)


                                                                @if(isset($masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer']) && !empty($masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer']))
                                                                    @php
                                                                        $q_counter++;
                                                                    @endphp
                                                                    <tr><td colspan="3">&nbsp;</td></tr>
                                                                    <tr>
                                                                        <td style="padding-bottom: 10px;" width="250px"><strong>{{\App\System::EnglishToBangla(($q_counter))}} ) {{$question->survey_questions_title}} </strong></td>
                                                                        <td style="padding-bottom: 10px;" width="30px">:</td>
                                                                        <td style="padding-bottom: 10px;">{{($answered_option_id!=-1)&&isset($masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer']:''}}</td>
                                                                    </tr>

                                                                @endif


                                                            @else


                                                                @if(isset($masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer']) && !empty($masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer']))

                                                                    @php
                                                                        $text = isset($question->survey_questions_title)? $question->survey_questions_title : '';
                                                                        $answer = ($answered_option_id!=-1)&&isset($masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer']:'';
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
                                                                            <td style="padding-bottom: 10px;">{{($answered_option_id!=-1)&&isset($masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer']:''}}</td>
                                                                        </tr>

                                                                    @endif

                                                                @endif


                                                            @endif

                                                        @endif

                                                    @endif


                                                @endforeach

                                            @endforeach

                                        @endif




                                        @if(isset($masjid_committee_collection) && count($masjid_committee_collection)>0)

                                            <tr>
                                                <td style="padding-bottom: 10px;" colspan="3">
                                                    <center><h2>মসজিদ পরিচালনা কমিটি সম্পর্কিত তথ্য</h2></center>
                                                </td>
                                            </tr>

                                            {{--MultiINit--}}
                                            @php

                                                #Multi Init
                                                $multi =0;
                                                $multi_set=[];
                                                $multi_ans_list=[];

                                            @endphp

                                            @foreach($masjid_committee_collection as $node => $question_set)

                                                @foreach($question_set as $key => $question)


                                                    {{--Multiple Answer Init--}}
                                                    @php
                                                        if (isset($question->survey_questions_option_type) && ($question->survey_questions_option_type !='multiple')) {
                                                            $multi = 0;
                                                            $multi_set=[];
                                                            $multi_ans_list=[];
                                                        }else {
                                                            if(empty($multi_set)&& !in_array($question->question_id,$multi_set)){
                                                                $multi = 1;
                                                            }
                                                        }
                                                    @endphp


                                                    @php
                                                        $answered_option_id = \App\System::MultiArraySerach($question->question_option_id,'answer_option_id',$masjid_committee_answer_list);

                                                    @endphp

                                                @if(($answered_option_id!=-1) && (isset($masjid_committee_answer_list[$answered_option_id]['survey_question_answer']) && !empty($masjid_committee_answer_list[$answered_option_id]['survey_question_answer'])))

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
                                                                    <strong>{{\App\System::EnglishToBangla(($q_counter))}}) {{$question->survey_questions_title}}  </strong>
                                                                </td>

                                                                <td style="padding-bottom: 10px;">:</td>
                                                                <td style="padding-bottom: 10px;">
                                                                    {{($answered_option_id!=-1)&&isset($masjid_committee_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_committee_answer_list[$answered_option_id]['survey_question_answer']:''}}
                                                                </td>
                                                            </tr>

                                                    @elseif (isset($question->survey_questions_option_type) && ($question->survey_questions_option_type=='multiple'))

                                                            @php
                                                                $answer_count = \App\Model\MasjidSurveyQuestionAnswer::getMultipleTypeQuestionAnswerCount($masjid_info->masjid_registration_no,$question->question_id);

                                                            @endphp

                                                            @if(($multi>1) && in_array($question->question_id,$multi_set))
                                                                @php
                                                                $multi_ans_list[]= ($answered_option_id!=-1) && isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer']) ?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:'';
                                                                $multi_set[]=$question->question_id;
                                                                @endphp

                                                            @else
                                                                @if($multi==1 &&empty($multi_set))
                                                                    @php
                                                                    $q_counter++;
                                                                    $multi_ans_list[]= ($answered_option_id!=-1) && isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer']) ?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:'';
                                                                        $multi++;
                                                                        $multi_set[]=$question->question_id;
                                                                    @endphp
                                                                @endif
                                                            @endif

                                                            @if($answer_count !=0 && count($multi_ans_list)==$answer_count)
                                                                <tr><td colspan="3">&nbsp;</td></tr>
                                                                <tr>
                                                                    <td style="padding-bottom: 10px;" width="250px"><strong>{{\App\System::EnglishToBangla(($q_counter))}} ) {{$question->survey_questions_title}} </strong></td>
                                                                    <td style="padding-bottom: 10px;" width="30px">:</td>
                                                                    <td style="padding-bottom: 10px;">{{implode(',',$multi_ans_list)}}</td>
                                                                </tr>
                                                            @endif

                                                    @else

                                                        @if(isset($question->option_value_type) && ($question->option_value_type=='plain') && ($question->is_others!=1))

                                                            <tr><td colspan="3">&nbsp;</td></tr>
                                                            <tr>
                                                                <td style="padding-bottom: 10px;" width="310px"> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}</td>
                                                                <td style="padding-bottom: 10px;">:</td>
                                                                <td style="padding-bottom: 10px;" >
                                                                    {{($answered_option_id!=-1)&&isset($masjid_committee_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_committee_answer_list[$answered_option_id]['survey_question_answer']:''}}
                                                                </td>
                                                            </tr>

                                                        @elseif($question->is_others==1)

                                                            @if(isset($masjid_committee_answer_list[$answered_option_id]['survey_question_answer']) && !empty($masjid_committee_answer_list[$answered_option_id]['survey_question_answer']))
                                                                @php
                                                                    $q_counter++;
                                                                @endphp
                                                                <tr><td colspan="3">&nbsp;</td></tr>
                                                                <tr>
                                                                    <td style="padding-bottom: 10px;" width="250px"><strong>{{\App\System::EnglishToBangla(($q_counter))}} ) {{$question->survey_questions_title}} </strong></td>
                                                                    <td style="padding-bottom: 10px;" width="30px">:</td>
                                                                    <td style="padding-bottom: 10px;">{{($answered_option_id!=-1)&&isset($masjid_committee_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_committee_answer_list[$answered_option_id]['survey_question_answer']:''}}</td>
                                                                </tr>

                                                            @endif

                                                        @else

                                                            @if(isset($masjid_committee_answer_list[$answered_option_id]['survey_question_answer']) && !empty($masjid_committee_answer_list[$answered_option_id]['survey_question_answer']))

                                                                @php
                                                                    $text = isset($question->survey_questions_title)? $question->survey_questions_title : '';
                                                                    $answer = ($answered_option_id!=-1)&&isset($masjid_committee_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_committee_answer_list[$answered_option_id]['survey_question_answer']:'';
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
                                                                        <td style="padding-bottom: 10px;">{{($answered_option_id!=-1)&&isset($masjid_committee_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_committee_answer_list[$answered_option_id]['survey_question_answer']:''}}</td>
                                                                    </tr>

                                                                @endif

                                                            @endif


                                                        @endif

                                                    @endif

                                                @endif


                                                @endforeach

                                            @endforeach

                                        @endif


                                        <tr><td colspan="3">&nbsp;</td></tr>
                                        <tr>
                                            <td style="padding-bottom: 10px;" width="250px">
                                                <strong>ব্যাংক হিসাব নাম</strong>
                                            </td>
                                            <td style="padding-bottom: 10px;" width="30px">:</td>
                                            <td style="padding-bottom: 10px;">
                                                {{isset($masjid_info->masjid_bank_acc_name)? $masjid_info->masjid_bank_acc_name :''}}
                                            </td>
                                        </tr>
                                        <tr><td colspan="3">&nbsp;</td></tr>
                                        <tr>
                                            <td style="padding-bottom: 10px;" width="250px">
                                                <strong>ব্যাংক হিসাব নম্বর</strong>
                                            </td>
                                            <td style="padding-bottom: 10px;" width="30px">:</td>
                                            <td style="padding-bottom: 10px;">
                                                {{isset($masjid_info->masjid_bank_acc_number)? $masjid_info->masjid_bank_acc_number :''}}
                                            </td>
                                        </tr>
                                        <tr><td colspan="3">&nbsp;</td></tr>
                                        <tr>
                                            <td style="padding-bottom: 10px;" width="250px">
                                                <strong>ব্যাংকের নাম</strong>
                                            </td>
                                            <td style="padding-bottom: 10px;" width="30px">:</td>
                                            <td style="padding-bottom: 10px;">
                                                {{isset($masjid_info->masjid_bank_name)? $masjid_info->masjid_bank_name :''}}
                                            </td>
                                        </tr>
                                        <tr><td colspan="3">&nbsp;</td></tr>
                                        <tr>
                                            <td style="padding-bottom: 10px;" width="250px">
                                                <strong>ব্যাংকের শাখার নাম</strong>
                                            </td>
                                            <td style="padding-bottom: 10px;" width="30px">:</td>
                                            <td style="padding-bottom: 10px;">
                                                {{isset($masjid_info->masjid_bank_branch_name)? $masjid_info->masjid_bank_branch_name :''}}
                                            </td>
                                        </tr>
            

                                        <tr><td colspan="3">&nbsp;</td></tr>
                                        <tr>
                                            <td style="padding-bottom: 10px;" width="250px">
                                                <strong>তথ্য প্রদানকারীর নাম</strong>
                                            </td>
                                            <td style="padding-bottom: 10px;" width="30px">:</td>
                                            <td style="padding-bottom: 10px;">
                                                {{isset($masjid_info->masjid_info_provider_name)? $masjid_info->masjid_info_provider_name :''}}
                                            </td>
                                        </tr>
                                        <tr><td colspan="3">&nbsp;</td></tr>
                                        <tr>
                                            <td style="padding-bottom: 10px;" width="250px">
                                                <strong>তথ্য প্রদানকারীর মোবাইল ফোন নম্বর</strong>
                                            </td>
                                            <td style="padding-bottom: 10px;" width="30px">:</td>
                                            <td style="padding-bottom: 10px;">
                                                {{isset($masjid_info->masjid_info_provider_mobile)? $masjid_info->masjid_info_provider_mobile :''}}
                                            </td>
                                        </tr>
                                        <tr><td colspan="3">&nbsp;</td></tr>
                                        <tr>
                                            <td style="padding-bottom: 10px;" width="250px">
                                                <strong>তথ্য প্রদানকারীর পরিচিতি নাম্বার</strong>
                                            </td>
                                            <td style="padding-bottom: 10px;" width="30px">:</td>
                                            <td style="padding-bottom: 10px;">
                                                {{isset($masjid_info->masjid_info_provider_nid)? $masjid_info->masjid_info_provider_nid :''}}
                                            </td>
                                        </tr>
                                        <tr><td colspan="3">&nbsp;</td></tr>
                                        <tr>
                                            <td style="padding-bottom: 10px;" width="250px">
                                                <strong>তথ্য প্রদানকারীর ঠিকানা</strong>
                                            </td>
                                            <td style="padding-bottom: 10px;" width="30px">:</td>
                                            <td style="padding-bottom: 10px;">
                                                {{isset($masjid_info->masjid_info_provider_address)? $masjid_info->masjid_info_provider_address :''}}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="3"></td>
                                        </tr>
                                    </table>
                                    <br/><br/><br/>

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

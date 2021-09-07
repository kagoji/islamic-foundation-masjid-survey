<!doctype html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport"
              content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>মসজিদ সম্পর্কিত তথ্য</title>
    </head>
    
    <body onload="window.print();">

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

                        @endforeach

                    @endforeach

                @endif


                <tr>
                    <td style="padding-bottom: 10px;" colspan="3">
                        <center><h2>মসজিদের জনবল সম্পর্কিত তথ্য</h2></center>
                    </td>
                </tr>


                @if(isset($masjid_staff_collection) && count($masjid_staff_collection)>0)

                    @foreach($masjid_staff_collection as $node => $question_set)

                        @foreach($question_set as $key => $question)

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
                                                <strong>{{\App\System::EnglishToBangla(($q_counter))}} ) {{$question->survey_questions_title}}  </strong>
                                            </td>

                                            <td style="padding-bottom: 10px;">:</td>
                                            <td style="padding-bottom: 10px;">
                                                {{($answered_option_id!=-1)&&isset($masjid_staff_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_staff_answer_list[$answered_option_id]['survey_question_answer']:''}}
                                            </td>
                                        </tr>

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

                 <tr>
                    <td style="padding-bottom: 10px;" colspan="3">
                        <center><h2>মসজিদের খতিব সম্পর্কিত সম্পর্কিত তথ্য</h2></center>
                    </td>
                </tr>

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

                 <tr>
                    <td style="padding-bottom: 10px;" colspan="3">
                        <center><h2>মসজিদের ইমাম সম্পর্কিত তথ্য</h2></center>
                    </td>
                </tr>

                @if(isset($masjid_imam_collection) && count($masjid_imam_collection)>0)

                    @foreach($masjid_imam_collection as $node => $question_set)

                        @foreach($question_set as $key => $question)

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
                                                <strong>{{\App\System::EnglishToBangla(($q_counter))}} ) {{$question->survey_questions_title}}  </strong>
                                            </td>

                                            <td style="padding-bottom: 10px;">:</td>
                                            <td style="padding-bottom: 10px;">
                                                {{($answered_option_id!=-1)&&isset($masjid_imam_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_imam_answer_list[$answered_option_id]['survey_question_answer']:''}}
                                            </td>
                                        </tr>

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

                 <tr>
                    <td style="padding-bottom: 10px;" colspan="3">
                        <center><h2>মসজিদের মুয়াজ্জিন সম্পর্কিত তথ্য</h2></center>
                    </td>
                </tr>

                @if(isset($masjid_muazzin_collection) && count($masjid_muazzin_collection)>0)

                    @foreach($masjid_muazzin_collection as $node => $question_set)

                        @foreach($question_set as $key => $question)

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
                                                <strong>{{\App\System::EnglishToBangla(($q_counter))}} ) {{$question->survey_questions_title}}  </strong>
                                            </td>

                                            <td style="padding-bottom: 10px;">:</td>
                                            <td style="padding-bottom: 10px;">
                                                {{($answered_option_id!=-1)&&isset($masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer']:''}}
                                            </td>
                                        </tr>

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


                 <tr>
                    <td style="padding-bottom: 10px;" colspan="3">
                        <center><h2>মসজিদ পরিচালনা কমিটি সম্পর্কিত তথ্য</h2></center>
                    </td>
                </tr>

                @if(isset($masjid_committee_collection) && count($masjid_committee_collection)>0)

                    @foreach($masjid_committee_collection as $node => $question_set)

                        @foreach($question_set as $key => $question)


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
                                            <strong>{{\App\System::EnglishToBangla(($q_counter))}} ) {{$question->survey_questions_title}}  </strong>
                                        </td>

                                        <td style="padding-bottom: 10px;">:</td>
                                        <td style="padding-bottom: 10px;">
                                            {{($answered_option_id!=-1)&&isset($masjid_committee_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_committee_answer_list[$answered_option_id]['survey_question_answer']:''}}
                                        </td>
                                    </tr>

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

    </body>
</html>
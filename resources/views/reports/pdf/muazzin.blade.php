<!doctype html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport"
              content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>মুয়াজ্জিন সম্পর্কিত তথ্য</title>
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
                        <h1>মসজিদ জরিপ</h1>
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
            <br>
            <br>
            <br>

            <table width="100%">
                <tr>
                    <td style="padding-bottom: 10px;" width="310px">
                        <strong>{{\App\System::EnglishToBangla(($q_counter))}}) মসজিদের রেজিস্ট্রেশন নম্বর</strong>
                    </td>
                    <td style="padding-bottom: 10px;">:</td>
                    <td style="padding-bottom: 10px;">
                        <input type="text"
                               style="width: 100%; padding: 5px 10px; border: none; border-bottom: 1px dashed #9a9a9a; outline: none;box-shadow: none;"name="masjid_registration_no" value="{{isset($masjid_info->masjid_registration_no)? \App\System::EnglishToBangla(($masjid_info->masjid_registration_no)) :''}}">
                    </td>
                </tr>

                @if(isset($masjid_profile_collection) && count($masjid_profile_collection)>0)

                    @foreach($masjid_profile_collection as $node => $question_set)

                        @foreach($question_set as $key => $question)

                            @if(($question->survey_questions_title == "মসজিদের ঠিকানা") || ($question->survey_questions_title == "মসজিদের নাম (ইংরেজি)" || $question->survey_questions_title == "মসজিদের নাম (বাংলা)"))

                                @php
                                    $answered_option_id = \App\System::MultiArraySerach($question->question_option_id,'answer_option_id',$masjid_profile_answer_list);

                                @endphp


                                {{--Question Related Information--}}
                                @if($key==0)
                                    @if(isset($question->survey_questions_option_type) && ($question->survey_questions_option_type !='plaintext'))
                                        <tr>
                                            <td style="padding-bottom: 10px;" colspan="3">
                                                <strong>{{\App\System::EnglishToBangla(($q_counter+1))}} ) {{$question->survey_questions_title}} </strong>
                                            </td>
                                        </tr>

                                    @endif
                                    @php
                                        $q_counter++;
                                    @endphp
                                @endif

                                @if(isset($question->survey_questions_option_type) && ($question->survey_questions_option_type=='plaintext'))

                                        <tr>
                                            <td style="padding-bottom: 10px;" width="310px">
                                                <strong>{{\App\System::EnglishToBangla(($q_counter))}}) {{$question->survey_questions_title}}  </strong>
                                            </td>

                                            <td style="padding-bottom: 10px;">:</td>
                                            <td style="padding-bottom: 10px;">
                                                <input type="text" style="width: 100%; padding: 5px 10px; border: none; border-bottom: 1px dashed #9a9a9a; outline: none;box-shadow: none;" name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]" value="{{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:''}}">
                                            </td>
                                        </tr>

                                @else

                                    @if(isset($question->option_value_type) && ($question->option_value_type=='plain') && ($question->is_others!=1))

                                        <tr>
                                            <td style="padding-bottom: 10px;" width="310px"> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}</td>
                                            <td style="padding-bottom: 10px;">:</td>
                                            <td style="padding-bottom: 10px;" >
                                                <input type="text" style="width: 100%; padding: 5px 10px; border: none; border-bottom: 1px dashed #9a9a9a; outline: none;box-shadow: none;"  name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]" value="{{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:''}}">
                                            </td>
                                        </tr>

                                    @elseif($question->is_others==1)


                                        <tr>

                                            <td style="padding-bottom: 10px;"  colspan="3"> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;

                                                <label class="radio-inline">

                                                    <input type="radio" class="green" name="survey_question_answer_with_option_{{$question->survey_questions_id}}" value="{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}_{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['answer_option_id'])&&($masjid_profile_answer_list[$answered_option_id]['answer_option_id']==$question->question_option_id)?'checked':''}} >
                                                    {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}
                                                </label><input type="text" name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]" value="{{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:''}}">
                                            </td>
                                        </tr>


                                    @else


                                        <tr>
                                            <td style="padding-bottom: 10px;"  colspan="3"> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                                                <input type="radio" id="jame"name="survey_question_answer_with_option_{{$question->survey_questions_id}}" value="{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}_{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['answer_option_id'])&&($masjid_profile_answer_list[$answered_option_id]['answer_option_id']==$question->question_option_id)?'checked':''}}>  
                                                <label style="cursor: pointer;"  for="{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}_{{$question->question_option_id}}">{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}</label>
                                            </td>

                                        </tr>

                                    @endif

                                @endif

                            @endif


                        @endforeach

                    @endforeach

                @endif

                @if(isset($masjid_muazzin_collection) && count($masjid_muazzin_collection)>0)

                    @foreach($masjid_muazzin_collection as $node => $question_set)

                        @foreach($question_set as $key => $question)

                            @php
                                $answered_option_id = \App\System::MultiArraySerach($question->question_option_id,'answer_option_id',$masjid_muazzin_answer_list);

                            @endphp


                            {{--Question Related Information--}}
                            @if($key==0)
                                @if(isset($question->survey_questions_option_type) && ($question->survey_questions_option_type !='plaintext'))
                                    <tr>
                                        <td style="padding-bottom: 10px;" colspan="3">
                                            <strong>{{\App\System::EnglishToBangla(($q_counter+1))}} ) {{$question->survey_questions_title}} </strong>
                                        </td>
                                    </tr>

                                @endif
                                @php
                                    $q_counter++;
                                @endphp
                            @endif

                            @if(isset($question->survey_questions_option_type) && ($question->survey_questions_option_type=='plaintext'))

                                    <tr>
                                        <td style="padding-bottom: 10px;" width="310px">
                                            <strong>{{\App\System::EnglishToBangla(($q_counter))}}) {{$question->survey_questions_title}}  </strong>
                                        </td>

                                        <td style="padding-bottom: 10px;">:</td>
                                        <td style="padding-bottom: 10px;">
                                            <input type="text" style="width: 100%; padding: 5px 10px; border: none; border-bottom: 1px dashed #9a9a9a; outline: none;box-shadow: none;" name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]" value="{{($answered_option_id!=-1)&&isset($masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer']:''}}">
                                        </td>
                                    </tr>

                            @else

                                @if(isset($question->option_value_type) && ($question->option_value_type=='plain') && ($question->is_others!=1))

                                    <tr>
                                        <td style="padding-bottom: 10px;" width="310px"> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}</td>
                                        <td style="padding-bottom: 10px;">:</td>
                                        <td style="padding-bottom: 10px;" >
                                            <input type="text" style="width: 100%; padding: 5px 10px; border: none; border-bottom: 1px dashed #9a9a9a; outline: none;box-shadow: none;"  name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]" value="{{($answered_option_id!=-1)&&isset($masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer']:''}}">
                                        </td>
                                    </tr>

                                @elseif($question->is_others==1)


                                    <tr>

                                        <td style="padding-bottom: 10px;"  colspan="3"> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;

                                            <label class="radio-inline">

                                                <input type="radio" class="green" name="survey_question_answer_with_option_{{$question->survey_questions_id}}" value="{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}_{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($masjid_muazzin_answer_list[$answered_option_id]['answer_option_id'])&&($masjid_muazzin_answer_list[$answered_option_id]['answer_option_id']==$question->question_option_id)?'checked':''}} >
                                                {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}
                                            </label><input type="text" name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]" value="{{($answered_option_id!=-1)&&isset($masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer']:''}}">
                                        </td>
                                    </tr>


                                @else


                                    <tr>
                                        <td style="padding-bottom: 10px;"  colspan="3"> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                                            <input type="radio" id="jame"name="survey_question_answer_with_option_{{$question->survey_questions_id}}" value="{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}_{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($masjid_muazzin_answer_list[$answered_option_id]['answer_option_id'])&&($masjid_muazzin_answer_list[$answered_option_id]['answer_option_id']==$question->question_option_id)?'checked':''}}>  
                                            <label style="cursor: pointer;"  for="{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}_{{$question->question_option_id}}">{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}</label>
                                        </td>

                                    </tr>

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

    </body>
</html>
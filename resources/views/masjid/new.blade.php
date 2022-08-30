@extends('layout.master')
@section('Css')
    <style>
        .mainBody .container {
            max-width: 1170px !important;
        }
    </style>

@endsection
@section('content')
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css"> -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css">
    <link rel="stylesheet" href="{{asset('/masjid/font/stylesheet.css')}}">
    <link rel="stylesheet" href="{{asset('/masjid/css/style.css')}}">
    <div class="mainBody">
        <div class="container">
            <a href="{{url($prefix.'/single/masjid/details/pdf/'.base64_encode($masjid_info->id))}}" class="printBtn" style="float: right;font-size: 22px;"  target="_blank">
                <i class="fa fa-print"></i>
            </a>
        </div>

        <div class="mosqHeader border-bottom">
            <div class="container">
                <div class="row">
                    <div class="col-xs-12">
                        <div class="mosqHeaderLog text-center">
                            <img src="{{asset('img/logo.png')}}" alt="logo" class="img-responsive">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="secPad">
            <div class="mosqueMainBody">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div class="mosqueInfoTop row">
                                <div class="mosqueProfileImg col-md-4">
                                    <div class="mosqueProfileImgInner text-center">
                                        @if(isset($masjid_info->masjid_image) && $masjid_info->masjid_image != '')
                                            <img src="{{asset($masjid_info->masjid_image)}}" alt="mosq" class="img-responsive">
                                        @else
                                            <img src="{{asset('img/mosq.png')}}" alt="mosq" class="img-responsive">
                                        @endif
                                    </div>
                                </div>


                                @if(isset($masjid_profile_collection) && count($masjid_profile_collection)>0)

                                    @foreach($masjid_profile_collection as $node => $question_set)

                                        @foreach($question_set as $key => $question)

                                            @php

                                                $answered_option_id = \App\System::MultiArraySerach($question->question_option_id,'answer_option_id',$masjid_profile_answer_list);

                                                $questions_title = isset($question->survey_questions_title)? $question->survey_questions_title : '';
                                                $questions_option = isset($question->survey_questions_option)?$question->survey_questions_option:'';

                                                //if($questions_title == "মসজিদের নাম (ইংরেজি)" || $questions_title == "মসজিদের নাম (বাংলা)"){
                                                if( $questions_title == "মসজিদের নাম (ইংরেজি)"){
                                                    $mosjid_name = ($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:'';
                                                }
                                                if( $questions_title == "মসজিদের নাম (বাংলা)"){
                                                    $mosjid_name_bn = ($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:'';
                                                }

                                                if($questions_title == "মসজিদ প্রতিষ্ঠার সন"){
                                                    $foundation_year = ($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:'';
                                                }

                                                if(($questions_title == "মসজিদের ঠিকানা") && ($questions_option == "গ্রামঃ")){
                                                    $village = ($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:'';
                                                }

                                                if(($questions_title == "মসজিদের ঠিকানা") && ($questions_option == "ডাকঘরঃ")){
                                                    $post = ($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:'';
                                                }

                                                if(($questions_title == "মসজিদের ঠিকানা") && ($questions_option == "ইউনিয়ন/ওয়ার্ডঃ")){
                                                    $union = ($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:'';
                                                }

                                                if(($questions_title == "মসজিদের ঠিকানা") && ($questions_option == "উপজেলাঃ")){
                                                    $upazila = ($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:'';
                                                }

                                                if(($questions_title == "মসজিদের ঠিকানা") && ($questions_option == "জেলাঃ")){
                                                    $district = ($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:'';
                                                }

                                            @endphp

                                        @endforeach

                                    @endforeach

                                @endif

                                <div class="mosqueInfo col-md-8">
                                    <div class="infoInner">
                                        <p class="mosqName"><i class="fa fa-paper-plane"></i>নাম (ইংরেজি): {{isset($mosjid_name)? ($mosjid_name) :''}}</p>
                                        <p class="mosqName"><i class="fa fa-paper-plane-o"></i>নাম (বাংলা): {{isset($mosjid_name_bn)? ($mosjid_name_bn) :''}}</p>
                                        <p><i class="fa fa-map-marker"></i>গ্রামঃ - {{isset($village)? ($village) :''}}, ইউনিয়ন/ওয়ার্ড - {{isset($union)? ($union) :''}},  ডাকঘরঃ- {{isset($post)? ($post) :''}}, উপজেলাঃ - {{isset($upazila)? ($upazila) :''}}, জেলাঃ - {{isset($district)? ($district) :''}} </p>
                                        <p><i class="fa fa-book"></i>মসজিদের রেজিস্ট্রেশন নম্বরঃ - <b>{{isset($masjid_info->masjid_registration_no)? ($masjid_info->masjid_registration_no) :''}}</b></p>
                                        <p><i class="fa fa-address-book"></i> মসজিদ প্রতিষ্ঠার সনঃ - <b>{{isset($foundation_year)? ($foundation_year) :''}}</b></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <h3 class="secTitle"> মসজিদ সম্পর্কিত তথ্য </h3>
                        </div>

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
                                        $survey_questions_title = isset($question->survey_questions_title)? $question->survey_questions_title : '';

                                    @endphp

                                    @if(($survey_questions_title == "মসজিদের নাম (ইংরেজি)" || $survey_questions_title == "মসজিদের নাম (বাংলা)") || ($survey_questions_title =="মসজিদের ঠিকানা") || ($survey_questions_title =="মসজিদ প্রতিষ্ঠার সন"))

                                    @else


                                        @if(isset($question->survey_questions_option_type) && ($question->survey_questions_option_type=='plaintext'))


                                            <div class="col-md-4 col-sm-12 col-12">
                                                <div class="mosqueProfileInfo">
                                                    <div class="mosqueProfileInfoInner">
                                                        <div class="infoItem mb-3">
                                                            <label>{{$question->survey_questions_title}}</label>
                                                            <div class="infoData form-control">{{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:''}}</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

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
                                                    $multi_ans_list[]= ($answered_option_id!=-1) && isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer']) ?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:'';
                                                        $multi++;
                                                        $multi_set[]=$question->question_id;
                                                    @endphp
                                                @endif
                                            @endif

                                            @if($answer_count !=0 && count($multi_ans_list)==$answer_count)

                                                <div class="col-md-4 col-sm-12 col-12">
                                                    <div class="mosqueProfileInfo">
                                                        <div class="mosqueProfileInfoInner">
                                                            <div class="infoItem mb-3">
                                                                <label>{{$question->survey_questions_title}}</label>
                                                                <div class="infoData form-control">{{implode(',',$multi_ans_list)}}</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            @endif


                                        @else

                                            @if(isset($question->option_value_type) && ($question->option_value_type=='plain') && ($question->is_others!=1))

                                                <div class="col-md-4 col-sm-12 col-12">
                                                    <div class="mosqueProfileInfo">
                                                        <div class="mosqueProfileInfoInner">
                                                            <div class="infoItem mb-3">
                                                                <label>{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}</label>
                                                                <div class="infoData form-control">{{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:''}}</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            @elseif($question->is_others==1)


                                                @if(isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer']) && !empty($masjid_profile_answer_list[$answered_option_id]['survey_question_answer']))

                                                    <div class="col-md-4 col-sm-12 col-12">
                                                        <div class="mosqueProfileInfo">
                                                            <div class="mosqueProfileInfoInner">
                                                                <div class="infoItem mb-3">
                                                                    <label>{{$question->survey_questions_title}}</label>
                                                                    <div class="infoData form-control">{{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:''}}</div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                @endif

                                            @else

                                                @if(isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer']) && !empty($masjid_profile_answer_list[$answered_option_id]['survey_question_answer']))

                                                    <div class="col-md-4 col-sm-12 col-12">
                                                        <div class="mosqueProfileInfo">
                                                            <div class="mosqueProfileInfoInner">
                                                                <div class="infoItem mb-3">
                                                                    <label>{{$question->survey_questions_title}}</label>
                                                                    <div class="infoData form-control">{{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:''}}</div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                @endif

                                            @endif

                                        @endif

                                    @endif


                                @endforeach

                            @endforeach

                        @endif

                    </div>
                </div>
            </div>
        </div>

        <div class="secPad bgGray">
            <div class="mosqueMainBody">
                <div class="container">
                    <div class="row">


                        @if(isset($masjid_staff_collection) && count($masjid_staff_collection)>0)

                            <div class="col-12">
                                <h3 class="secTitle"> মসজিদের জনবল সম্পর্কিত তথ্য </h3>
                            </div>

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
                                        $survey_questions_title = isset($question->survey_questions_title)? $question->survey_questions_title : '';

                                    @endphp


                                    @if(isset($question->survey_questions_option_type) && ($question->survey_questions_option_type=='plaintext'))


                                        <div class="col-md-4 col-sm-12 col-12">
                                            <div class="mosqueProfileInfo">
                                                <div class="mosqueProfileInfoInner">
                                                    <div class="infoItem mb-3">
                                                        <label>{{$question->survey_questions_title}}</label>
                                                        <div class="infoData form-control">{{($answered_option_id!=-1)&&isset($masjid_staff_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_staff_answer_list[$answered_option_id]['survey_question_answer']:''}}</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    @elseif (isset($question->survey_questions_option_type) && ($question->survey_questions_option_type=='multiple'))

                                        @php
                                            $answer_count = \App\Model\MasjidSurveyQuestionAnswer::getMultipleTypeQuestionAnswerCount($masjid_info->masjid_registration_no,$question->question_id);

                                        @endphp

                                        @if(($multi>1) && in_array($question->question_id,$multi_set))
                                            @php
                                            $multi_ans_list[]= ($answered_option_id!=-1) && isset($masjid_staff_answer_list[$answered_option_id]['survey_question_answer']) ?$masjid_staff_answer_list[$answered_option_id]['survey_question_answer']:'';
                                            $multi_set[]=$question->question_id;
                                            @endphp

                                        @else
                                            @if($multi==1 &&empty($multi_set))
                                                @php
                                                $multi_ans_list[]= ($answered_option_id!=-1) && isset($masjid_staff_answer_list[$answered_option_id]['survey_question_answer']) ?$masjid_staff_answer_list[$answered_option_id]['survey_question_answer']:'';
                                                    $multi++;
                                                    $multi_set[]=$question->question_id;
                                                @endphp
                                            @endif
                                        @endif

                                        @if($answer_count !=0 && count($multi_ans_list)==$answer_count)

                                            <div class="col-md-4 col-sm-12 col-12">
                                                <div class="mosqueProfileInfo">
                                                    <div class="mosqueProfileInfoInner">
                                                        <div class="infoItem mb-3">
                                                            <label>{{$question->survey_questions_title}}</label>
                                                            <div class="infoData form-control">{{implode(',',$multi_ans_list)}}</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        @endif


                                    @else

                                        @if(isset($question->option_value_type) && ($question->option_value_type=='plain') && ($question->is_others!=1))

                                            <div class="col-md-4 col-sm-12 col-12">
                                                <div class="mosqueProfileInfo">
                                                    <div class="mosqueProfileInfoInner">
                                                        <div class="infoItem mb-3">
                                                            <label>{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}</label>
                                                            <div class="infoData form-control">{{($answered_option_id!=-1)&&isset($masjid_staff_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_staff_answer_list[$answered_option_id]['survey_question_answer']:''}}</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        @elseif($question->is_others==1)


                                            @if(isset($masjid_staff_answer_list[$answered_option_id]['survey_question_answer']) && !empty($masjid_staff_answer_list[$answered_option_id]['survey_question_answer']))

                                                <div class="col-md-4 col-sm-12 col-12">
                                                    <div class="mosqueProfileInfo">
                                                        <div class="mosqueProfileInfoInner">
                                                            <div class="infoItem mb-3">
                                                                <label>{{$question->survey_questions_title}}</label>
                                                                <div class="infoData form-control">{{($answered_option_id!=-1)&&isset($masjid_staff_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_staff_answer_list[$answered_option_id]['survey_question_answer']:''}}</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            @endif

                                        @else

                                            @if(isset($masjid_staff_answer_list[$answered_option_id]['survey_question_answer']) && !empty($masjid_staff_answer_list[$answered_option_id]['survey_question_answer']))

                                                <div class="col-md-4 col-sm-12 col-12">
                                                    <div class="mosqueProfileInfo">
                                                        <div class="mosqueProfileInfoInner">
                                                            <div class="infoItem mb-3">
                                                                <label>{{$question->survey_questions_title}}</label>
                                                                <div class="infoData form-control">{{($answered_option_id!=-1)&&isset($masjid_staff_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_staff_answer_list[$answered_option_id]['survey_question_answer']:''}}</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            @endif

                                        @endif

                                    @endif


                                @endforeach

                            @endforeach

                        @endif

                    </div>
                </div>
            </div>
        </div>

        <div class="secPad">
            <div class="mosqueMainBody">
                <div class="container">
                    <div class="row">

                        @if(isset($masjid_khatib_collection) && count($masjid_khatib_collection)>0)

                            <div class="col-12">
                                <h3 class="secTitle"> মসজিদের খতিব সম্পর্কিত সম্পর্কিত তথ্য</h3>
                            </div>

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
                                        $survey_questions_title = isset($question->survey_questions_title)? $question->survey_questions_title : '';

                                    @endphp


                                    @if(isset($question->survey_questions_option_type) && ($question->survey_questions_option_type=='plaintext'))


                                        <div class="col-md-4 col-sm-12 col-12">
                                            <div class="mosqueProfileInfo">
                                                <div class="mosqueProfileInfoInner">
                                                    <div class="infoItem mb-3">
                                                        <label>{{$question->survey_questions_title}}</label>
                                                        <div class="infoData form-control">{{($answered_option_id!=-1) && isset($masjid_khatib_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_khatib_answer_list[$answered_option_id]['survey_question_answer']:''}}</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    @elseif (isset($question->survey_questions_option_type) && ($question->survey_questions_option_type=='multiple'))

                                        @php
                                            $answer_count = \App\Model\MasjidSurveyQuestionAnswer::getMultipleTypeQuestionAnswerCount($masjid_info->masjid_registration_no,$question->question_id);

                                        @endphp

                                        @if(($multi>1) && in_array($question->question_id,$multi_set))
                                            @php
                                            $multi_ans_list[]= ($answered_option_id!=-1) && isset($masjid_khatib_answer_list[$answered_option_id]['survey_question_answer']) ?$masjid_khatib_answer_list[$answered_option_id]['survey_question_answer']:'';
                                            $multi_set[]=$question->question_id;
                                            @endphp

                                        @else
                                            @if($multi==1 &&empty($multi_set))
                                                @php
                                                $multi_ans_list[]= ($answered_option_id!=-1) && isset($masjid_khatib_answer_list[$answered_option_id]['survey_question_answer']) ?$masjid_khatib_answer_list[$answered_option_id]['survey_question_answer']:'';
                                                    $multi++;
                                                    $multi_set[]=$question->question_id;
                                                @endphp
                                            @endif
                                        @endif

                                        @if($answer_count !=0 && count($multi_ans_list)==$answer_count)

                                            <div class="col-md-4 col-sm-12 col-12">
                                                <div class="mosqueProfileInfo">
                                                    <div class="mosqueProfileInfoInner">
                                                        <div class="infoItem mb-3">
                                                            <label>{{$question->survey_questions_title}}</label>
                                                            <div class="infoData form-control">{{implode(',',$multi_ans_list)}}</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        @endif


                                    @else

                                        @if(isset($question->option_value_type) && ($question->option_value_type=='plain') && ($question->is_others!=1))

                                            <div class="col-md-4 col-sm-12 col-12">
                                                <div class="mosqueProfileInfo">
                                                    <div class="mosqueProfileInfoInner">
                                                        <div class="infoItem mb-3">
                                                            <label>{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}</label>
                                                            <div class="infoData form-control">{{($answered_option_id!=-1)&&isset($masjid_khatib_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_khatib_answer_list[$answered_option_id]['survey_question_answer']:''}}</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        @elseif($question->is_others==1)


                                            @if(isset($masjid_khatib_answer_list[$answered_option_id]['survey_question_answer']) && !empty($masjid_khatib_answer_list[$answered_option_id]['survey_question_answer']))

                                                <div class="col-md-4 col-sm-12 col-12">
                                                    <div class="mosqueProfileInfo">
                                                        <div class="mosqueProfileInfoInner">
                                                            <div class="infoItem mb-3">
                                                                <label>{{$question->survey_questions_title}}</label>
                                                                <div class="infoData form-control">{{($answered_option_id!=-1)&&isset($masjid_khatib_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_khatib_answer_list[$answered_option_id]['survey_question_answer']:''}}</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            @endif

                                        @else

                                            @if(isset($masjid_khatib_answer_list[$answered_option_id]['survey_question_answer']) && !empty($masjid_khatib_answer_list[$answered_option_id]['survey_question_answer']))

                                                <div class="col-md-4 col-sm-12 col-12">
                                                    <div class="mosqueProfileInfo">
                                                        <div class="mosqueProfileInfoInner">
                                                            <div class="infoItem mb-3">
                                                                <label>{{$question->survey_questions_title}}</label>
                                                                <div class="infoData form-control">{{($answered_option_id!=-1)&&isset($masjid_khatib_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_khatib_answer_list[$answered_option_id]['survey_question_answer']:''}}</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            @endif

                                        @endif

                                    @endif


                                @endforeach

                            @endforeach

                        @endif

                    </div>
                </div>
            </div>
        </div>

        <div class="secPad bgGray">
            <div class="mosqueMainBody">
                <div class="container">
                    <div class="row">

                        @if(isset($masjid_imam_collection) && count($masjid_imam_collection)>0)

                            <div class="col-12">
                                <h3 class="secTitle"> মসজিদের ইমাম সম্পর্কিত তথ্য </h3>
                            </div>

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
                                        $survey_questions_title = isset($question->survey_questions_title)? $question->survey_questions_title : '';

                                    @endphp


                                    @if(isset($question->survey_questions_option_type) && ($question->survey_questions_option_type=='plaintext'))


                                        <div class="col-md-4 col-sm-12 col-12">
                                            <div class="mosqueProfileInfo">
                                                <div class="mosqueProfileInfoInner">
                                                    <div class="infoItem mb-3">
                                                        <label>{{$question->survey_questions_title}}</label>
                                                        <div class="infoData form-control">{{($answered_option_id!=-1) && isset($masjid_imam_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_imam_answer_list[$answered_option_id]['survey_question_answer']:''}}</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    @elseif (isset($question->survey_questions_option_type) && ($question->survey_questions_option_type=='multiple'))

                                        @php
                                            $answer_count = \App\Model\MasjidSurveyQuestionAnswer::getMultipleTypeQuestionAnswerCount($masjid_info->masjid_registration_no,$question->question_id);

                                        @endphp

                                        @if(($multi>1) && in_array($question->question_id,$multi_set))
                                            @php
                                            $multi_ans_list[]= ($answered_option_id!=-1) && isset($masjid_imam_answer_list[$answered_option_id]['survey_question_answer']) ?$masjid_imam_answer_list[$answered_option_id]['survey_question_answer']:'';
                                            $multi_set[]=$question->question_id;
                                            @endphp

                                        @else
                                            @if($multi==1 &&empty($multi_set))
                                                @php
                                                $multi_ans_list[]= ($answered_option_id!=-1) && isset($masjid_imam_answer_list[$answered_option_id]['survey_question_answer']) ?$masjid_imam_answer_list[$answered_option_id]['survey_question_answer']:'';
                                                    $multi++;
                                                    $multi_set[]=$question->question_id;
                                                @endphp
                                            @endif
                                        @endif

                                        @if($answer_count !=0 && count($multi_ans_list)==$answer_count)

                                            <div class="col-md-4 col-sm-12 col-12">
                                                <div class="mosqueProfileInfo">
                                                    <div class="mosqueProfileInfoInner">
                                                        <div class="infoItem mb-3">
                                                            <label>{{$question->survey_questions_title}}</label>
                                                            <div class="infoData form-control">{{implode(',',$multi_ans_list)}}</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        @endif


                                    @else

                                        @if(isset($question->option_value_type) && ($question->option_value_type=='plain') && ($question->is_others!=1))

                                            <div class="col-md-4 col-sm-12 col-12">
                                                <div class="mosqueProfileInfo">
                                                    <div class="mosqueProfileInfoInner">
                                                        <div class="infoItem mb-3">
                                                            <label>{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}</label>
                                                            <div class="infoData form-control">{{($answered_option_id!=-1)&&isset($masjid_imam_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_imam_answer_list[$answered_option_id]['survey_question_answer']:''}}</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        @elseif($question->is_others==1)


                                            @if(isset($masjid_imam_answer_list[$answered_option_id]['survey_question_answer']) && !empty($masjid_imam_answer_list[$answered_option_id]['survey_question_answer']))

                                                <div class="col-md-4 col-sm-12 col-12">
                                                    <div class="mosqueProfileInfo">
                                                        <div class="mosqueProfileInfoInner">
                                                            <div class="infoItem mb-3">
                                                                <label>{{$question->survey_questions_title}}</label>
                                                                <div class="infoData form-control">{{($answered_option_id!=-1)&&isset($masjid_imam_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_imam_answer_list[$answered_option_id]['survey_question_answer']:''}}</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            @endif

                                        @else

                                            @if(isset($masjid_imam_answer_list[$answered_option_id]['survey_question_answer']) && !empty($masjid_imam_answer_list[$answered_option_id]['survey_question_answer']))

                                                <div class="col-md-4 col-sm-12 col-12">
                                                    <div class="mosqueProfileInfo">
                                                        <div class="mosqueProfileInfoInner">
                                                            <div class="infoItem mb-3">
                                                                <label>{{$question->survey_questions_title}}</label>
                                                                <div class="infoData form-control">{{($answered_option_id!=-1)&&isset($masjid_imam_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_imam_answer_list[$answered_option_id]['survey_question_answer']:''}}</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            @endif

                                        @endif

                                    @endif


                                @endforeach

                            @endforeach

                        @endif

                    </div>
                </div>
            </div>
        </div>


        <div class="secPad">
            <div class="mosqueMainBody">
                <div class="container">
                    <div class="row">

                        @if(isset($masjid_muazzin_collection) && count($masjid_muazzin_collection)>0)

                            <div class="col-12">
                                <h3 class="secTitle"> মসজিদের মুয়াজ্জিন সম্পর্কিত তথ্য </h3>
                            </div>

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
                                        $survey_questions_title = isset($question->survey_questions_title)? $question->survey_questions_title : '';

                                    @endphp


                                    @if(isset($question->survey_questions_option_type) && ($question->survey_questions_option_type=='plaintext'))


                                        <div class="col-md-4 col-sm-12 col-12">
                                            <div class="mosqueProfileInfo">
                                                <div class="mosqueProfileInfoInner">
                                                    <div class="infoItem mb-3">
                                                        <label>{{$question->survey_questions_title}}</label>
                                                        <div class="infoData form-control">{{($answered_option_id!=-1) && isset($masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer']:''}}</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    @elseif (isset($question->survey_questions_option_type) && ($question->survey_questions_option_type=='multiple'))

                                        @php
                                            $answer_count = \App\Model\MasjidSurveyQuestionAnswer::getMultipleTypeQuestionAnswerCount($masjid_info->masjid_registration_no,$question->question_id);

                                        @endphp

                                        @if(($multi>1) && in_array($question->question_id,$multi_set))
                                            @php
                                            $multi_ans_list[]= ($answered_option_id!=-1) && isset($masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer']) ?$masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer']:'';
                                            $multi_set[]=$question->question_id;
                                            @endphp

                                        @else
                                            @if($multi==1 &&empty($multi_set))
                                                @php
                                                $multi_ans_list[]= ($answered_option_id!=-1) && isset($masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer']) ?$masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer']:'';
                                                    $multi++;
                                                    $multi_set[]=$question->question_id;
                                                @endphp
                                            @endif
                                        @endif

                                        @if($answer_count !=0 && count($multi_ans_list)==$answer_count)

                                            <div class="col-md-4 col-sm-12 col-12">
                                                <div class="mosqueProfileInfo">
                                                    <div class="mosqueProfileInfoInner">
                                                        <div class="infoItem mb-3">
                                                            <label>{{$question->survey_questions_title}}</label>
                                                            <div class="infoData form-control">{{implode(',',$multi_ans_list)}}</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        @endif


                                    @else

                                        @if(isset($question->option_value_type) && ($question->option_value_type=='plain') && ($question->is_others!=1))

                                            <div class="col-md-4 col-sm-12 col-12">
                                                <div class="mosqueProfileInfo">
                                                    <div class="mosqueProfileInfoInner">
                                                        <div class="infoItem mb-3">
                                                            <label>{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}</label>
                                                            <div class="infoData form-control">{{($answered_option_id!=-1)&&isset($masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer']:''}}</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        @elseif($question->is_others==1)


                                            @if(isset($masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer']) && !empty($masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer']))

                                                <div class="col-md-4 col-sm-12 col-12">
                                                    <div class="mosqueProfileInfo">
                                                        <div class="mosqueProfileInfoInner">
                                                            <div class="infoItem mb-3">
                                                                <label>{{$question->survey_questions_title}}</label>
                                                                <div class="infoData form-control">{{($answered_option_id!=-1)&&isset($masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer']:''}}</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            @endif

                                        @else

                                            @if(isset($masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer']) && !empty($masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer']))

                                                <div class="col-md-4 col-sm-12 col-12">
                                                    <div class="mosqueProfileInfo">
                                                        <div class="mosqueProfileInfoInner">
                                                            <div class="infoItem mb-3">
                                                                <label>{{$question->survey_questions_title}}</label>
                                                                <div class="infoData form-control">{{($answered_option_id!=-1)&&isset($masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer']:''}}</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            @endif

                                        @endif

                                    @endif


                                @endforeach

                            @endforeach

                        @endif

                    </div>
                </div>
            </div>
        </div>


        <div class="secPad bgGray">
            <div class="mosqueMainBody">
                <div class="container">
                    <div class="row">

                        @if(isset($masjid_committee_collection) && count($masjid_committee_collection)>0)

                            <div class="col-12">
                                <h3 class="secTitle"> মসজিদ পরিচালনা কমিটি সম্পর্কিত তথ্য </h3>
                            </div>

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
                                        $survey_questions_title = isset($question->survey_questions_title)? $question->survey_questions_title : '';

                                    @endphp


                                    @if(isset($question->survey_questions_option_type) && ($question->survey_questions_option_type=='plaintext'))


                                        <div class="col-md-4 col-sm-12 col-12">
                                            <div class="mosqueProfileInfo">
                                                <div class="mosqueProfileInfoInner">
                                                    <div class="infoItem mb-3">
                                                        <label>{{$question->survey_questions_title}}</label>
                                                        <div class="infoData form-control">{{($answered_option_id!=-1) && isset($masjid_committee_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_committee_answer_list[$answered_option_id]['survey_question_answer']:''}}</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    @elseif (isset($question->survey_questions_option_type) && ($question->survey_questions_option_type=='multiple'))

                                        @php
                                            $answer_count = \App\Model\MasjidSurveyQuestionAnswer::getMultipleTypeQuestionAnswerCount($masjid_info->masjid_registration_no,$question->question_id);

                                        @endphp

                                        @if(($multi>1) && in_array($question->question_id,$multi_set))
                                            @php
                                            $multi_ans_list[]= ($answered_option_id!=-1) && isset($masjid_committee_answer_list[$answered_option_id]['survey_question_answer']) ?$masjid_committee_answer_list[$answered_option_id]['survey_question_answer']:'';
                                            $multi_set[]=$question->question_id;
                                            @endphp

                                        @else
                                            @if($multi==1 &&empty($multi_set))
                                                @php
                                                $multi_ans_list[]= ($answered_option_id!=-1) && isset($masjid_committee_answer_list[$answered_option_id]['survey_question_answer']) ?$masjid_committee_answer_list[$answered_option_id]['survey_question_answer']:'';
                                                    $multi++;
                                                    $multi_set[]=$question->question_id;
                                                @endphp
                                            @endif
                                        @endif

                                        @if($answer_count !=0 && count($multi_ans_list)==$answer_count)

                                            <div class="col-md-4 col-sm-12 col-12">
                                                <div class="mosqueProfileInfo">
                                                    <div class="mosqueProfileInfoInner">
                                                        <div class="infoItem mb-3">
                                                            <label>{{$question->survey_questions_title}}</label>
                                                            <div class="infoData form-control">{{implode(',',$multi_ans_list)}}</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        @endif


                                    @else

                                        @if(isset($question->option_value_type) && ($question->option_value_type=='plain') && ($question->is_others!=1))

                                            <div class="col-md-4 col-sm-12 col-12">
                                                <div class="mosqueProfileInfo">
                                                    <div class="mosqueProfileInfoInner">
                                                        <div class="infoItem mb-3">
                                                            <label>{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}</label>
                                                            <div class="infoData form-control">{{($answered_option_id!=-1)&&isset($masjid_committee_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_committee_answer_list[$answered_option_id]['survey_question_answer']:''}}</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        @elseif($question->is_others==1)


                                            @if(isset($masjid_committee_answer_list[$answered_option_id]['survey_question_answer']) && !empty($masjid_committee_answer_list[$answered_option_id]['survey_question_answer']))

                                                <div class="col-md-4 col-sm-12 col-12">
                                                    <div class="mosqueProfileInfo">
                                                        <div class="mosqueProfileInfoInner">
                                                            <div class="infoItem mb-3">
                                                                <label>{{$question->survey_questions_title}}</label>
                                                                <div class="infoData form-control">{{($answered_option_id!=-1)&&isset($masjid_committee_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_committee_answer_list[$answered_option_id]['survey_question_answer']:''}}</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            @endif

                                        @else

                                            @if(isset($masjid_committee_answer_list[$answered_option_id]['survey_question_answer']) && !empty($masjid_committee_answer_list[$answered_option_id]['survey_question_answer']))

                                                <div class="col-md-4 col-sm-12 col-12">
                                                    <div class="mosqueProfileInfo">
                                                        <div class="mosqueProfileInfoInner">
                                                            <div class="infoItem mb-3">
                                                                <label>{{$question->survey_questions_title}}</label>
                                                                <div class="infoData form-control">{{($answered_option_id!=-1)&&isset($masjid_committee_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_committee_answer_list[$answered_option_id]['survey_question_answer']:''}}</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            @endif

                                        @endif

                                    @endif


                                @endforeach

                            @endforeach

                        @endif

                      {{--  <div class="col-md-4 col-sm-12 col-12">
                            <div class="mosqueProfileInfo">
                                <div class="mosqueProfileInfoInner">
                                    <div class="infoItem mb-3">
                                        <label><b>ব্যাংক হিসাব নাম</b></label>
                                        <div class="infoData form-control">{{isset($masjid_info->masjid_bank_acc_name)? $masjid_info->masjid_bank_acc_name :''}}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 col-sm-12 col-12">
                            <div class="mosqueProfileInfo">
                                <div class="mosqueProfileInfoInner">
                                    <div class="infoItem mb-3">
                                        <label><b>ব্যাংক হিসাব নম্বর</b></label>
                                        <div class="infoData form-control">{{isset($masjid_info->masjid_bank_acc_number)? $masjid_info->masjid_bank_acc_number :''}}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 col-sm-12 col-12">
                            <div class="mosqueProfileInfo">
                                <div class="mosqueProfileInfoInner">
                                    <div class="infoItem mb-3">
                                        <label><b>ব্যাংকের নাম</b></label>
                                        <div class="infoData form-control">{{isset($masjid_info->masjid_bank_name)? $masjid_info->masjid_bank_name :''}}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 col-sm-12 col-12">
                            <div class="mosqueProfileInfo">
                                <div class="mosqueProfileInfoInner">
                                    <div class="infoItem mb-3">
                                        <label><b>ব্যাংকের শাখার নাম</b></label>
                                        <div class="infoData form-control">{{isset($masjid_info->masjid_bank_branch_name)? $masjid_info->masjid_bank_branch_name :''}}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 col-sm-12 col-12">
                            <div class="mosqueProfileInfo">
                                <div class="mosqueProfileInfoInner">
                                    <div class="infoItem mb-3">
                                        <label><b>তথ্য প্রদানকারীর নাম</b></label>
                                        <div class="infoData form-control">{{isset($masjid_info->masjid_info_provider_name)? $masjid_info->masjid_info_provider_name :''}}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 col-sm-12 col-12">
                            <div class="mosqueProfileInfo">
                                <div class="mosqueProfileInfoInner">
                                    <div class="infoItem mb-3">
                                        <label><b>তথ্য প্রদানকারীর পরিচিতি নাম্বার</b></label>
                                        <div class="infoData form-control">{{isset($masjid_info->masjid_info_provider_nid)? $masjid_info->masjid_info_provider_nid :''}}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 col-sm-12 col-12">
                            <div class="mosqueProfileInfo">
                                <div class="mosqueProfileInfoInner">
                                    <div class="infoItem mb-3">
                                        <label><b>তথ্য প্রদানকারীর মোবাইল ফোন নম্বর</b></label>
                                        <div class="infoData form-control">{{isset($masjid_info->masjid_info_provider_mobile)? $masjid_info->masjid_info_provider_mobile :''}}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 col-sm-12 col-12">
                            <div class="mosqueProfileInfo">
                                <div class="mosqueProfileInfoInner">
                                    <div class="infoItem mb-3">
                                        <label><b>তথ্য প্রদানকারীর ঠিকানা</b></label>
                                        <div class="infoData form-control">{{isset($masjid_info->masjid_info_provider_address)? $masjid_info->masjid_info_provider_address :''}}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        --}}

                    </div>
                </div>
            </div>
        </div>

        {{-- Bank Account--}}

            <div class="secPad">
                <div class="mosqueMainBody">
                    <div class="container">
                        <div class="row">

                            <div class="col-12">
                                <h3 class="secTitle"> মসজিদ ব্যাংক অ্যাকাউন্ট সম্পর্কিত তথ্য </h3>
                            </div>

                            <div class=" col-12">
                                <div class="mosqueProfileInfo">
                                    <div class="mosqueProfileInfoInner">
                                        <div class="infoItem mb-3" style="padding-left: 14px;">
                                            <h4 >
                                                <b>মসজিদের ব্যাংক অ্যাকাউন্ট আছে কি না ? :</b> {{(isset($masjid_info->is_masjid_bank_acc)&&($masjid_info->is_masjid_bank_acc==1))? 'হ্যা' :'না'}}
                                            </h4>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @if(isset($masjid_info->is_masjid_bank_acc)&&($masjid_info->is_masjid_bank_acc==1))

                                <div class="col-md-4 col-sm-12 col-12">
                                    <div class="mosqueProfileInfo">
                                        <div class="mosqueProfileInfoInner">
                                            <div class="infoItem mb-3">
                                                <label><b>ব্যাংক হিসাব নাম</b></label>
                                                <div class="infoData form-control">{{isset($masjid_info->masjid_bank_acc_name)? $masjid_info->masjid_bank_acc_name :''}}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4 col-sm-12 col-12">
                                    <div class="mosqueProfileInfo">
                                        <div class="mosqueProfileInfoInner">
                                            <div class="infoItem mb-3">
                                                <label><b>ব্যাংক হিসাব নম্বর</b></label>
                                                <div class="infoData form-control">{{isset($masjid_info->masjid_bank_acc_number)? $masjid_info->masjid_bank_acc_number :''}}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4 col-sm-12 col-12">
                                    <div class="mosqueProfileInfo">
                                        <div class="mosqueProfileInfoInner">
                                            <div class="infoItem mb-3">
                                                <label><b>ব্যাংকের নাম</b></label>
                                                <div class="infoData form-control">{{isset($masjid_info->masjid_bank_name)? $masjid_info->masjid_bank_name :''}}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4 col-sm-12 col-12">
                                    <div class="mosqueProfileInfo">
                                        <div class="mosqueProfileInfoInner">
                                            <div class="infoItem mb-3">
                                                <label><b>ব্যাংকের শাখার নাম</b></label>
                                                <div class="infoData form-control">{{isset($masjid_info->masjid_bank_branch_name)? $masjid_info->masjid_bank_branch_name :''}}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif


                        </div>
                    </div>
                </div>
            </div>



        {{-- Informer Information--}}
        <div class="secPad bgGray">
            <div class="mosqueMainBody">
                <div class="container">
                    <div class="row">

                        <div class="col-12">
                            <h3 class="secTitle"> তথ্য প্রদানকারী সম্পর্কিত তথ্য </h3>
                        </div>

                        <div class="col-md-4 col-sm-12 col-12">
                            <div class="mosqueProfileInfo">
                                <div class="mosqueProfileInfoInner">
                                    <div class="infoItem mb-3">
                                        <label><b>তথ্য প্রদানকারীর নাম</b></label>
                                        <div class="infoData form-control">{{isset($masjid_info->masjid_info_provider_name)? $masjid_info->masjid_info_provider_name :''}}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 col-sm-12 col-12">
                            <div class="mosqueProfileInfo">
                                <div class="mosqueProfileInfoInner">
                                    <div class="infoItem mb-3">
                                        <label><b>তথ্য প্রদানকারীর পরিচিতি নাম্বার</b></label>
                                        <div class="infoData form-control">{{isset($masjid_info->masjid_info_provider_nid)? $masjid_info->masjid_info_provider_nid :''}}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 col-sm-12 col-12">
                            <div class="mosqueProfileInfo">
                                <div class="mosqueProfileInfoInner">
                                    <div class="infoItem mb-3">
                                        <label><b>তথ্য প্রদানকারীর মোবাইল ফোন নম্বর</b></label>
                                        <div class="infoData form-control">{{isset($masjid_info->masjid_info_provider_mobile)? $masjid_info->masjid_info_provider_mobile :''}}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 col-sm-12 col-12">
                            <div class="mosqueProfileInfo">
                                <div class="mosqueProfileInfoInner">
                                    <div class="infoItem mb-3">
                                        <label><b>তথ্য প্রদানকারীর ঠিকানা</b></label>
                                        <div class="infoData form-control">{{isset($masjid_info->masjid_info_provider_address)? $masjid_info->masjid_info_provider_address :''}}</div>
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

        });

    </script>
@endsection

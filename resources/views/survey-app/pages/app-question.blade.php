@extends('survey-app.layout.app')
@section('content')
<div class="loginBody profileBody questionBody">
    {{-- <div class="goBack" onclick="location.href='{{url('/app/survey-app/profile')}}';" >
        <i class="fa fa-angle-left"></i>
    </div> --}}
    <div class="loginFormWrap mosqListWrap pt-5 mt-5">
        <h2 class="loginTitle">Masjid Registration</h2>
        <div class="uploadMosqPic">
            <div class="mosqImg">
                <div class="profileImgWrap">
                    @if(isset($masjid_info->masjid_image)&&$masjid_info->masjid_image != '')
                        <img src="{{asset($masjid_info->masjid_image)}}" alt="Masjid Image">
                    @else
                        <img src="{{asset('survey-app/img/mosq.jpg')}}" alt="Masjid Image" >
                    @endif
                </div>

            </div>
        </div>

        <div class="regForm">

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

            <div class="formSingleItem"> {{--Registration Start--}}
                <h3 class="formTitle">মসজিদের রেজিস্ট্রেশন নম্বরঃ</h3>
                <div class="regNo">
                    @if(isset($masjid_code)&& count($masjid_code)>0)
                        @foreach($masjid_code as $digit => $code)
                        <div class="noBox">{{\App\System::EnglishToBangla($code)}}</div>
                        @endforeach
                    @endif

                </div>
            </div> {{--Registration END--}}
            <div class="formSingleItem">{{--Accordian Start--}}
                <h3 class="formTitle">মসজিদের জরিপ ফর্ম</h3>
                <div class="editAccordion">
                    <div id="accordion">
                        {{--MajsidBasic Start--}}
                        <div class="card">
                            <div class="card-header" data-toggle="collapse" data-target="#majid_basic"
                                 aria-expanded="false" aria-controls="majid_basic">
                                মসজিদ সম্পর্কিত তথ্য
                                <div class="icon"><i class="fa fa-angle-right"></i></div>
                            </div>

                            <div id="majid_basic" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    <div class="editFormBody">
                                        <form action="{{url($prefix.'/masjid/survey/questions/'.$encrypt_masjid_id)}}"
                                      method="POST">
                                    <input type="hidden" name="masjid_id"
                                           value="{{isset($masjid_info->id)&& !empty($masjid_info->id)?$masjid_info->id:''}}">
                                    <input type="hidden" name="masjid_question_type" value="masjid_profile">
                                    {{ csrf_field() }}
                                            <div class="editFormInner">
                                                <div class="row">

                                                    <div class="col-md-12">
                                                        @php
                                                            $q_counter=1;
                                                        @endphp
                                                        @if(isset($masjid_profile_collection) && count($masjid_profile_collection)>0)

                                                            @foreach($masjid_profile_collection as $node => $question_set)
                                                                <div class="form-group">
                                                                    @foreach($question_set as $key => $question)

                                                                        @php
                                                                            $answered_option_id = \App\System::MultiArraySerach($question->question_option_id,'answer_option_id',$masjid_profile_answer_list);

                                                                        @endphp


                                                                        {{--Question Related Information--}}
                                                                        @if($key==0)
                                                                            <label for="form-field-{{$key}}">{{\App\System::EnglishToBangla(($q_counter+1))}}
                                                                                ) {{$question->survey_questions_title}}
                                                                                : </label>
                                                                            @php
                                                                                $q_counter++;
                                                                            @endphp

                                                                        @endif


                                                                        @if(isset($question->survey_questions_option_type) && ($question->survey_questions_option_type=='plaintext'))

                                                                            <input type="text" id="form-field-3" class="form-control"
                                                                                name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]"
                                                                                value="{{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:''}}">
                                                                        @elseif (isset($question->survey_questions_option_type) && ($question->survey_questions_option_type=='multiple'))
                                                                            <label class="radio-inline">
                                                                                <input type="checkbox" class="green"
                                                                                    name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]"
                                                                                    value="{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}" {{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['answer_option_id'])&&($masjid_profile_answer_list[$answered_option_id]['answer_option_id']==$question->question_option_id)?'checked':''}} >
                                                                                {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}
                                                                            </label>
                                                                        @else
                                                                            @if(isset($question->option_value_type) && ($question->option_value_type=='plain')&& ($question->is_others!=1))
                                                                                <div class="form-group">
                                                                                <!-- <div class="form-group col-md-12"></div> -->
                                                                                    <!-- <div class="col-md-3"> -->

                                                                                        <label>
                                                                                            {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}
                                                                                        </label>

                                                                                        <input type="text" class="form-control"
                                                                                            name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]"
                                                                                            value="{{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:''}}">
                                                                                    <!-- </div> -->
                                                                                </div>

                                                                            @elseif($question->is_others==1)

                                                                                <label class="radio-inline">

                                                                                    <input type="radio" class="green"
                                                                                        name="survey_question_answer_with_option_{{$question->survey_questions_id}}"
                                                                                        value="{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}_{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['answer_option_id'])&&($masjid_profile_answer_list[$answered_option_id]['answer_option_id']==$question->question_option_id)?'checked':''}} >
                                                                                    {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}
                                                                                </label>
                                                                                <input type="text"
                                                                                    name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]"
                                                                                    value="{{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:''}}">
                                                                            @else
                                                                                <label class="radio-inline">
                                                                                    <input type="radio" class="green"
                                                                                        name="survey_question_answer_with_option_{{$question->survey_questions_id}}"
                                                                                        value="{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}_{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['answer_option_id'])&&($masjid_profile_answer_list[$answered_option_id]['answer_option_id']==$question->question_option_id)?'checked':''}} >
                                                                                    {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}
                                                                                </label>
                                                                            @endif

                                                                        @endif
                                                                    @endforeach
                                                                </div>
                                                            @endforeach

                                                            <input type="submit" class="btn btn-success"
                                                                value="Save">
                                                        @endif
                                                    </div>

                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{--MajsidBasic END--}}

                        {{--masjid_staff Start--}}
                        <div class="card">
                            <div class="card-header" data-toggle="collapse" data-target="#masjid_staff"
                                 aria-expanded="false" aria-controls="masjid_staff">
                                 জনবল সম্পর্কিত তথ্য
                                <div class="icon"><i class="fa fa-angle-right"></i></div>
                            </div>

                            <div id="masjid_staff" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    <div class="editFormBody">
                                        <form action="{{url($prefix.'/masjid/survey/questions/'.$encrypt_masjid_id)}}"
                                      method="POST">
                                    <input type="hidden" name="masjid_id"
                                           value="{{isset($masjid_info->id)&& !empty($masjid_info->id)?$masjid_info->id:''}}">
                                    <input type="hidden" name="masjid_question_type" value="masjid_staff">
                                    {{ csrf_field() }}
                                            <div class="editFormInner">
                                                <div class="row">

                                                    <div class="col-md-12">

                                                        @if(isset($masjid_staff_collection) && count($masjid_staff_collection)>0)

                                                            @foreach($masjid_staff_collection as $node => $question_set)
                                                                <div class="form-group">
                                                                    @foreach($question_set as $key => $question)

                                                                        @php
                                                                            $answered_option_id = \App\System::MultiArraySerach($question->question_option_id,'answer_option_id',$masjid_profile_answer_list);

                                                                        @endphp


                                                                        {{--Question Related Information--}}
                                                                        @if($key==0)
                                                                            <label for="form-field-{{$key}}">{{\App\System::EnglishToBangla(($q_counter+1))}}
                                                                                ) {{$question->survey_questions_title}}
                                                                                : </label>
                                                                            @php
                                                                                $q_counter++;
                                                                            @endphp

                                                                        @endif


                                                                        @if(isset($question->survey_questions_option_type) && ($question->survey_questions_option_type=='plaintext'))

                                                                            <input type="text" id="form-field-3" class="form-control"
                                                                                name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]"
                                                                                value="{{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:''}}">
                                                                        @elseif (isset($question->survey_questions_option_type) && ($question->survey_questions_option_type=='multiple'))
                                                                            <label class="radio-inline">
                                                                                <input type="checkbox" class="green"
                                                                                    name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]"
                                                                                    value="{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}" {{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['answer_option_id'])&&($masjid_profile_answer_list[$answered_option_id]['answer_option_id']==$question->question_option_id)?'checked':''}} >
                                                                                {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}
                                                                            </label>
                                                                        @else
                                                                            @if(isset($question->option_value_type) && ($question->option_value_type=='plain')&& ($question->is_others!=1))
                                                                                <div class="form-group">
                                                                                <!-- <div class="form-group col-md-12"></div> -->
                                                                                    <!-- <div class="col-md-3"> -->

                                                                                        <label>
                                                                                            {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}
                                                                                        </label>

                                                                                        <input type="text" class="form-control"
                                                                                            name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]"
                                                                                            value="{{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:''}}">
                                                                                    <!-- </div> -->
                                                                                </div>

                                                                            @elseif($question->is_others==1)

                                                                                <label class="radio-inline">

                                                                                    <input type="radio" class="green"
                                                                                        name="survey_question_answer_with_option_{{$question->survey_questions_id}}"
                                                                                        value="{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}_{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['answer_option_id'])&&($masjid_profile_answer_list[$answered_option_id]['answer_option_id']==$question->question_option_id)?'checked':''}} >
                                                                                    {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}
                                                                                </label>
                                                                                <input type="text"
                                                                                    name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]"
                                                                                    value="{{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:''}}">
                                                                            @else
                                                                                <label class="radio-inline">
                                                                                    <input type="radio" class="green"
                                                                                        name="survey_question_answer_with_option_{{$question->survey_questions_id}}"
                                                                                        value="{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}_{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['answer_option_id'])&&($masjid_profile_answer_list[$answered_option_id]['answer_option_id']==$question->question_option_id)?'checked':''}} >
                                                                                    {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}
                                                                                </label>
                                                                            @endif

                                                                        @endif
                                                                    @endforeach
                                                                </div>
                                                            @endforeach

                                                            <input type="submit" class="btn btn-success"
                                                                value="Save">
                                                        @endif
                                                    </div>

                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{--masjid_staff END--}}

                        {{--masjid_khatib Start--}}
                        <div class="card">
                            <div class="card-header" data-toggle="collapse" data-target="#masjid_khatib"
                                 aria-expanded="false" aria-controls="masjid_khatib">
                                 খতিব সম্পর্কিত তথ্য
                                <div class="icon"><i class="fa fa-angle-right"></i></div>
                            </div>

                            <div id="masjid_khatib" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    <div class="editFormBody">
                                        <form action="{{url($prefix.'/masjid/survey/questions/'.$encrypt_masjid_id)}}"
                                      method="POST">
                                    <input type="hidden" name="masjid_id"
                                           value="{{isset($masjid_info->id)&& !empty($masjid_info->id)?$masjid_info->id:''}}">
                                    <input type="hidden" name="masjid_question_type" value="masjid_khatib">
                                    {{ csrf_field() }}
                                            <div class="editFormInner">
                                                <div class="row">

                                                    <div class="col-md-12">

                                                        @if(isset($masjid_khatib_collection) && count($masjid_khatib_collection)>0)

                                                            @foreach($masjid_khatib_collection as $node => $question_set)
                                                                <div class="form-group">
                                                                    @foreach($question_set as $key => $question)

                                                                        @php
                                                                            $answered_option_id = \App\System::MultiArraySerach($question->question_option_id,'answer_option_id',$masjid_profile_answer_list);

                                                                        @endphp


                                                                        {{--Question Related Information--}}
                                                                        @if($key==0)
                                                                            <label for="form-field-{{$key}}">{{\App\System::EnglishToBangla(($q_counter+1))}}
                                                                                ) {{$question->survey_questions_title}}
                                                                                : </label>
                                                                            @php
                                                                                $q_counter++;
                                                                            @endphp

                                                                        @endif


                                                                        @if(isset($question->survey_questions_option_type) && ($question->survey_questions_option_type=='plaintext'))

                                                                            <input type="text" id="form-field-3" class="form-control"
                                                                                name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]"
                                                                                value="{{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:''}}">
                                                                        @elseif (isset($question->survey_questions_option_type) && ($question->survey_questions_option_type=='multiple'))
                                                                            <label class="radio-inline">
                                                                                <input type="checkbox" class="green"
                                                                                    name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]"
                                                                                    value="{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}" {{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['answer_option_id'])&&($masjid_profile_answer_list[$answered_option_id]['answer_option_id']==$question->question_option_id)?'checked':''}} >
                                                                                {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}
                                                                            </label>
                                                                        @else
                                                                            @if(isset($question->option_value_type) && ($question->option_value_type=='plain')&& ($question->is_others!=1))
                                                                                <div class="form-group">
                                                                                <!-- <div class="form-group col-md-12"></div> -->
                                                                                    <!-- <div class="col-md-3"> -->

                                                                                        <label>
                                                                                            {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}
                                                                                        </label>

                                                                                        <input type="text" class="form-control"
                                                                                            name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]"
                                                                                            value="{{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:''}}">
                                                                                    <!-- </div> -->
                                                                                </div>

                                                                            @elseif($question->is_others==1)

                                                                                <label class="radio-inline">

                                                                                    <input type="radio" class="green"
                                                                                        name="survey_question_answer_with_option_{{$question->survey_questions_id}}"
                                                                                        value="{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}_{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['answer_option_id'])&&($masjid_profile_answer_list[$answered_option_id]['answer_option_id']==$question->question_option_id)?'checked':''}} >
                                                                                    {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}
                                                                                </label>
                                                                                <input type="text"
                                                                                    name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]"
                                                                                    value="{{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:''}}">
                                                                            @else
                                                                                <label class="radio-inline">
                                                                                    <input type="radio" class="green"
                                                                                        name="survey_question_answer_with_option_{{$question->survey_questions_id}}"
                                                                                        value="{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}_{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['answer_option_id'])&&($masjid_profile_answer_list[$answered_option_id]['answer_option_id']==$question->question_option_id)?'checked':''}} >
                                                                                    {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}
                                                                                </label>
                                                                            @endif

                                                                        @endif
                                                                    @endforeach
                                                                </div>
                                                            @endforeach

                                                            <input type="submit" class="btn btn-success"
                                                                value="Save">
                                                        @endif
                                                    </div>

                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{--masjid_khatib END--}}

                        {{--masjid_imam Start--}}
                        <div class="card">
                            <div class="card-header" data-toggle="collapse" data-target="#masjid_imam"
                                 aria-expanded="false" aria-controls="masjid_imam">
                                 ইমাম সম্পর্কিত তথ্য
                                <div class="icon"><i class="fa fa-angle-right"></i></div>
                            </div>

                            <div id="masjid_imam" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    <div class="editFormBody">
                                        <form action="{{url($prefix.'/masjid/survey/questions/'.$encrypt_masjid_id)}}"
                                      method="POST">
                                    <input type="hidden" name="masjid_id"
                                           value="{{isset($masjid_info->id)&& !empty($masjid_info->id)?$masjid_info->id:''}}">
                                    <input type="hidden" name="masjid_question_type" value="masjid_imam">
                                    {{ csrf_field() }}
                                            <div class="editFormInner">
                                                <div class="row">

                                                    <div class="col-md-12">

                                                        @if(isset($masjid_imam_collection) && count($masjid_imam_collection)>0)

                                                            @foreach($masjid_imam_collection as $node => $question_set)
                                                                <div class="form-group">
                                                                    @foreach($question_set as $key => $question)

                                                                        @php
                                                                            $answered_option_id = \App\System::MultiArraySerach($question->question_option_id,'answer_option_id',$masjid_profile_answer_list);

                                                                        @endphp


                                                                        {{--Question Related Information--}}
                                                                        @if($key==0)
                                                                            <label for="form-field-{{$key}}">{{\App\System::EnglishToBangla(($q_counter+1))}}
                                                                                ) {{$question->survey_questions_title}}
                                                                                : </label>
                                                                            @php
                                                                                $q_counter++;
                                                                            @endphp

                                                                        @endif


                                                                        @if(isset($question->survey_questions_option_type) && ($question->survey_questions_option_type=='plaintext'))

                                                                            <input type="text" id="form-field-3" class="form-control"
                                                                                name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]"
                                                                                value="{{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:''}}">
                                                                        @elseif (isset($question->survey_questions_option_type) && ($question->survey_questions_option_type=='multiple'))
                                                                            <label class="radio-inline">
                                                                                <input type="checkbox" class="green"
                                                                                    name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]"
                                                                                    value="{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}" {{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['answer_option_id'])&&($masjid_profile_answer_list[$answered_option_id]['answer_option_id']==$question->question_option_id)?'checked':''}} >
                                                                                {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}
                                                                            </label>
                                                                        @else
                                                                            @if(isset($question->option_value_type) && ($question->option_value_type=='plain')&& ($question->is_others!=1))
                                                                                <div class="form-group">
                                                                                <!-- <div class="form-group col-md-12"></div> -->
                                                                                    <!-- <div class="col-md-3"> -->

                                                                                        <label>
                                                                                            {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}
                                                                                        </label>

                                                                                        <input type="text" class="form-control"
                                                                                            name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]"
                                                                                            value="{{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:''}}">
                                                                                    <!-- </div> -->
                                                                                </div>

                                                                            @elseif($question->is_others==1)

                                                                                <label class="radio-inline">

                                                                                    <input type="radio" class="green"
                                                                                        name="survey_question_answer_with_option_{{$question->survey_questions_id}}"
                                                                                        value="{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}_{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['answer_option_id'])&&($masjid_profile_answer_list[$answered_option_id]['answer_option_id']==$question->question_option_id)?'checked':''}} >
                                                                                    {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}
                                                                                </label>
                                                                                <input type="text"
                                                                                    name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]"
                                                                                    value="{{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:''}}">
                                                                            @else
                                                                                <label class="radio-inline">
                                                                                    <input type="radio" class="green"
                                                                                        name="survey_question_answer_with_option_{{$question->survey_questions_id}}"
                                                                                        value="{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}_{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['answer_option_id'])&&($masjid_profile_answer_list[$answered_option_id]['answer_option_id']==$question->question_option_id)?'checked':''}} >
                                                                                    {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}
                                                                                </label>
                                                                            @endif

                                                                        @endif
                                                                    @endforeach
                                                                </div>
                                                            @endforeach

                                                            <input type="submit" class="btn btn-success"
                                                                value="Save">
                                                        @endif
                                                    </div>

                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{--masjid_imam END--}}

                        {{--masjid_muazzin Start--}}
                        <div class="card">
                            <div class="card-header" data-toggle="collapse" data-target="#masjid_muazzin"
                                 aria-expanded="false" aria-controls="masjid_muazzin">
                                 মুয়াজ্জিন সম্পর্কিত তথ্য
                                <div class="icon"><i class="fa fa-angle-right"></i></div>
                            </div>

                            <div id="masjid_muazzin" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    <div class="editFormBody">
                                        <form action="{{url($prefix.'/masjid/survey/questions/'.$encrypt_masjid_id)}}"
                                      method="POST">
                                    <input type="hidden" name="masjid_id"
                                           value="{{isset($masjid_info->id)&& !empty($masjid_info->id)?$masjid_info->id:''}}">
                                    <input type="hidden" name="masjid_question_type" value="masjid_muazzin">
                                    {{ csrf_field() }}
                                            <div class="editFormInner">
                                                <div class="row">

                                                    <div class="col-md-12">

                                                        @if(isset($masjid_muazzin_collection) && count($masjid_muazzin_collection)>0)

                                                            @foreach($masjid_muazzin_collection as $node => $question_set)
                                                                <div class="form-group">
                                                                    @foreach($question_set as $key => $question)

                                                                        @php
                                                                            $answered_option_id = \App\System::MultiArraySerach($question->question_option_id,'answer_option_id',$masjid_profile_answer_list);

                                                                        @endphp


                                                                        {{--Question Related Information--}}
                                                                        @if($key==0)
                                                                            <label for="form-field-{{$key}}">{{\App\System::EnglishToBangla(($q_counter+1))}}
                                                                                ) {{$question->survey_questions_title}}
                                                                                : </label>
                                                                            @php
                                                                                $q_counter++;
                                                                            @endphp

                                                                        @endif


                                                                        @if(isset($question->survey_questions_option_type) && ($question->survey_questions_option_type=='plaintext'))

                                                                            <input type="text" id="form-field-3" class="form-control"
                                                                                name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]"
                                                                                value="{{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:''}}">
                                                                        @elseif (isset($question->survey_questions_option_type) && ($question->survey_questions_option_type=='multiple'))
                                                                            <label class="radio-inline">
                                                                                <input type="checkbox" class="green"
                                                                                    name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]"
                                                                                    value="{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}" {{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['answer_option_id'])&&($masjid_profile_answer_list[$answered_option_id]['answer_option_id']==$question->question_option_id)?'checked':''}} >
                                                                                {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}
                                                                            </label>
                                                                        @else
                                                                            @if(isset($question->option_value_type) && ($question->option_value_type=='plain')&& ($question->is_others!=1))
                                                                                <div class="form-group">
                                                                                <!-- <div class="form-group col-md-12"></div> -->
                                                                                    <!-- <div class="col-md-3"> -->

                                                                                        <label>
                                                                                            {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}
                                                                                        </label>

                                                                                        <input type="text" class="form-control"
                                                                                            name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]"
                                                                                            value="{{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:''}}">
                                                                                    <!-- </div> -->
                                                                                </div>

                                                                            @elseif($question->is_others==1)

                                                                                <label class="radio-inline">

                                                                                    <input type="radio" class="green"
                                                                                        name="survey_question_answer_with_option_{{$question->survey_questions_id}}"
                                                                                        value="{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}_{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['answer_option_id'])&&($masjid_profile_answer_list[$answered_option_id]['answer_option_id']==$question->question_option_id)?'checked':''}} >
                                                                                    {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}
                                                                                </label>
                                                                                <input type="text"
                                                                                    name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]"
                                                                                    value="{{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:''}}">
                                                                            @else
                                                                                <label class="radio-inline">
                                                                                    <input type="radio" class="green"
                                                                                        name="survey_question_answer_with_option_{{$question->survey_questions_id}}"
                                                                                        value="{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}_{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['answer_option_id'])&&($masjid_profile_answer_list[$answered_option_id]['answer_option_id']==$question->question_option_id)?'checked':''}} >
                                                                                    {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}
                                                                                </label>
                                                                            @endif

                                                                        @endif
                                                                    @endforeach
                                                                </div>
                                                            @endforeach

                                                            <input type="submit" class="btn btn-success"
                                                                value="Save">
                                                        @endif
                                                    </div>

                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{--masjid_muazzin END--}}

                        {{--masjid_commmittee Start--}}
                        <div class="card">
                            <div class="card-header" data-toggle="collapse" data-target="#masjid_commmittee"
                                 aria-expanded="false" aria-controls="masjid_commmittee">
                                 পরিচালনা কমিটি সম্পর্কিত তথ্য
                                <div class="icon"><i class="fa fa-angle-right"></i></div>
                            </div>

                            <div id="masjid_commmittee" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    <div class="editFormBody">
                                        <form action="{{url($prefix.'/masjid/survey/questions/'.$encrypt_masjid_id)}}"
                                      method="POST">
                                    <input type="hidden" name="masjid_id"
                                           value="{{isset($masjid_info->id)&& !empty($masjid_info->id)?$masjid_info->id:''}}">
                                    <input type="hidden" name="masjid_question_type" value="masjid_commmittee">
                                    {{ csrf_field() }}
                                            <div class="editFormInner">
                                                <div class="row">

                                                    <div class="col-md-12">

                                                        @if(isset($masjid_committee_collection) && count($masjid_committee_collection)>0)

                                                            @foreach($masjid_committee_collection as $node => $question_set)
                                                                <div class="form-group">
                                                                    @foreach($question_set as $key => $question)

                                                                        @php
                                                                            $answered_option_id = \App\System::MultiArraySerach($question->question_option_id,'answer_option_id',$masjid_profile_answer_list);

                                                                        @endphp


                                                                        {{--Question Related Information--}}
                                                                        @if($key==0)
                                                                            <label for="form-field-{{$key}}">{{\App\System::EnglishToBangla(($q_counter+1))}}
                                                                                ) {{$question->survey_questions_title}}
                                                                                : </label>
                                                                            @php
                                                                                $q_counter++;
                                                                            @endphp

                                                                        @endif


                                                                        @if(isset($question->survey_questions_option_type) && ($question->survey_questions_option_type=='plaintext'))

                                                                            <input type="text" id="form-field-3" class="form-control"
                                                                                name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]"
                                                                                value="{{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:''}}">
                                                                        @elseif (isset($question->survey_questions_option_type) && ($question->survey_questions_option_type=='multiple'))
                                                                            <label class="radio-inline">
                                                                                <input type="checkbox" class="green"
                                                                                    name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]"
                                                                                    value="{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}" {{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['answer_option_id'])&&($masjid_profile_answer_list[$answered_option_id]['answer_option_id']==$question->question_option_id)?'checked':''}} >
                                                                                {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}
                                                                            </label>
                                                                        @else
                                                                            @if(isset($question->option_value_type) && ($question->option_value_type=='plain')&& ($question->is_others!=1))
                                                                                <div class="form-group">
                                                                                <!-- <div class="form-group col-md-12"></div> -->
                                                                                    <!-- <div class="col-md-3"> -->

                                                                                        <label>
                                                                                            {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}
                                                                                        </label>

                                                                                        <input type="text" class="form-control"
                                                                                            name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]"
                                                                                            value="{{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:''}}">
                                                                                    <!-- </div> -->
                                                                                </div>

                                                                            @elseif($question->is_others==1)

                                                                                <label class="radio-inline">

                                                                                    <input type="radio" class="green"
                                                                                        name="survey_question_answer_with_option_{{$question->survey_questions_id}}"
                                                                                        value="{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}_{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['answer_option_id'])&&($masjid_profile_answer_list[$answered_option_id]['answer_option_id']==$question->question_option_id)?'checked':''}} >
                                                                                    {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}
                                                                                </label>
                                                                                <input type="text"
                                                                                    name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]"
                                                                                    value="{{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:''}}">
                                                                            @else
                                                                                <label class="radio-inline">
                                                                                    <input type="radio" class="green"
                                                                                        name="survey_question_answer_with_option_{{$question->survey_questions_id}}"
                                                                                        value="{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}_{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['answer_option_id'])&&($masjid_profile_answer_list[$answered_option_id]['answer_option_id']==$question->question_option_id)?'checked':''}} >
                                                                                    {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}
                                                                                </label>
                                                                            @endif

                                                                        @endif
                                                                    @endforeach
                                                                </div>
                                                            @endforeach

                                                            <input type="submit" class="btn btn-success"
                                                                value="Save">
                                                        @endif
                                                    </div>

                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{--masjid_commmittee END--}}

                        {{--masjid_info_provider Start--}}
                        <div class="card">
                            <div class="card-header" data-toggle="collapse" data-target="#masjid_info_provider"
                                 aria-expanded="false" aria-controls="masjid_info_provider">
                                 ব্যাংক ও তথ্য প্রদানকারী
                                <div class="icon"><i class="fa fa-angle-right"></i></div>
                            </div>

                            <div id="masjid_info_provider" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    <div class="editFormBody">
                                        <form action="{{url($prefix.'/masjid/provider/info/save/'.$encrypt_masjid_id)}}"
                                      method="POST">
                                    <input type="hidden" name="masjid_id"
                                           value="{{isset($masjid_info->id)&& !empty($masjid_info->id)?$masjid_info->id:''}}">

                                             {{ csrf_field() }}
                                            <div class="editFormInner">
                                                <div class="row">

                                                    <div class="col-md-12">

                                                        <div class="form-group">
                                                            <label for="form-field"># মসজিদের ব্যাংক অ্যাকাউন্ট আছে কি না ? : </label>
                                                            <label class="radio-inline">
                                                                <input type="radio" class="green"
                                                                       name="is_masjid_bank_acc"
                                                                       value="1" {{isset($masjid_info->is_masjid_bank_acc) && ($masjid_info->is_masjid_bank_acc==1)?'checked':''}} >
                                                                       হ্যা
                                                            </label>
                                                            <label class="radio-inline">
                                                                <input type="radio" class="green"
                                                                       name="is_masjid_bank_acc"
                                                                       value="0" {{isset($masjid_info->is_masjid_bank_acc) && ($masjid_info->is_masjid_bank_acc==0)?'checked':''}} >
                                                                       না
                                                            </label>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="form-field">ব্যাংক হিসাব নাম : </label>
                                                            <input type="text" id="form-field-3" class="form-control" name="masjid_bank_acc_name" value="{{isset($masjid_info->masjid_bank_acc_name)? $masjid_info->masjid_bank_acc_name :''}}">
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="form-field">ব্যাংক হিসাব নম্বর : </label>
                                                            <input type="text" id="form-field-3" class="form-control" name="masjid_bank_acc_number" value="{{isset($masjid_info->masjid_bank_acc_number)? $masjid_info->masjid_bank_acc_number :''}}">
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="form-field">ব্যাংকের নাম : </label>
                                                            <input type="text" id="form-field-3" class="form-control" name="masjid_bank_name" value="{{isset($masjid_info->masjid_bank_name)? $masjid_info->masjid_bank_name :''}}">
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="form-field">ব্যাংকের শাখার নাম : </label>
                                                            <input type="text" id="form-field-3" class="form-control" name="masjid_bank_branch_name" value="{{isset($masjid_info->masjid_bank_branch_name)? $masjid_info->masjid_bank_branch_name :''}}">
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="form-field">তথ্য প্রদানকারীর নাম : </label>
                                                            <input type="text" id="form-field-3" class="form-control" name="masjid_info_provider_name" value="{{isset($masjid_info->masjid_info_provider_name)? $masjid_info->masjid_info_provider_name :''}}">
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="form-field">তথ্য প্রদানকারীর মোবাইল নম্বর : </label>
                                                            <input type="text" id="form-field-3" class="form-control" name="masjid_info_provider_mobile" value="{{isset($masjid_info->masjid_info_provider_mobile)? $masjid_info->masjid_info_provider_mobile :''}}">
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="form-field">তথ্য প্রদানকারীর এন আই ডি নম্বর : </label>
                                                            <input type="text" id="form-field-3" class="form-control" name="masjid_info_provider_nid" value="{{isset($masjid_info->masjid_info_provider_nid)? $masjid_info->masjid_info_provider_nid :''}}">
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="form-field">তথ্য প্রদানকারীর ঠিকানা : </label>
                                                            <textarea name="masjid_info_provider_address" class="form-control" cols="10" rows="7">{{isset($masjid_info->masjid_info_provider_address)? $masjid_info->masjid_info_provider_address :''}}</textarea>
                                                        </div>

                                                        <input type="submit" class="btn btn-success" value="Save">


                                                    </div>

                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{--masjid_info_provider END--}}

                    </div>
                </div>
            </div>{{--Accordian END--}}

        </div>

    </div>
</div>
@endsection

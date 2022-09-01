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
        <div class="col-md-6">
            <div class="panel panel-default">
                <div class="panel-heading">
                    মসজিদের রেজিস্ট্রেশন নম্বরঃ
                </div>
                <div class="panel-body registration_number">


                    {{ csrf_field() }}
                    <table class="table table-hover table-bordered digit-group" data-group-name="digits"
                           data-autosubmit="false" autocomplete="off">
                        <thead>
                        <tr>
                            <th colspan="2">বিভাগ কোড</th>
                            <th colspan="2">জেলা কোড</th>
                            <th colspan="2">উপজেলা কোড</th>
                            <th colspan="{{isset($masjid_code)&& count($masjid_code)>12?3:2}}">ইউনিয়ন কোড</th>
                            <th colspan="4">মসজিদের নম্বর</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            @if(isset($masjid_code)&& count($masjid_code)>0)
                                @foreach($masjid_code as $digit => $code)
                                    <td><input type="text" id="digit-{{($digit+1)}}" name="digits[]"
                                               data-next="digit-2" value="{{\App\System::EnglishToBangla($code)}}"
                                               data-next="digit-{{($digit+2)}}" data-previous="digit-{{$digit}}"/>
                                    </td>
                                @endforeach
                            @endif

                        </tr>
                        </tbody>
                    </table>
                </div>

            </div>
            <!-- END Categoreis -->
        </div>
        <div class="col-md-6">
            <div class="panel panel-default">
                <div class="panel-heading">
                    মসজিদের ছবিঃ
                </div>

                    <div class="panel-body ">

                        <div class="form-group">
                            <div class="fileupload fileupload-new" data-provides="fileupload">
                                <div class="fileupload-new thumbnail" style="width: 250px; height: 90px;">
                                    @if(isset($masjid_info->masjid_image)&&$masjid_info->masjid_image != '')
                                        <img src="{{asset($masjid_info->masjid_image)}}" alt="User Profile Photo">
                                    @else
                                        <img width="250px" height="90px"
                                            src="{{asset('assets/images/masjid-defulat.jpg')}}"
                                            alt="Masjid Image" >
                                    @endif
                                </div>
                            </div>
                        </div>

                    </div>

            </div>
            <!-- END Categoreis -->
        </div>
    </div>
    @if(isset($masjid_info->id)&& !empty($masjid_info->masjid_lat) && !empty($masjid_info->masjid_lon))
        <div class="row">
            <div class="col-md-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        মসজিদের অবস্থান 
                    </div>

                    <div class="panel-body ">
                        <iframe id="masjidLocation" src="https://maps.google.com/maps?q={{$masjid_info->masjid_lat}},{{$masjid_info->masjid_lon}}&z=17&output=embed" height="300" frameborder="0" style="border:0"></iframe>
                    </div>
                    <style>.panel-body iframe {
                        width: 100%;
                    }</style>
                </div>
                
            </div>

        </div>
    @endif
   
    <div class="row ">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    মসজিদের জরিপ ফর্ম
                </div>
                <div class="panel-body ">
                    <ul id="myTab" class="nav nav-tabs tab-green">
                        <li class="active"><a data-toggle="tab" href="#majid_basic"> <i class="green clip-puzzle-2"></i>মসজিদ সম্পর্কিত তথ্য </a></li>
                        <li class=""><a data-toggle="tab" href="#masjid_staff">জনবল সম্পর্কিত তথ্য</a></li>
                        <li class=""><a data-toggle="tab" href="#masjid_khatib">খতিব সম্পর্কিত তথ্য</a></li>
                        <li class=""><a data-toggle="tab" href="#masjid_imam">ইমাম সম্পর্কিত তথ্য</a></li>
                        <li class=""><a data-toggle="tab" href="#masjid_muazzin">মুয়াজ্জিন সম্পর্কিত তথ্য</a></li>
                        <li class=""><a data-toggle="tab" href="#masjid_commmittee">পরিচালনা কমিটি সম্পর্কিত তথ্য</a></li>
                        <li class=""><a data-toggle="tab" href="#masjid_info_provider">তথ্য প্রদানকারী</a></li>
                    </ul>
                    <div class="tab-content" style="margin-bottom: 10px;">
                        <div id="majid_basic" class="tab-pane fade in active">
                            <div class="row">
                                <form action="{{url($prefix.'/masjid/survey/questions/'.$encrypt_masjid_id)}}"
                                      method="POST">
                                    <input type="hidden" name="masjid_id"
                                           value="{{isset($masjid_info->id)&& !empty($masjid_info->id)?$masjid_info->id:''}}">
                                    <input type="hidden" name="masjid_question_type" value="masjid_profile">
                                    {{ csrf_field() }}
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

                                </form>
                            </div>
                        </div>
                        <div id="masjid_staff" class="tab-pane fade">
                            <div class="row">
                                <form action="{{url($prefix.'/masjid/survey/questions/'.$encrypt_masjid_id)}}"
                                      method="POST">
                                    <input type="hidden" name="masjid_id"
                                           value="{{isset($masjid_info->id)&& !empty($masjid_info->id)?$masjid_info->id:''}}">
                                    <input type="hidden" name="masjid_question_type" value="masjid_staff">
                                    {{ csrf_field() }}
                                    <div class="col-md-10">

                                        @if(isset($masjid_staff_collection) && count($masjid_staff_collection)>0)

                                            @foreach($masjid_staff_collection as $node => $question_set)
                                                <div class="form-group">
                                                    @foreach($question_set as $key => $question)

                                                        @php
                                                            $answered_option_id = \App\System::MultiArraySerach($question->question_option_id,'answer_option_id',$masjid_staff_answer_list);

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
                                                                   value="{{($answered_option_id!=-1)&&isset($masjid_staff_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_staff_answer_list[$answered_option_id]['survey_question_answer']:''}}">



                                                        @else
                                                            @if(isset($question->option_value_type) && ($question->option_value_type=='plain')&& ($question->is_others!=1))
                                                                <div class="form-group">
                                                                    <label>
                                                                        {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}
                                                                    </label>
                                                                    <input type="text" class="form-control"
                                                                           name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]"
                                                                           value="{{($answered_option_id!=-1)&&isset($masjid_staff_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_staff_answer_list[$answered_option_id]['survey_question_answer']:''}}">
                                                                </div>

                                                            @elseif($question->is_others==1)

                                                                <label class="radio-inline">

                                                                    <input type="radio" class="green"
                                                                           name="survey_question_answer_with_option_{{$question->survey_questions_id}}"
                                                                           value="{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}_{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($masjid_staff_answer_list[$answered_option_id]['answer_option_id'])&&($masjid_staff_answer_list[$answered_option_id]['answer_option_id']==$question->question_option_id)?'checked':''}} >
                                                                    {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}
                                                                </label>
                                                                <input type="text"
                                                                       name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]"
                                                                       value="{{($answered_option_id!=-1)&&isset($masjid_staff_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_staff_answer_list[$answered_option_id]['survey_question_answer']:''}}">
                                                            @else
                                                                <label class="radio-inline">
                                                                    <input type="radio" class="green"
                                                                           name="survey_question_answer_with_option_{{$question->survey_questions_id}}"
                                                                           value="{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}_{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($masjid_staff_answer_list[$answered_option_id]['answer_option_id'])&&($masjid_staff_answer_list[$answered_option_id]['answer_option_id']==$question->question_option_id)?'checked':''}} >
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

                                </form>
                            </div>
                        </div>
                        <!-- #18-08-2021 -->
                        <div id="masjid_khatib" class="tab-pane fade">
                            <div class="row">
                                <form action="{{url($prefix.'/masjid/survey/questions/'.$encrypt_masjid_id)}}"
                                      method="POST">
                                    <input type="hidden" name="masjid_id"
                                           value="{{isset($masjid_info->id)&& !empty($masjid_info->id)?$masjid_info->id:''}}">
                                    <input type="hidden" name="masjid_question_type" value="masjid_khatib">
                                    {{ csrf_field() }}
                                    <div class="col-md-10">

                                        @if(isset($masjid_khatib_collection) && count($masjid_khatib_collection)>0)

                                            @foreach($masjid_khatib_collection as $node => $question_set)
                                                <div class="form-group">
                                                    @foreach($question_set as $key => $question)

                                                        @php
                                                            $answered_option_id = \App\System::MultiArraySerach($question->question_option_id,'answer_option_id',$masjid_khatib_answer_list);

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
                                                                   value="{{($answered_option_id!=-1)&&isset($masjid_khatib_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_khatib_answer_list[$answered_option_id]['survey_question_answer']:''}}">


                                                        @else
                                                            @if(isset($question->option_value_type) && ($question->option_value_type=='plain')&& ($question->is_others!=1))
                                                                <div class="form-group">
                                                                    <label>
                                                                        {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}
                                                                    </label>
                                                                    <input type="text" class="form-control"
                                                                           name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]"
                                                                           value="{{($answered_option_id!=-1)&&isset($masjid_khatib_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_khatib_answer_list[$answered_option_id]['survey_question_answer']:''}}">
                                                                </div>

                                                            @elseif($question->is_others==1)

                                                                <label class="radio-inline">

                                                                    <input type="radio" class="green"
                                                                           name="survey_question_answer_with_option_{{$question->survey_questions_id}}"
                                                                           value="{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}_{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($masjid_khatib_answer_list[$answered_option_id]['answer_option_id'])&&($masjid_khatib_answer_list[$answered_option_id]['answer_option_id']==$question->question_option_id)?'checked':''}} >
                                                                    {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}
                                                                </label>
                                                                <input type="text"
                                                                       name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]"
                                                                       value="{{($answered_option_id!=-1)&&isset($masjid_khatib_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_khatib_answer_list[$answered_option_id]['survey_question_answer']:''}}">
                                                            @else
                                                                <label class="radio-inline">
                                                                    <input type="radio" class="green"
                                                                           name="survey_question_answer_with_option_{{$question->survey_questions_id}}"
                                                                           value="{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}_{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($masjid_khatib_answer_list[$answered_option_id]['answer_option_id'])&&($masjid_khatib_answer_list[$answered_option_id]['answer_option_id']==$question->question_option_id)?'checked':''}} >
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

                                </form>
                            </div>
                        </div>
                        <div id="masjid_imam" class="tab-pane fade">
                            <div class="row">
                                <form action="{{url($prefix.'/masjid/survey/questions/'.$encrypt_masjid_id)}}"
                                      method="POST">
                                    <input type="hidden" name="masjid_id"
                                           value="{{isset($masjid_info->id)&& !empty($masjid_info->id)?$masjid_info->id:''}}">
                                    <input type="hidden" name="masjid_question_type" value="masjid_imam">
                                    {{ csrf_field() }}
                                    <div class="col-md-10">

                                        @if(isset($masjid_imam_collection) && count($masjid_imam_collection)>0)

                                            @foreach($masjid_imam_collection as $node => $question_set)
                                                <div class="form-group">
                                                    @foreach($question_set as $key => $question)

                                                        @php
                                                            $answered_option_id = \App\System::MultiArraySerach($question->question_option_id,'answer_option_id',$masjid_imam_answer_list);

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
                                                                   value="{{($answered_option_id!=-1)&&isset($masjid_imam_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_imam_answer_list[$answered_option_id]['survey_question_answer']:''}}">



                                                        @else
                                                            @if(isset($question->option_value_type) && ($question->option_value_type=='plain')&& ($question->is_others!=1))
                                                                <div class="form-group">
                                                                    <label>
                                                                        {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}
                                                                    </label>
                                                                    <input type="text" class="form-control"
                                                                           name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]"
                                                                           value="{{($answered_option_id!=-1)&&isset($masjid_imam_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_imam_answer_list[$answered_option_id]['survey_question_answer']:''}}">
                                                                </div>

                                                            @elseif($question->is_others==1)

                                                                <label class="radio-inline">

                                                                    <input type="radio" class="green"
                                                                           name="survey_question_answer_with_option_{{$question->survey_questions_id}}"
                                                                           value="{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}_{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($masjid_imam_answer_list[$answered_option_id]['answer_option_id'])&&($masjid_imam_answer_list[$answered_option_id]['answer_option_id']==$question->question_option_id)?'checked':''}} >
                                                                    {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}
                                                                </label>
                                                                <input type="text"
                                                                       name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]"
                                                                       value="{{($answered_option_id!=-1)&&isset($masjid_imam_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_imam_answer_list[$answered_option_id]['survey_question_answer']:''}}">
                                                            @else
                                                                <label class="radio-inline">
                                                                    <input type="radio" class="green"
                                                                           name="survey_question_answer_with_option_{{$question->survey_questions_id}}"
                                                                           value="{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}_{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($masjid_imam_answer_list[$answered_option_id]['answer_option_id'])&&($masjid_imam_answer_list[$answered_option_id]['answer_option_id']==$question->question_option_id)?'checked':''}} >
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

                                </form>
                            </div>
                        </div>
                        <div id="masjid_muazzin" class="tab-pane fade">
                            <div class="row">
                                <form action="{{url($prefix.'/masjid/survey/questions/'.$encrypt_masjid_id)}}"
                                      method="POST">
                                    <input type="hidden" name="masjid_id"
                                           value="{{isset($masjid_info->id)&& !empty($masjid_info->id)?$masjid_info->id:''}}">
                                    <input type="hidden" name="masjid_question_type" value="masjid_muazzin">
                                    {{ csrf_field() }}
                                    <div class="col-md-10">

                                        @if(isset($masjid_muazzin_collection) && count($masjid_muazzin_collection)>0)

                                            @foreach($masjid_muazzin_collection as $node => $question_set)
                                                <div class="form-group">
                                                    @foreach($question_set as $key => $question)

                                                        @php
                                                            $answered_option_id = \App\System::MultiArraySerach($question->question_option_id,'answer_option_id',$masjid_muazzin_answer_list);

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
                                                                   value="{{($answered_option_id!=-1)&&isset($masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer']:''}}">


                                                        @else
                                                            @if(isset($question->option_value_type) && ($question->option_value_type=='plain')&& ($question->is_others!=1))
                                                                <div class="form-group">
                                                                    <label>
                                                                        {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}
                                                                    </label>
                                                                    <input type="text" class="form-control"
                                                                           name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]"
                                                                           value="{{($answered_option_id!=-1)&&isset($masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer']:''}}">
                                                                </div>

                                                            @elseif($question->is_others==1)

                                                                <label class="radio-inline">

                                                                    <input type="radio" class="green"
                                                                           name="survey_question_answer_with_option_{{$question->survey_questions_id}}"
                                                                           value="{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}_{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($masjid_muazzin_answer_list[$answered_option_id]['answer_option_id'])&&($masjid_muazzin_answer_list[$answered_option_id]['answer_option_id']==$question->question_option_id)?'checked':''}} >
                                                                    {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}
                                                                </label>
                                                                <input type="text"
                                                                       name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]"
                                                                       value="{{($answered_option_id!=-1)&&isset($masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_muazzin_answer_list[$answered_option_id]['survey_question_answer']:''}}">
                                                            @else
                                                                <label class="radio-inline">
                                                                    <input type="radio" class="green"
                                                                           name="survey_question_answer_with_option_{{$question->survey_questions_id}}"
                                                                           value="{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}_{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($masjid_muazzin_answer_list[$answered_option_id]['answer_option_id'])&&($masjid_muazzin_answer_list[$answered_option_id]['answer_option_id']==$question->question_option_id)?'checked':''}} >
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

                                </form>
                            </div>
                        </div>
                        <!-- #18-08-2021 -->
                        <div id="masjid_commmittee" class="tab-pane fade">
                            <div class="row">
                                <form action="{{url($prefix.'/masjid/survey/questions/'.$encrypt_masjid_id)}}"
                                      method="POST">
                                    <input type="hidden" name="masjid_id"
                                           value="{{isset($masjid_info->id)&& !empty($masjid_info->id)?$masjid_info->id:''}}">
                                    <input type="hidden" name="masjid_question_type" value="masjid_committee">
                                    {{ csrf_field() }}
                                    <div class="col-md-12">

                                        @if(isset($masjid_committee_collection) && count($masjid_committee_collection)>0)

                                            @foreach($masjid_committee_collection as $node => $question_set)
                                                <div class="form-group">
                                                    @foreach($question_set as $key => $question)

                                                        @php
                                                            $answered_option_id = \App\System::MultiArraySerach($question->question_option_id,'answer_option_id',$masjid_committee_answer_list);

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
                                                                   value="{{($answered_option_id!=-1)&&isset($masjid_committee_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_committee_answer_list[$answered_option_id]['survey_question_answer']:''}}">


                                                        @else
                                                            @if(isset($question->option_value_type) && ($question->option_value_type=='plain')&& ($question->is_others!=1))
                                                                <div class="form-group">
                                                                    <label>
                                                                        {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}
                                                                    </label>
                                                                    <input type="text" class="form-control"
                                                                           name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]"
                                                                           value="{{($answered_option_id!=-1)&&isset($masjid_committee_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_committee_answer_list[$answered_option_id]['survey_question_answer']:''}}">
                                                                </div>

                                                            @elseif($question->is_others==1)

                                                                <label class="radio-inline">

                                                                    <input type="radio" class="green"
                                                                           name="survey_question_answer_with_option_{{$question->survey_questions_id}}"
                                                                           value="{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}_{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($masjid_committee_answer_list[$answered_option_id]['answer_option_id'])&&($masjid_committee_answer_list[$answered_option_id]['answer_option_id']==$question->question_option_id)?'checked':''}} >
                                                                    {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}
                                                                </label>
                                                                <input type="text"
                                                                       name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]"
                                                                       value="{{($answered_option_id!=-1)&&isset($masjid_committee_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_committee_answer_list[$answered_option_id]['survey_question_answer']:''}}">
                                                            @else
                                                                <label class="radio-inline">
                                                                    <input type="radio" class="green"
                                                                           name="survey_question_answer_with_option_{{$question->survey_questions_id}}"
                                                                           value="{{isset($question->survey_questions_option)?$question->survey_questions_option:''}}_{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($masjid_committee_answer_list[$answered_option_id]['answer_option_id'])&&($masjid_committee_answer_list[$answered_option_id]['answer_option_id']==$question->question_option_id)?'checked':''}} >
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

                                </form>
                            </div>
                        </div>

                        <div id="masjid_info_provider" class="tab-pane fade">
                            <div class="row">
                                <form action="{{url($prefix.'/masjid/provider/info/save/'.$encrypt_masjid_id)}}"
                                      method="POST">
                                    <input type="hidden" name="masjid_id"
                                           value="{{isset($masjid_info->id)&& !empty($masjid_info->id)?$masjid_info->id:''}}">
                                    <input type="hidden" name="masjid_question_type" value="masjid_profile">
                                    {{ csrf_field() }}
                                    <div class="col-md-10">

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

                                </form>
                            </div>
                        </div>


                    </div>
                </div>
            </div>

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

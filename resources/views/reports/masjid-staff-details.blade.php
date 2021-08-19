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
                    <i class="clip-users-2"></i>
                    Masjid Details Search
                    <div class="panel-tools">
                        <a class="btn btn-xs btn-link panel-collapse collapses" data-toggle="tooltip" data-placement="top"
                           title="Show / Hide" href="#">
                        </a>
                        <a class="btn btn-xs btn-link panel-close red-tooltip" data-toggle="tooltip" data-placement="top"
                           title="Close" href="#">
                            <i class="fa fa-times"></i>
                        </a>
                    </div>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <form method="get" action="{{url($prefix.'/single/masjid/staff/details')}}">

                            <div class="col-md-3">
                                <div class="form-group ">
                                    <label for="form-field-select-33">
                                        Staff Type
                                    </label>
                                    <select id="form-field-select-33" class="form-control search-select" name="staff_type">
                                            <!-- <option value="">ALL</option> -->
                                            <option {{isset($_GET['staff_type']) && ($_GET['staff_type']=='masjid_khatib')?'selected':''}} value="masjid_khatib">Masjid Khatib</option>
                                            <option {{isset($_GET['staff_type']) && ($_GET['staff_type']=='masjid_imam')?'selected':''}} value="masjid_imam">Masjid Imam</option>
                                            <option {{isset($_GET['staff_type']) && ($_GET['staff_type']=='masjid_muazzin')?'selected':''}} value="masjid_muazzin">Masjid Muazzin</option>
                                    </select>

                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group ">
                                    <label for="form-field-select-33">
                                        NID
                                    </label>
                                    <input type="text" id="form-field-3" class="form-control" name="user_nid" value="{{isset($_GET['user_nid']) ? $_GET['user_nid'] : ''}}">
                                </div>
                            </div>

                            <!-- <div class="col-md-3">
                                <div class="form-group ">
                                    <label for="form-field-select-33">
                                        Mobile
                                    </label>
                                    <input type="text" id="form-field-3" class="form-control" name="user_mobile" value="{{isset($_GET['user_mobile']) ? $_GET['user_mobile'] : ''}}">
                                </div>
                            </div> -->

                            <div class="col-md-2" style="margin-top:22px;">
                                <div class="form-group">
                                    <input type="submit" class="btn btn-primary" data-toggle1="tooltip" title="View Report"
                                           value="Search">
                                </div>
                            </div>

                        </form>
                        @if(isset($all_masjid_list)&& count($all_masjid_list)>0)
                            @php
                                $response_data = \Request::getQueryString();
                            @endphp
                            <div class="col-md-2" style="margin-top:22px;">
                                <a href="{{url($prefix.'/masjid-reports/list/excel-download?'.$response_data)}}"
                                   class="btn btn-green tooltips" data-toggle1="tooltip" title=""
                                   style="margin-left:10px;" data-original-title="Excel Download">
                                   <i class="clip-file-excel" aria-hidden="true"></i>
                                </a>
                            </div>
                        @endif
                    </div>

                </div>
            </div>

            @if(isset($_GET['staff_type']) && !empty($_GET['staff_type']) && isset($_GET['user_nid']) && !empty($_GET['user_nid']))

                <div class="panel panel-default">
                    <div class="panel-heading">
                        <i class="fa fa-external-link-square"></i>
                        মসজিদের জরিপ ফর্ম

                        @if(isset($masjid_info) && !empty($masjid_info))
                            <span style="float: right;">
                                <a href="{{url($prefix.'/')}}" data-toggle1="tooltip" data-original-title="Excel Download">
                                    <i class="clip-file-excel" ria-hidden="true"></i> Excel
                                </a>
                            </span>
                        @endif

                    </div>
                    <div class="panel-body ">

                            <div class="row">

                                <div class="col-md-12">

                                    @php
                                        $q_counter=1;
                                    @endphp

                                    <div class="form-group">
                                        <div class="fileupload fileupload-new text-center" data-provides="fileupload">
                                            <div class="fileupload-new thumbnail" style="width: 150px; height: 100px;">
                                                @if(isset($masjid_info->masjid_image)&&$masjid_info->masjid_image != '')
                                                    <img src="{{asset($masjid_info->masjid_image)}}" alt="User Profile Photo">
                                                @else
                                                    <img width="150px" height="100px"
                                                         src="{{asset('assets/images/user/official/profile.png')}}"
                                                         alt="User Profile Photo">
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">

                                        <label for="form-field">{{\App\System::EnglishToBangla(($q_counter))}}) মসজিদের রেজিস্ট্রেশন নম্বর : </label>

                                        <input type="text" id="form-field-3" class="form-control" name="masjid_registration_no" value="{{isset($masjid_info->masjid_registration_no)? $masjid_info->masjid_registration_no :''}}">
                                    </div>

                                </div>


                            </div>

                            <div class="row">

                                    <div class="col-md-12">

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


                                                        @else
                                                            @if(isset($question->option_value_type) && ($question->option_value_type=='plain')&& ($question->is_others!=1))
                                                                <div class="form-group">
                                                                    <label>
                                                                        {{isset($question->survey_questions_option)?$question->survey_questions_option:''}}
                                                                    </label>
                                                                    <input type="text" class="form-control"
                                                                           name="survey_question_answer[{{$question->survey_questions_id}}][{{$question->question_option_id}}]"
                                                                           value="{{($answered_option_id!=-1)&&isset($masjid_profile_answer_list[$answered_option_id]['survey_question_answer'])?$masjid_profile_answer_list[$answered_option_id]['survey_question_answer']:''}}">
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

                                        @endif


                                    </div>

                            </div>
                            <div class="row">

                                    <div class="col-md-12">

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
                                        @endif
                                    </div>


                            </div>
                            <div class="row">

                                <div class="col-md-12">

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
                                    @endif


                                </div>
                            </div>
                            <div class="row">

                                <div class="col-md-12">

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
                                    @endif
                                </div>
                            </div>
                            <div class="row">

                                <div class="col-md-12">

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
                                    @endif


                                </div>
                            </div>
                            <div class="row">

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
                                        @endif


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
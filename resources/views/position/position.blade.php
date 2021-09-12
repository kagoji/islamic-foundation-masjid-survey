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
                    Question Type Search
                </div>
                <div class="panel-body">
                    <div class="row">
                        <form method="get" action="{{url($prefix.'/question/position')}}">

                            <div class="col-md-3">
                                <div class="form-group ">
                                    <label for="form-field-select-33">
                                        Question Type
                                    </label>
                                    <select id="form-field-select-33" class="form-control search-select" name="question_type">
                                            <option value="">Please select a type</option>
                                            <option {{isset($_GET['question_type']) && ($_GET['question_type']=='masjid_profile')?'selected':''}} value="masjid_profile">Masjid Profile</option>
                                            <option {{isset($_GET['question_type']) && ($_GET['question_type']=='masjid_staff')?'selected':''}} value="masjid_staff">Masjid Staff</option>
                                            <option {{isset($_GET['question_type']) && ($_GET['question_type']=='masjid_khatib')?'selected':''}} value="masjid_khatib">Masjid Khatib</option>
                                            <option {{isset($_GET['question_type']) && ($_GET['question_type']=='masjid_imam')?'selected':''}} value="masjid_imam">Masjid Imam</option>
                                            <option {{isset($_GET['question_type']) && ($_GET['question_type']=='masjid_muazzin')?'selected':''}} value="masjid_muazzin">Masjid Muazzin</option>
                                            <option {{isset($_GET['question_type']) && ($_GET['question_type']=='masjid_committee')?'selected':''}} value="masjid_committee">Masjid Committee</option>
                                    </select>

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

            @if(isset($_GET['question_type']) && !empty($_GET['question_type']))

                <div class="panel panel-default">
                    <div class="panel-heading">
                        মসজিদের জরিপ প্রশ্ন

                    </div>
                    <div class="panel-body ">

                        <div class="row">

                            <div class="col-md-12">



                                <form role="form" class="form-horizontal" action="{{ url($prefix.'/question/position/update') }}" method="get">

                                    <table class="table table-hover table-bordered table-striped nopadding">
                                        <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Title</th>
                                            <th>Type</th>
                                            <th>Position</th>
                                            <th>Status</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @if(!empty($survey_question_info) && count($survey_question_info) > 0)
                                            @foreach($survey_question_info as $key => $list)
                                                <tr class="draggable" draggable="true">
                                                    <input type="hidden" class="form-control" name="all_id[]" value="{{ $list->id}}">
                                                    <td>{{$key+1}}</td>
                                                    <td>{{$list->survey_questions_title}}</td>
                                                    <td>{{(isset($list->survey_questions_type))? $list->survey_questions_type:''}}</td>
                                                    <td>{{(isset($list->survey_questions_position))? $list->survey_questions_position:''}}</td>
                                                    <td>
                                                        @if($list->masjid_survey_questions_status == 1)
                                                            <span class="label label-success">Publish</span>
                                                        @else
                                                            <span class="label label-danger">Un-publish</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr class="text-center">
                                                <td colspan="5">No Data available</td>
                                            </tr>
                                        @endif
                                        </tbody>
                                    </table>

                                    @if(isset($_GET['question_type']) && !empty($_GET['question_type']) && !empty($survey_question_info) && count($survey_question_info) > 0)

                                        <div class="form-group">
                                            <div class="col-sm-5">
                                            </div>
                                            <div class="col-sm-2">
                                                <input class="btn btn-success btn-squared" name="submit" value="Position Save" type="submit">
                                            </div>
                                            <div class="col-sm-5">
                                            </div>
                                        </div>

                                    @endif

                                </form>



                            </div>
                        </div>

                    </div>
                </div>

            @endif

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


            //drag and drop
            var remove = document.querySelector('.draggable');

            function dragStart(e) {
              this.style.opacity = '0.4';
              dragSrcEl = this;
              e.dataTransfer.effectAllowed = 'move';
              e.dataTransfer.setData('text/html', this.innerHTML);
            };

            function dragEnter(e) {
              this.classList.add('over');
            }

            function dragLeave(e) {
              e.stopPropagation();
              this.classList.remove('over');
            }

            function dragOver(e) {
              e.preventDefault();
              e.dataTransfer.dropEffect = 'move';
              return false;
            }

            function dragDrop(e) {
              if (dragSrcEl != this) {
                dragSrcEl.innerHTML = this.innerHTML;
                this.innerHTML = e.dataTransfer.getData('text/html');
              }
              return false;
            }

            function dragEnd(e) {
              var listItens = document.querySelectorAll('.draggable');
              [].forEach.call(listItens, function(item) {
                item.classList.remove('over');
              });
              this.style.opacity = '1';
            }

            function addEventsDragAndDrop(el) {
              el.addEventListener('dragstart', dragStart, false);
              el.addEventListener('dragenter', dragEnter, false);
              el.addEventListener('dragover', dragOver, false);
              el.addEventListener('dragleave', dragLeave, false);
              el.addEventListener('drop', dragDrop, false);
              el.addEventListener('dragend', dragEnd, false);
            }

            var listItens = document.querySelectorAll('.draggable');
            [].forEach.call(listItens, function(item) {
              addEventsDragAndDrop(item);
            });

            //drag and drop end


        });

    </script>
@endsection
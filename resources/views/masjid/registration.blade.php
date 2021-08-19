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
                    <i class="fa fa-external-link-square"></i>
                    মসজিদের রেজিস্ট্রেশন নম্বরঃ
                    <div class="panel-tools">
                        <a class="btn btn-xs btn-link panel-collapse collapses" href="#">
                        </a>
                        <a class="btn btn-xs btn-link panel-close" href="#">
                            <i class="fa fa-times"></i>
                        </a>
                    </div>
                </div>
                <form class="" role="form" action="{{ url($prefix.'/masjid/registration') }}" method="POST">
                    <div class="panel-body registration_number">
                        {{ csrf_field() }}
                        <table class="table table-hover table-bordered digit-group" data-group-name="digits"
                               data-autosubmit="false" autocomplete="off">
                            <thead>
                            <tr>
                                <th colspan="2">জেলা কোড</th>
                                <th colspan="3">উপজেলা কোড</th>
                                <th colspan="4">মসজিদের নম্বর</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td><input type="text" id="digit-1" name="digits[]" data-next="digit-2"/></td>
                                <td><input type="text" id="digit-2" name="digits[]" data-next="digit-3"
                                           data-previous="digit-1"/></td>
                                <td><input type="text" id="digit-3" name="digits[]" data-next="digit-4"
                                           data-previous="digit-2"/></td>
                                <td><input type="text" id="digit-4" name="digits[]" data-next="digit-5"
                                           data-previous="digit-3"/></td>
                                <td><input type="text" id="digit-5" name="digits[]" data-next="digit-6"
                                           data-previous="digit-4"/></td>
                                <td><input type="text" id="digit-6" name="digits[]" data-next="digit-7"
                                           data-previous="digit-5"/></td>
                                <td><input type="text" id="digit-7" name="digits[]" data-next="digit-8"
                                           data-previous="digit-6"/></td>
                                <td><input type="text" id="digit-8" name="digits[]" data-next="digit-9"
                                           data-previous="digit-7"/></td>
                                <td><input type="text" id="digit-9" name="digits[]" data-previous="digit-8"/></td>

                            </tr>
                            </tbody>
                            <tfoot>
                            <tr>
                                <td colspan="9">
                                    <button class="btn btn-info registration_add">ADD</button>
                                </td>
                            </tr>
                            </tfoot>
                        </table>
                    </div>
                </form>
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

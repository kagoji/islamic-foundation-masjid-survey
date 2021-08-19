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
            <div class="panel panel-default">
                <div class="panel-heading">
                </div>
                <div class="panel-body ">
                    <form action="{{ url($prefix.'/masjid/registration') }}" method="POST" enctype="multipart/form-data">
                        <div class="col-md-12">
                            <div class="col-md-5">
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        <i class="fa fa-external-link-square"></i>
                                       * মসজিদের রেজিস্ট্রেশন নম্বরঃ
                                        <div class="panel-tools">
                                            <a class="btn btn-xs btn-link panel-collapse collapses" href="#">
                                            </a>
                                            <a class="btn btn-xs btn-link panel-close" href="#">
                                                <i class="fa fa-times"></i>
                                            </a>
                                        </div>
                                    </div>
                                        <div class="panel-body registration_number" >
                                            {{ csrf_field() }}
                                            <table class="table table-hover table-bordered digit-group" data-group-name="digits"
                                                data-autosubmit="false" autocomplete="off">
                                                <thead>
                                            <!-- <tr>
                                                    <th colspan="2">বিভাগ কোড</th>
                                                    <th colspan="2">জেলা কোড</th>
                                                    <th colspan="3">উপজেলা কোড</th>
                                                    <th colspan="4">ইউনিয়ন কোড</th>
                                                </tr>
                                            -->
                                                <tr>
                                                    <th colspan="2">
                                                        <select id="form-field-select-33" class="division_change form-control search-select"
                                                        name="division">
                                                            @if(isset($all_divisions) && !empty($all_divisions) && count($all_divisions)>0)
                                                                <option value="0">বিভাগ কোড</option>
                                                                @foreach($all_divisions as $key =>$divisions)
                                                                    <option data-code="{{$divisions->division_code}}"  value="{{$divisions->id}}">{{$divisions->division_bn_name}}
                                                                        -{{$divisions->division_code}}</option>
                                                                @endforeach
                                                            @endif
                                                        </select>
                                                    </th>
                                                    <th colspan="2">
                                                        <select id="form-field-select-34" class="district_change form-control district_list"
                                                        name="district">
                                                            <option value="0">জেলা কোড</option>

                                                        </select>
                                                    </th>
                                                    <th colspan="2">
                                                        <select id="form-field-select-35" class="upazila_change form-control  upazila_list"
                                                        name="upazila">
                                                            <option value="0">উপজেলা কোড</option>
                                                        </select>
                                                    </th>
                                                    <th colspan="2">
                                                        <select id="form-field-select-36" class="union_change form-control union_list"
                                                        name="union">
                                                            <option value="0">ইউনিয়ন কোড</option>
                                                        </select>
                                                    </th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr>
                                                    <td><input type="text" id="digit-1" name="digits[]" data-next="digit-2" required/></td>
                                                    <td><input type="text" id="digit-2" name="digits[]" data-next="digit-3"
                                                            data-previous="digit-1" required/></td>
                                                    <td><input type="text" id="digit-3" name="digits[]" data-next="digit-4"
                                                            data-previous="digit-2" required/></td>
                                                    <td><input type="text" id="digit-4" name="digits[]" data-next="digit-5"
                                                            data-previous="digit-3" required/></td>
                                                    <td><input type="text" id="digit-5" name="digits[]" data-next="digit-6"
                                                            data-previous="digit-4" required/></td>
                                                    <td><input type="text" id="digit-6" name="digits[]" data-next="digit-7"
                                                            data-previous="digit-5" required/></td>
                                                    <td><input type="text" id="digit-7" name="digits[]" data-next="digit-8"
                                                            data-previous="digit-6" required/></td>
                                                    <td><input type="text" id="digit-8" name="digits[]" data-next="digit-9"
                                                            data-previous="digit-7" required/></td>

                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                </div>

                                <!-- END Categoreis -->
                            </div>


                            <div class="col-md-5">
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        <i class="fa fa-external-link-square"></i>
                                        * মসজিদের ছবিঃ
                                        <div class="panel-tools">
                                            <a class="btn btn-xs btn-link panel-collapse collapses" href="#">
                                            </a>
                                            <a class="btn btn-xs btn-link panel-close" href="#">
                                                <i class="fa fa-times"></i>
                                            </a>
                                        </div>
                                    </div>

                                        <div class="panel-body ">
                                            <div class="form-group">
                                                <div class="fileupload fileupload-new" data-provides="fileupload">
                                                    <div class="fileupload-new thumbnail">
                                                        @if(isset($masjid_info->masjid_image)&&$masjid_info->masjid_image != '')
                                                            <img src="{{asset($masjid_info->masjid_image)}}" alt="User Profile Photo">
                                                        @else
                                                            <img width="150px" height="100px"
                                                                src="{{asset('assets/images/masjid-defulat.jpg')}}"
                                                                alt="Masjid Image">
                                                        @endif
                                                    </div>
                                                    <div class="fileupload-preview fileupload-exists thumbnail"
                                                        style="max-width: 150px; max-height: 100px; line-height: 20px;"></div>
                                                    <div>
                                                        <span class="btn btn-light-grey btn-file"><span
                                                                    class="fileupload-new"><i
                                                                        class="fa fa-picture-o"></i> Select image</span><span
                                                                    class="fileupload-exists"><i
                                                                        class="fa fa-picture-o"></i> Change</span>
                                                            <input type="file" name="masjid_image" value="" required>
                                                        </span>
                                                        <a href="#" class="btn fileupload-exists btn-light-grey" data-dismiss="fileupload">
                                                            <i class="fa fa-times"></i> Remove
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                </div>
                                <!-- END Categoreis -->
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="col-md-5">
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        <i class="fa fa-external-link-square"></i>
                                        * মসজিদের অবস্থান
                                        <div class="panel-tools">
                                            <a class="btn btn-xs btn-link panel-collapse collapses" href="#">
                                            </a>
                                            <a class="btn btn-xs btn-link panel-close" href="#">
                                                <i class="fa fa-times"></i>
                                            </a>
                                        </div>
                                    </div>

                                    <div class="panel-body buttons-widget">
                                        <div class="form-group col-md-6">
                                            <label> Lat </label>
                                            <input type="text" id="majid_lat" class="form-control " name="majid_latitude" value="" required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label> Long </label>
                                            <input type="text" id="majid_lon" class="form-control" name="majid_longitude" value="" required>
                                        </div>

                                        <button type="button" class="btn btn-info" onclick="showPosition();">Get Location</button>

                                    </div>


                                </div>
                                <!-- END Categoreis -->
                            </div>
                        </div>
                        <p>
                            <input type="submit" value="Create" class="btn-purple btn-lg" style="margin-left: 26px;">
                        </p>

                    </form>
                </div>
            </div>
        </div>
@endsection

@section('JScript')
    <script>
        $(function () {

            var site_url = $('.site_url').val();
            var site_prefix = $('.site_prefix').val();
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

            /*GetDistrict By Division*/
            $('.division_change').on('change', function (e) {
                e.preventDefault();
                var optionSelected = $(this).find("option:selected");
                var division_id = optionSelected.val();
                var division_code = optionSelected.data('code');

                console.log('Div ID '+division_id);
                console.log('Div CODE'+division_code);
                if (division_id != "0") {
                    $.ajax({
                        type: 'GET',
                        url: site_url + site_prefix + '/get-district/by-division-'+division_id,
                    }).done(function (response) {

                        let str = division_code;
                        var digits = str.split("");
                        $('#digit-1').val(digits[0]);
                        $('#digit-2').val(digits[1]);

                        $('.district_list').html(response)
                    }).fail(function (response) {

                    })
                }
            });

            /*GetUpazila By District*/
            $('.district_change').on('change', function (e) {
                e.preventDefault();
                var optionSelected = $(this).find("option:selected");
                var district_id = optionSelected.val();
                var district_code = optionSelected.data('code');

                console.log('Dis ID '+district_id);
                console.log('Dis CODE'+district_code);
                if (district_id != "0") {
                    $.ajax({
                        type: 'GET',
                        url: site_url + site_prefix + '/get-upazila/by-district-'+district_id,
                    }).done(function (response) {

                        let str = district_code;
                        var digits = str.split("");
                        $('#digit-3').val(digits[0]);
                        $('#digit-4').val(digits[1]);

                        $('.upazila_list').html(response)
                    }).fail(function (response) {

                    })
                }
            });

            /*GetUnion by Upazila*/
            $('.upazila_change').on('change', function (e) {
                e.preventDefault();
                var optionSelected = $(this).find("option:selected");
                var upazila_id = optionSelected.val();
                var upazila_code = optionSelected.data('code');

                console.log('Upz ID '+upazila_id);
                console.log('Upz CODE'+upazila_code);
                if (upazila_id != "0") {
                    $.ajax({
                        type: 'GET',
                        url: site_url + site_prefix + '/get-union/by-upazila-'+upazila_id,
                    }).done(function (response) {

                        let str = upazila_code;
                        var digits = str.split("");
                        $('#digit-5').val(digits[0]);
                        $('#digit-6').val(digits[1]);

                        $('.union_list').html(response)
                    }).fail(function (response) {

                    })
                }
            });

            /*GetUnion by Upazila*/
            $('.union_change').on('change', function (e) {
                e.preventDefault();
                var optionSelected = $(this).find("option:selected");
                var union_id = optionSelected.val();
                var union_code = optionSelected.data('code');

                console.log('Uni ID '+union_id);
                console.log('Uni CODE'+union_code);
                if (union_id != "0") {

                    let str = union_code;
                    var digits = str.split("");
                    $('#digit-7').val(digits[0]);
                    $('#digit-8').val(digits[1]);

                }
            });


        });

    </script>
    <script>

        function showPosition() {
            if(navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    var positionInfo = "Your current position is (" + "Latitude: " + position.coords.latitude + ", " + "Longitude: " + position.coords.longitude + ")";
                    document.getElementById("majid_lat").value = position.coords.latitude;
                    document.getElementById("majid_lon").value = position.coords.longitude;
                });
            } else {
                alert("Sorry, your browser does not support HTML5 geolocation.");
            }
        }
    </script>
@endsection

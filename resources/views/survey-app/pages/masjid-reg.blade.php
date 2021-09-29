@extends('survey-app.layout.app')
@section('content')
<div class="loginBody profileBody pt-5">
    {{-- <div class="goBack" onclick="location.href='{{url('/app/survey-app/profile')}}';" >
        <i class="fa fa-angle-left"></i>
    </div> --}}
    <div class="loginFormWrap mosqListWrap pt-5 mt-5">
        <h2 class="loginTitle">Masjid Registration</h2>
        <form action="{{ url('/app/survey-app/masjid/registration') }}" method="POST" enctype="multipart/form-data">
            {{ csrf_field() }}
            <div class="uploadMosqPic">
                <div class="mosqImg">
                    <div class="profileImgWrap">
                        <img src="{{asset('survey-app/img/mosq.png')}}" alt="img" class="img-fluid" id="uploadedImg">
                    </div>
                    <div class="uploadImg">
                        <label for="upload">
                            <input type="file" id="upload" name="masjid_image" required>
                            <i class="fa fa-camera"></i> Select Image
                        </label>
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
                <div class="formSingleItem">
                    <h3 class="formTitle">মসজিদের অবস্থান </h3>
                    <div class="row">
                        <div class="col-6">
                            <div class="location">
                                <p>Lat</p>
                                <input type="text" id="majid_lat" class="form-control " name="majid_latitude" value="" readonly>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="location">
                                <p>Long</p>
                                <input type="text" id="majid_lon" class="form-control" name="majid_longitude" value="" readonly>
                            </div>
                        </div>
                        {{-- <div class="col-6">
                            <div class="location">
                                <button type="button" class="btn btn-success" onclick="showPosition();">Get Location</button>
                            </div>
                        </div> --}}
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <iframe id="masjidLocation"  width="360" height="270" frameborder="0" style="border:0"></iframe>
                        </div>

                    </div>
                </div>
                <div class="formSingleItem">
                    <h3 class="formTitle">মসজিদের রেজিস্ট্রেশন নম্বরঃ</h3>
                    <div class="regFormInner">
                        <div class="row">
                            <div class="col-6">
                                <div class="selectBoxItem mb-4">

                                    <select id="form-field-select-33" class="division_change form-control search-select" name="division" required>
                                        @if(isset($all_divisions) && !empty($all_divisions) && count($all_divisions)>0)
                                            <option value="">বিভাগ</option>
                                            @foreach($all_divisions as $key =>$divisions)
                                                <option data-code="{{$divisions->division_code}}"  value="{{$divisions->id}}">{{$divisions->division_bn_name}}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                    <div class="selectCodeWrap">
                                        <div class="codeItem">
                                            <div id="digit-1" class="codeInner">0</div>
                                        </div>
                                        <div class="codeItem">
                                            <div id="digit-2" class="codeInner">0</div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="col-6">
                                <div class="selectBoxItem mb-4">
                                    <select id="form-field-select-34" class="district_change form-control district_list"
                                                        name="district" required>
                                        <option value="">জেলা </option>

                                    </select>
                                    <div class="selectCodeWrap">
                                        <div class="codeItem">
                                            <div id="digit-3" class="codeInner">0</div>
                                        </div>
                                        <div class="codeItem">
                                            <div id="digit-4" class="codeInner">0</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="selectBoxItem">
                                    <select id="form-field-select-35" class="upazila_change form-control  upazila_list"
                                                        name="upazila" required>
                                        <option value="">উপজেলা </option>
                                    </select>
                                    <div class="selectCodeWrap">
                                        <div class="codeItem">
                                            <div id="digit-5" class="codeInner">0</div>
                                        </div>
                                        <div class="codeItem">
                                            <div id="digit-6" class="codeInner">0</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="selectBoxItem">
                                    <select id="form-field-select-36" class="union_change form-control union_list"
                                                        name="union" required>
                                        <option value="">ইউনিয়ন </option>
                                    </select>
                                    <div class="selectCodeWrap">
                                        <div class="codeItem">
                                            <div id="digit-7" class="codeInner">0</div>
                                        </div>
                                        <div class="codeItem">
                                            <div id="digit-8" class="codeInner">0</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" class="digit-1" name="digits[]" />
                            <input type="hidden" class="digit-2" name="digits[]" />
                            <input type="hidden" class="digit-3" name="digits[]" />
                            <input type="hidden" class="digit-4" name="digits[]" />
                            <input type="hidden" class="digit-5" name="digits[]" />
                            <input type="hidden" class="digit-6" name="digits[]" />
                            <input type="hidden" class="digit-7" name="digits[]" />
                            <input type="hidden" class="digit-8" name="digits[]" />
                        </div>
                    </div>
                </div>

            </div>
            <div class="submitForm">
                <div class="submitBtnWrap">
                    <input class="btn btnSubmit btn-success form-control" type="submit" value="Submit">
            </div>
        </form>
    </div>
</div>
@endsection
@section('JScript')
    <script>
        $(function () {

            var site_url = $('.site_url').val();
            var site_prefix = $('.site_prefix').val();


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

                        let str = division_code.toString();

                        var digits = str.split("");
                        $('#digit-1').html(digits[0]);
                        $('#digit-2').html(digits[1]);

                        $('.digit-1').val(digits[0]);
                        $('.digit-2').val(digits[1]);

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

                        let str = district_code.toString();
                        var digits = str.split("");
                        $('#digit-3').html(digits[0]);
                        $('#digit-4').html(digits[1]);
                        $('.digit-3').val(digits[0]);
                        $('.digit-4').val(digits[1]);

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

                        let str = upazila_code.toString();
                        var digits = str.split("");
                        $('#digit-5').html(digits[0]);
                        $('#digit-6').html(digits[1]);
                        $('.digit-5').val(digits[0]);
                        $('.digit-6').val(digits[1]);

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

                    let str = union_code.toString();
                    var digits = str.split("");
                    $('#digit-7').html(digits[0]);
                    $('#digit-8').html(digits[1]);
                    $('.digit-7').val(digits[0]);
                    $('.digit-8').val(digits[1]);

                }
            });


        });

    </script>
    <script>

        $( document ).ready(function() {
            if(navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    var positionInfo = "Your current position is (" + "Latitude: " + position.coords.latitude + ", " + "Longitude: " + position.coords.longitude + ")";
                    document.getElementById("majid_lat").value = position.coords.latitude;
                    document.getElementById("majid_lon").value = position.coords.longitude;
                    var srcUrl="https://maps.google.com/maps?q="+position.coords.latitude+","+position.coords.longitude+"&z=17&output=embed";
                    $("#masjidLocation").attr("src", srcUrl);

                });
            } else {
                alert("Sorry, your browser does not support HTML5 geolocation.");
            }
        });

        function showPosition() {
            if(navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    var positionInfo = "Your current position is (" + "Latitude: " + position.coords.latitude + ", " + "Longitude: " + position.coords.longitude + ")";
                    document.getElementById("majid_lat").value = position.coords.latitude;
                    document.getElementById("majid_lon").value = position.coords.longitude;
                });
            } else {
                alert("Please,Allow your location in browser.");
            }
        }
    </script>

@endsection

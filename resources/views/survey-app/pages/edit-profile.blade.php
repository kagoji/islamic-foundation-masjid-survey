@extends('survey-app.layout.app')
@section('Css')
    <style>
        .userTab {
            /*border-bottom: none;*/
            margin-bottom: 30px;
        }

        .userTab .nav-item {
            margin: 0;
        }

        .userTab .nav-item .nav-link {
            border: none;
            border-bottom: 4px solid transparent;
            font-size: 15px;
            padding: 10px 0;
            margin-right: 30px;
            color: #000;
        }

        .userTab .nav-item .nav-link.active {
            border-color: #28a745;
            /*color: #28a745;*/
        }
        .uploadMosqPic .mosqImg.editprofile-round .profileImgWrap {
            width: 200px;
            border-radius: 50%;
            height: 200px;
            margin: 0 auto 50px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
@endsection
@section('content')
<div class="loginBody profileBody pt-5">
    <div class="loginFormWrap mosqListWrap pt-5 mt-5">
        <h2 class="loginTitle">Profile</h2>
        <ul class="nav nav-tabs userTab" id="myTab" role="tablist">
            <li class="nav-item">
                <a class="nav-link {{isset($tab) && ($tab=='overview_tab') ? 'active' : ''}}" id="home-tab" data-toggle="tab" href="#Overview" role="tab"
                   aria-controls="Overview" aria-selected="true">Overview</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{isset($tab) && ($tab=='password_tab') ? 'active' : ''}}" id="profile-tab" data-toggle="tab" href="#ChangePassword" role="tab"
                   aria-controls="ChangePassword" aria-selected="false">Change Password</a>
            </li>
        </ul>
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
        <div class="tab-content" id="myTabContent">
            <div class="tab-pane fade {{isset($tab) && ($tab=='overview_tab') ? 'show active' : ''}}" id="Overview" role="tabpanel" aria-labelledby="home-tab">
                <form action="{{url('/app/survey-app/profile/image/update')}}" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="_token" value="{{csrf_token()}}" >
                    <div class="uploadMosqPic">
                        <div class="mosqImg editprofile-round">
                            <div class="profileImgWrap">
                                <img id="uploadedImg" src="{{ \Auth::check() && !empty(\Auth::user()->user_profile_image)? asset(\Auth::user()->user_profile_image):  asset('survey-app/img/user.png')}}" alt="img" class="img-fluid">
                            </div>
                            <div class="uploadImg text-center">
                                <label for="upload" id="forUploadImg">
                                    <input type="file" id="upload" name="image_url">
                                    <i class="fa fa-camera"></i> Change Image
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="userInfo">
                        <table class="table table-condensed table-hover">
                            <thead>
                                <tr>
                                    <th colspan="3">Contact Information</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Name:</td>
                                    <td>
                                        {{ \Auth::check() && !empty(\Auth::user()->name)? \Auth::user()->name:''}}
                                    </td>

                                </tr>

                                <tr>
                                    <td>Email :</td>
                                    <td>
                                        {{ \Auth::check() && !empty(\Auth::user()->email)? \Auth::user()->email:''}}
                                    </td>
                                </tr>
                                <tr>
                                    <td>Mobile :</td>
                                    <td>
                                        {{ \Auth::check() && !empty(\Auth::user()->mobile_number)? \Auth::user()->mobile_number:''}}
                                    </td>

                                </tr>


                            </tbody>
                        </table>
                        <table class="table table-condensed table-hover">
                            <thead>
                                <tr>
                                    <th colspan="3">General information</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Position :</td>
                                    <td> {{ \Auth::check() && !empty(\Auth::user()->user_type)? \Auth::user()->user_type:''}}</td>
                                </tr>
                                <tr>
                                    <td>NID :</td>
                                    <td>{{ \Auth::check() && !empty(\Auth::user()->user_nid)? \Auth::user()->user_nid:''}}</td>
                                </tr>
                                <tr>
                                    <td>Address :</td>
                                    <td>{{ \Auth::check() && !empty(\Auth::user()->user_address)? \Auth::user()->user_address:''}}</td>
                                    <td><a href="" class="show-tab"></a></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <br>
                    <div class="submitBtn">
                        <button class="btn btn-success form-control" type="submit">Update</button>
                    </div>
                </form>
            </div>
            <div class="tab-pane fade {{isset($tab) && ($tab=='password_tab') ? 'show active' : ''}}" id="ChangePassword" role="tabpanel" aria-labelledby="profile-tab">
                <form action="{{url('/app/survey-app/profile/change/password')}}" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="_token" value="{{csrf_token()}}" >
                    <div class="uploadMosqPic">
                        <div class="mosqImg editprofile-round">
                            <div class="profileImgWrap">
                                <img id="uploadedImg" src="{{ \Auth::check() && !empty(\Auth::user()->user_profile_image)? asset(\Auth::user()->user_profile_image):  asset('survey-app/img/user.png')}}" alt="img" class="img-fluid">
                            </div>

                        </div>
                    </div>
                    <div class="userInfo">
                        <div class="row">
                            <div class="col-md-12 form-group">
                                <p>Current Password</p>
                                <input type="password" name="current_password" placeholder="Current Password"
                                       class="form-control" value="" required>
                            </div>
                            <div class="col-md-12 form-group">
                                <p>New Password</p>
                                <input type="password" name="new_password" placeholder="New Password"
                                       class="form-control" value="" required>
                            </div>
                            <div class="col-md-12 form-group">
                                <p>Confirm Password</p>
                                <input type="password" name="confirm_password" placeholder="Confirm Password"
                                       class="form-control" value="" required>
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="submitBtn">
                        <button class="btn btn-success form-control" type="submit">Update</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection

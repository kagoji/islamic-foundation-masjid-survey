@extends('survey-app.layout.app')
@section('content')
    <div class="loginBody profileBody">
        <div class="topImg">
            <div class="profileImg">
                <div class="profileImgWrap">
                    <img src="{{ \Auth::check() && !empty(\Auth::user()->user_profile_image)? asset(\Auth::user()->user_profile_image):  asset('survey-app/img/user.png')}}" alt="img" class="img-fluid">
                </div>
            </div>
            @if(\Auth::check())

                <div class="regBtn">
                    <div onclick="location.href='{{url('/app/survey-app/edit-profile')}}';" class="btn btn-success"><span class="fa fa-pencil"></span> Edit Profile</div>
                </div>

            @endif

        </div>
        <div class="container">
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
        </div>

        <div class="loginFormWrap mosqListWrap">
            <h2 class="loginTitle">Masjid List <span class="addBtn">
                <div onclick="location.href='{{url('/app/survey-app/masjid/registration')}}';" class="btn btn-success "><span class="fa fa-plus"></span> Add new</div></span></h2>
            <div class="mosqList">
                <div class="table-responsive">
                    <table class="table">
                        <tr>

                            <th>Reg No.</th>
                            <th>Name</th>
                            <th>Action</th>
                        </tr>
                        @if(isset($all_masjid_list) && count($all_masjid_list)>0)
                            @foreach ($all_masjid_list as $key => $masjid )
                                <tr>

                                    <td>{{$masjid->masjid_registration_no}}</td>
                                    <td>{{Str::limit($masjid->masjid_name,20,'..')}}</td>
                                    <td>
                                        <div class="dropdown">
                                            <button class="btn btn-success dropdown-toggle" type="button" id="dropdownMenuButton"
                                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-cog"></i>
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <div class="dropdown-item" onclick="location.href='{{url($prefix.'/masjid/survey/questions',base64_encode($masjid->id))}}';" ><i class="fa fa-pencil "></i> Edit</div>
                                                <div class="dropdown-item" onclick="location.href='{{url($prefix.'/masjid/details/information',base64_encode($masjid->id))}}';" ><i class="fa fa-file-text-o"></i>  View Details</div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>

                            @endforeach
                        @else
                            <tr>
                                <td colspan="3">No data vailable</td>
                            </tr>
                        @endif
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

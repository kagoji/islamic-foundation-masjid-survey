@extends('survey-app.layout.app')
@section('content')
    <div class="loginBody profileBody">
        <div class="topImg">
            <div class="profileImg">
                <div class="profileImgWrap">
                    <img src="{{asset('survey-app/img/user.png')}}" alt="img" class="img-fluid">
                </div>
            </div>
            @if(\Auth::check())

                <div class="regBtn">
                    <a  href="{{url('/app/survey-app/auth/logout',isset(\Auth::user()->email) ? \Auth::user()->email : '')}}" class="btn btn-success">Logout</a>
                </div>

            @endif

        </div>
        <div class="loginFormWrap mosqListWrap">
            <h2 class="loginTitle">Masjid List</h2>
            <div class="mosqList">
                <div class="table-responsive">
                    <table class="table">
                        <tr>
                            <th>Reg No.</th>
                            <th>Name</th>
                            <th>Action</th>
                        </tr>
                        <tr>
                            <td>060301020002</td>
                            <td>Palong Bazar Jame Masjid</td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-success dropdown-toggle" type="button" id="dropdownMenuButton"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fa fa-cog"></i>
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <a class="dropdown-item" href="#"><i class="fa fa-pencil "></i> Edit</a>
                                        <a class="dropdown-item" href="#"><i class="fa fa-trash-o "></i> Delete</a>
                                        <a class="dropdown-item" href="#"><i class="fa fa-file-text-o"></i>  View Details</a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>060301020002</td>
                            <td>Palong Bazar Jame Masjid</td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-success dropdown-toggle" type="button" id="dropdownMenuButton"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fa fa-cog"></i>
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <a class="dropdown-item" href="#"><i class="fa fa-pencil "></i> Edit</a>
                                        <a class="dropdown-item" href="#"><i class="fa fa-trash-o "></i> Delete</a>
                                        <a class="dropdown-item" href="#"><i class="fa fa-file-text-o"></i>  View Details</a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>060301020002</td>
                            <td>Palong Bazar Jame Masjid</td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-success dropdown-toggle" type="button" id="dropdownMenuButton"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fa fa-cog"></i>
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <a class="dropdown-item" href="#"><i class="fa fa-pencil "></i> Edit</a>
                                        <a class="dropdown-item" href="#"><i class="fa fa-trash-o "></i> Delete</a>
                                        <a class="dropdown-item" href="#"><i class="fa fa-file-text-o"></i>  View Details</a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>060301020002</td>
                            <td>Palong Bazar Jame Masjid</td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-success dropdown-toggle" type="button" id="dropdownMenuButton"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fa fa-cog"></i>
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <a class="dropdown-item" href="#"><i class="fa fa-pencil "></i> Edit</a>
                                        <a class="dropdown-item" href="#"><i class="fa fa-trash-o "></i> Delete</a>
                                        <a class="dropdown-item" href="#"><i class="fa fa-file-text-o"></i>  View Details</a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>060301020002</td>
                            <td>Palong Bazar Jame Masjid</td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-success dropdown-toggle" type="button" id="dropdownMenuButton"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fa fa-cog"></i>
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <a class="dropdown-item" href="#"><i class="fa fa-pencil "></i> Edit</a>
                                        <a class="dropdown-item" href="#"><i class="fa fa-trash-o "></i> Delete</a>
                                        <a class="dropdown-item" href="#"><i class="fa fa-file-text-o"></i>  View Details</a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>060301020002</td>
                            <td>Palong Bazar Jame Masjid</td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-success dropdown-toggle" type="button" id="dropdownMenuButton"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fa fa-cog"></i>
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <a class="dropdown-item" href="#"><i class="fa fa-pencil "></i> Edit</a>
                                        <a class="dropdown-item" href="#"><i class="fa fa-trash-o "></i> Delete</a>
                                        <a class="dropdown-item" href="#"><i class="fa fa-file-text-o"></i>  View Details</a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>060301020002</td>
                            <td>Palong Bazar Jame Masjid</td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-success dropdown-toggle" type="button" id="dropdownMenuButton"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fa fa-cog"></i>
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <a class="dropdown-item" href="#"><i class="fa fa-pencil "></i> Edit</a>
                                        <a class="dropdown-item" href="#"><i class="fa fa-trash-o "></i> Delete</a>
                                        <a class="dropdown-item" href="#"><i class="fa fa-file-text-o"></i>  View Details</a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>060301020002</td>
                            <td>Palong Bazar Jame Masjid</td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-success dropdown-toggle" type="button" id="dropdownMenuButton"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fa fa-cog"></i>
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <a class="dropdown-item" href="#"><i class="fa fa-pencil "></i> Edit</a>
                                        <a class="dropdown-item" href="#"><i class="fa fa-trash-o "></i> Delete</a>
                                        <a class="dropdown-item" href="#"><i class="fa fa-file-text-o"></i>  View Details</a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

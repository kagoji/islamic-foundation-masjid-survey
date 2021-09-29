@extends('survey-app.layout.app')
@section('content')
    <div class="loginBody">
        <div class="topImg">
            <div class="imgWrap loginImg">
                <img src="{{asset('survey-app/img/islami-foundation-logo.png')}}" alt="img" class="img-fluid">
            </div>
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
        <div class="loginFormWrap">
            <h2 class="loginTitle">Login</h2>
            <form action="{{ url('/app/survey-app/login') }}" method="post" class="loginForm">
                <input type="hidden" name="_token" value="{{csrf_token()}}">
                <div class="form-group">
                    <div class="loginInput">
                        <span class="icon"><i class="fa fa-envelope"></i></span>
                        <input type="email" name="email" class="form-control" placeholder="E-mail" required>
                    </div>
                </div>
                <div class="form-group">
                    <div class="loginInput">
                        <span class="icon"><i class="fa fa-lock"></i></span>
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                    </div>
                </div>
                <div class="form-group">
                    <div class="loginBtnWrap">
                        <input class="btn loginBtn btn-success form-control" type="submit" value="Login">
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

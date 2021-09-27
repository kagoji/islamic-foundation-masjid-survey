@extends('survey-app.layout.app')
@section('content')
    <div class="loginBody">
        <div class="topImg">
            <div class="imgWrap">
                <img src="{{asset('survey-app/img/decorative_ramadan_kareem_background_in_gold_and_white_0104.jpg')}}" alt="img" class="img-fluid">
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
                        <button class="btn loginBtn btn-success" type="submit">Login</button>
                        <p><a href="#">Forgot password?</a></p>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

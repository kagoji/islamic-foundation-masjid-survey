@extends('survey-app.layout.app')
@section('content')
<div class="loginBody profileBody pt-5">
    <div class="loginFormWrap mosqListWrap pt-5 mt-5">
        <h2 class="loginTitle">Masjid Registration</h2>
        <form action="">
            <div class="uploadMosqPic">
                <div class="mosqImg">
                    <div class="profileImgWrap">
                        <img src="{{asset('survey-app/img/mosq.jpg')}}" alt="img" class="img-fluid">
                    </div>
                    <div class="uploadImg">
                        <label for="upload">
                            <input type="file" id="upload">
                            <i class="fa fa-camera"></i> Select Or Drag Image
                        </label>
                    </div>
                </div>
            </div>
            <div class="regForm">
                <div class="formSingleItem">
                    <h3 class="formTitle">মসজিদের রেজিস্ট্রেশন নম্বরঃ</h3>
                    <div class="regFormInner">
                        <div class="row">
                            <div class="col-6">
                                <div class="selectBoxItem mb-4">
                                    <select class="form-control">
                                        <option value="0">বিভাগ</option>
                                        <option value="খুলনা">খুলনা</option>
                                        <option value="খুলনা">খুলনা</option>
                                        <option value="খুলনা">খুলনা</option>
                                        <option value="খুলনা">খুলনা</option>
                                        <option value="খুলনা">খুলনা</option>
                                        <option value="খুলনা">খুলনা</option>
                                    </select>
                                    <div class="selectCodeWrap">
                                        <div class="codeItem">
                                            <div class="codeInner">0</div>
                                        </div>
                                        <div class="codeItem">
                                            <div class="codeInner">3</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="selectBoxItem mb-4">
                                    <select class="form-control">
                                        <option value="0">জেলা</option>
                                        <option value="খুলনা">খুলনা</option>
                                        <option value="খুলনা">খুলনা</option>
                                        <option value="খুলনা">খুলনা</option>
                                        <option value="খুলনা">খুলনা</option>
                                        <option value="খুলনা">খুলনা</option>
                                        <option value="খুলনা">খুলনা</option>
                                    </select>
                                    <div class="selectCodeWrap">
                                        <div class="codeItem">
                                            <div class="codeInner">0</div>
                                        </div>
                                        <div class="codeItem">
                                            <div class="codeInner">3</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="selectBoxItem">
                                    <select class="form-control">
                                        <option value="0">উপজেলা</option>
                                        <option value="খুলনা">খুলনা</option>
                                        <option value="খুলনা">খুলনা</option>
                                        <option value="খুলনা">খুলনা</option>
                                        <option value="খুলনা">খুলনা</option>
                                        <option value="খুলনা">খুলনা</option>
                                        <option value="খুলনা">খুলনা</option>
                                    </select>
                                    <div class="selectCodeWrap">
                                        <div class="codeItem">
                                            <div class="codeInner">0</div>
                                        </div>
                                        <div class="codeItem">
                                            <div class="codeInner">3</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="selectBoxItem">
                                    <select class="form-control">
                                        <option value="0">ইউনিয়ন</option>
                                        <option value="খুলনা">খুলনা</option>
                                        <option value="খুলনা">খুলনা</option>
                                        <option value="খুলনা">খুলনা</option>
                                        <option value="খুলনা">খুলনা</option>
                                        <option value="খুলনা">খুলনা</option>
                                        <option value="খুলনা">খুলনা</option>
                                    </select>
                                    <div class="selectCodeWrap">
                                        <div class="codeItem">
                                            <div class="codeInner">0</div>
                                        </div>
                                        <div class="codeItem">
                                            <div class="codeInner">3</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="formSingleItem">
                    <h3 class="formTitle">মসজিদের অবস্থান </h3>
                    <div class="row">
                        <div class="col-6">
                            <div class="location">
                                <p>Lat</p>
                                <input type="text" class="form-control">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="location">
                                <p>Lat</p>
                                <input type="text" class="form-control">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="location">
                                <button class="btn btn-success">Get Location</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="submitForm">
                <div class="submitBtnWrap">
                    <button class="btn btnSubmit btn-success" type="submit"> Submit </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

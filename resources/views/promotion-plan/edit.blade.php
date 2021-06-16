@extends('layout.master')
@section('content')
    @inject('ACL', 'App\Repositories\RolePermissionForBlade')
    <div class="row">
        <div class="col-md-12">
            <div style="padding:10px;">
                <button href="#responsive" data-toggle="modal" class="demo btn btn-blue listPromotionBtn">
                   Promotion Plan Lists
                </button>
            </div>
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
        <div class="col-sm-12">
            <div class="panel panel-default servicePanel">
                <div class="panel-body">
                    <form role="form" method="post" class="form-horizontal promotionPlanForm" action="{{url('/admin/promotion-plan/update')}}">
                        @csrf
                        <input type="hidden" name="promotion_plan_id" value="{{isset($promotion_plan->id) ? $promotion_plan->id : ''}}">l
                        <div class="form-group">
                            <label class="col-sm-2 control-label" for="form-field-1">
                                Promotion Plan
                            </label>
                            <div class="col-sm-9 serviceDiv">
                                <input type="text" placeholder="Promotion title" name="title" class="form-controtitle" value="{{isset($promotion_plan->title) ? $promotion_plan->title : ''}}">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label" for="form-field-1">
                                Days
                            </label>
                            <div class="col-sm-9 serviceDiv">
                                <input type="text" placeholder="30" name="days" class="form-control days" value="{{isset($promotion_plan->days) ? $promotion_plan->days : ''}}">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label" for="form-field-1">
                                Price
                            </label>
                            <div class="col-sm-9 serviceDiv">
                                <input type="text" placeholder="10.00" name="price" class="form-control price" value="{{isset($promotion_plan->price) ? $promotion_plan->price : ''}}">
                            </div>
                        </div>

                        <div class="form-group">
                            <input type="submit" class="btn btn-primary btn-group-justified col-xs-4 savePromotionPlan" value="Save">
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>

@endsection

@section('JScript')
    <script>
        $(function(){
            $('.listPromotionBtn').on('click', function (e){
                e.preventDefault();
                var site_url = $('.site_url').val();
                window.location.href = site_url + '/admin/promotion-plan';
            })
        })
    </script>
@endsection

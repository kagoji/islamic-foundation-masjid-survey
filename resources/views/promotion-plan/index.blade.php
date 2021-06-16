@extends('layout.master')
@section('content')
    @inject('ACL', 'App\Repositories\RolePermissionForBlade')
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
        <div class="col-md-12">
            <div style="padding:10px;">
                <button href="#responsive" data-toggle="modal" class="demo btn btn-blue addPromotionBtn">
                    Add new Promotion Plan
                </button>
            </div>
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-external-link-square"></i>

                    <div class="panel-tools">
                        <a class="btn btn-xs btn-link panel-collapse collapses" href="#">
                        </a>
                        <a class="btn btn-xs btn-link panel-config" href="#panel-config" data-toggle="modal">
                            <i class="fa fa-wrench"></i>
                        </a>
                        <a class="btn btn-xs btn-link panel-refresh" href="#">
                            <i class="fa fa-refresh"></i>
                        </a>
                        <a class="btn btn-xs btn-link panel-expand" href="#">
                            <i class="fa fa-resize-full"></i>
                        </a>
                        <a class="btn btn-xs btn-link panel-close" href="#">
                            <i class="fa fa-times"></i>
                        </a>
                    </div>
                </div>
                <div class="panel-body">

                    <table class="table table-hover table-bordered table-striped nopadding">
                        <thead class="thead-dark">
                            <tr>
                                <th class="hidden-xs"></th>
                                <th class="hidden-xs">Title</th>
                                <th class="hidden-xs">Days</th>
                                <th class="hidden-xs">Price</th>
                                <th class="hidden-xs">Action</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach($promotion_plans as $key => $plan)
                                <tr>
                                    <td>{{ $key+1 }}</td>
                                    <td>{{isset($plan['title']) ? $plan['title'] : ''}}</td>
                                    <td>{{isset($plan['days']) ? $plan['days'] : ''}}</td>
                                    <td>{{isset($plan['price']) ? $plan['price'] : ''}}</td>
                                    <td>
                                        <a id="{{isset($plan['id']) ? $plan['id'] : ''}}" href="{{url('/admin/promotion-plan/edit/'. $plan['id'])}}" class="btn btn-xs btn-green plan-edit"><i class="clip-pencil-3"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>

            <!-- END Categoreis -->
        </div>
    </div>


@endsection
@section('JScript')
    <script>
        $(function(){
            $('.addPromotionBtn').on('click', function (e){
                e.preventDefault();
                var site_url = $('.site_url').val();
                window.location.href = site_url + '/admin/promotion-plan/add';
            })
        })
    </script>
@endsection


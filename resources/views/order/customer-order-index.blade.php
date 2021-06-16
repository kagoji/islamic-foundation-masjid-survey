@extends('layout.master')
@section('content')
    @inject('ACL', 'App\Repositories\RolePermissionForBlade')
    <div class="row">
        <div class="col-md-12">
            <div class="table-responsive">
                <form name="orderSearchForm" class="orderSearchForm">
                    <table class="table table-borderless table-hover orderSearchTable" id="sample-table-3">
                        <thead>
                        <tr>
                            <td style="font-size: 16px;text-align: center;">
                                Select Search Type
                            </td>
                            <td>
                                <select class="form-control search_type" name="search_type" id="search_type">
                                    <option value="">Select Search Type</option>
                                    @foreach($search_type as $type)
                                        @if(!in_array($type ,$search_type_not_show))
                                            <option value="{{$type}}">
                                                {{--                                                    @if($type == (isset($selected_search['search_type']) ? $selected_search['search_type'] : '')) selected @endif>--}}
                                                {{ucfirst(str_replace('_', ' ', $type))}}
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                            </td>
                            <td>
{{--                                <input type="text" class="form-control search_keyword_input" name="search_keyword" id="search_keyword" placeholder="Enter keyword">--}}
                                <input type="text" class="form-control order_search_keyword_input hide" name="search_keyword_input" id="search_keyword_input" placeholder="Enter keyword">
                                <select class="form-control order_search_keyword_select" name="search_keyword">
                                    <option value="">Select Search Type</option>

                                </select>
                            </td>
                            <td>
                                <button type="submit" class="btn btn-blue orderSearchBtn">
                                    Search
                                </button>
                            </td>
                        </tr>
                        @if(isset($selected_search['search_type']) && $selected_search['search_type'] &&
                            isset($selected_search['search_keyword']) && $selected_search['search_keyword'])
                            <th>
                            <td colspan="4">Showing search result for "{{$selected_search['search_type']}}",
                                "{{$selected_search['search_keyword']}}"</td>
                            </th>
                        @endif
                        </thead>
                    </table>
                </form>
            </div>
        </div>
    </div>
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
                    <input type="hidden" name="order_customer_id" value="{{$customer_id}}" class="order_customer_id">
                    <table class="table table-hover orderCustomerTbl orderTblCommonClass" style="font-size: 12px !important;">
                        <thead class="thead-dark">
                            <tr>
                                <th class="hidden-xs"></th>
                                <th class="hidden-xs">Service Date</th>
                                <th class="hidden-xs">Order No</th>
                                <th class="hidden-xs">Service Name</th>
                                <th class="hidden-xs">Validity</th>
                                <th class="hidden-xs">Amount</th>
                                <th class="hidden-xs">Order Status</th>
                                <th class="hidden-xs">Service Status</th>
                                <th class="hidden-xs">Payment</th>
                                <th class="hidden-xs">Action</th>
                            </tr>
                        </thead>
                        <tbody>


                        </tbody>
                    </table>
                </div>
            </div>

            <!-- END Categoreis -->
        </div>
    </div>

    <div class="childTableDiv hide">
        <table class="table table-hover orderChildList" >
            <tr>
                <th>Main Service</th>
                <th>Service Name</th>
                <th>Price</th>
            </tr>
        </table>
    </div>


    <!-- start: Form to create categories -->
    <div id="responsive" class="modal fade viewServiceModal" tabindex="-1" data-width="750" style="display: none;">
        <div class="modal-header p-2">
            <button type="button" class="close btn-warning" data-dismiss="modal" aria-hidden="true">
                <i class="clip-close-3"></i>
            </button>
            <h4 class="modal-title text-info" style="padding-left:6%; padding-right:6%;">Service Item Details</h4>
        </div>
        <div class="modal-body">
            <div class="row">
                <div class="col-xs-12" style="padding-left:8%; padding-right:8%;">
                    <h4>Description</h4>
                    <p class="service_desc text-justify">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed tempus nibh sed elimttis adipiscing. Fusce in hendrerit purus. Suspendisse potenti. Proin quis eros odio, dapibus dictum mauris. Donec nisi libero, adipiscing id pretium eget, consectetur sit amet leo. Nam at eros quis mi egestas fringilla non nec purus.
                    </p>
                    <p class="text-capitalize">
                        <strong>Category : </strong><span class="service_category"></span>
                    </p>
                    <p class="text-capitalize">
                        <strong>Service Name : </strong><span class="service_name"></span>
                    </p>
                    <p>
                        <strong>Price : </strong><span class="service_price"></span>
                    </p>
                    <ul class="list-group attr_list">
                        <li class="list-group-item">Cras justo odio</li>
                    </ul>
                    <div class="images_ser">

                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- End form--->

    <div id="responsive" class="modal fade viewOrderDetailsModal" tabindex="-1" data-width="750" style="display: none;">
    </div>

@endsection


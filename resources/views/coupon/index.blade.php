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
                <div class="alert alert-danger hide" role="alert">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    Coupon deleted successfully
                </div>
        </div>
   </div>
  
   <div class="row ">
        <div class="col-md-12">
		    <div style="padding:10px;">
                @if($ACL->hasPermission('create'))
                <button href="#responsive" data-toggle="modal" class="demo btn btn-blue">
                    Add New Coupon
                </button>
                @endif
            </div>
            <!-- List of Categories -->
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
					<ul id="myTab" class="nav nav-tabs tab-green">
						<li class="active"><a data-toggle="tab" id="listCoupon" href="#grid">Coupon List</a></li>
						<li class=""><a data-toggle="tab" id="viewCoupon" href="#view" style="display:none">Coupon Details</a></li>
					</ul>
					<div class="tab-content" style="margin-bottom: 10px;">
						<div id="grid" class="tab-pane fade in active">
							<div class="table-responsive">
								<table class="table table-hover table-bordered table-striped nopadding coupon_table" id="coupon_table">
									<thead>
										<tr>
											<th>Sr.no</th>
											<th>Coupon No</th>
											<th>Title</th>
											<th class="hidden-xs">Total Redeem</th>
											<th class="hidden-xs">Start Date</th>
											<th class="hidden-xs">End Date</th>
											<th class="hidden-xs">Type</th>
											<th >Provider</th>
											<th >Status</th>
											<th>Actions</th>
										</tr>
									</thead>
									<tbody id="tablecontents">
										
									</tbody>
								</table>
							</div>
						</div>
					</div>
                </div>
            </div>
            <!-- END plan -->
        </div>
    </div>

	<!-- start: Form to create plan -->
    <div id="responsive" class="modal fade" tabindex="-1" data-width="600" style="display: none;">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                <i class="clip-close-3"></i>
            </button>
            <h4 class="modal-title">Add new Coupon</h4>
        </div>
        <form method="POST" action="{{url('/admin/coupon/store')}}" enctype="multipart/form-data">
         @csrf
			<div class="modal-body">
				<div class="col-md-8 col-md-offset-2">
					<div class="form-group">
						<label for="status">
							Provider Type
						</label>
						<select id="provider_type" class="form-control" name="provider_type">							
							<option value="Admin">Admin</option>
							<option value="Partner">Partner</option>
						</select>
					</div>
					<div class="form-group" id="partner_select" style="display:none">
						<label class="control-label">
							Partner Name*
							<span class="symbol" aria-required="true"></span>
						</label>
						<select class="form-control search-select"  id="partner" name="partner">
							@if(isset($partners)&&count($partners)>0)
								@foreach($partners as $partner)
									 <option value="{{$partner->partner_user_id}}"> {{ucfirst($partner->partner_name)}} </option>
								@endforeach
							@endif
						</select>
					</div>
					<div class="form-group">
						<label for="title">Coupon Number*</label>
						<input type="text" class="form-control" name="coupon_number" id="coupon_number" placeholder="Enter Coupon No." required>
					</div>
					<div class="form-group">
						<label for="title">Title*</label>
						<input type="text" class="form-control" name="title" id="title" placeholder="Enter Title" required>
					</div>
					<div class="form-group">
						<label for="details">Details</label>
						<input type="text" class="form-control" name="details" id="details" placeholder="Enter details" >
					</div>
					<div class="form-group">
						<label for="status">
							Type*
						</label>
						<select id="coupon_type" class="form-control" name="coupon_type">
							<option value="Flatrate">Flatrate</option>
							<option value="Percentage">Percentage</option>
						</select>
					</div>
					<div class="form-group">
						<label for="rate">Amount*</label>
						<input type="text" class="form-control" name="amount" id="amount" placeholder="Enter Amount" required>
					</div>
					<div class="form-group">
						<label for="rate">Min. Order Amount</label>
						<input type="text" class="form-control" name="min_order_amount" id="min_order_amount" placeholder="Enter Amount" >
					</div>
					<div class="form-group">
						<label for="status">
							Redeem Type
						</label>
						<select id="redeem_type" class="form-control" name="redeem_type">
							<option value="Once" selected>Once</option>
							<option value="Multiple">Multiple</option>
						</select>
					</div>
					<div class="form-group " id="coupon_usage_limit_div" style="display:none" >
						<label for="rate">Coupon Redeem limit</label>
						<input type="text" class="form-control" name="coupon_usage_limit" id="coupon_usage_limit" value="1" required>
					</div>
					
					<div class="form-group">
						<label for="display_from">From Date</label>
						<div class="input-group">
							<input type="text" data-date-format="dd-mm-yyyy" data-date-viewmode="years" class="form-control date-picker" name="start_date" id="start_date" placeholder="Select From date">
							<span class="input-group-addon"> <i class="fa fa-calendar"></i> </span>
						</div>
					</div>
					<div class="form-group">
						<label for="display_till">Till Date</label>
						<div class="input-group">
							<input type="text" data-date-format="dd-mm-yyyy" data-date-viewmode="years" class="form-control date-picker" name="end_date" id="end_date" placeholder="Select To date">
							<span class="input-group-addon"> <i class="fa fa-calendar"></i> </span>
						</div>
					</div>
					<div class="form-group" style="padding-left:20px">	
						<input type="checkbox" name="selective_customer" id="selective_customer" value="1" />Selective Customer?<br />
					</div>
					<div class="form-group" id="selective_customer_select" style="display:none">
						<label class="control-label">
							Select Customers*
							<span class="symbol" aria-required="true"></span>
						</label>
						<select multiple="multiple" class="form-control search-select"  id="selective_customer_list" name="selective_customer_list[]" >
							@if(isset($customers)&&count($customers)>0)
								@foreach($customers as $customer)
									 <option value="{{$customer->id}}"> {{ucfirst($customer->customer_name)}} </option>
								@endforeach
							@endif
						</select>
					</div>
					<div class="form-group" style="padding-left:20px">	
						<input type="checkbox" name="selective_service" id="selective_service" value="1" />Selective Service?<br />					
					</div>
					<div class="form-group" id="selective_services_select" style="display:none">
						<label class="control-label">
							Select Services*
							<span class="symbol" aria-required="true"></span>
						</label>
						<select multiple="multiple" class="form-control search-select" id="selective_service_list" name="selective_service_list[]" >
							@if(isset($services)&&count($services)>0)
								@foreach($services as $service)
									 <option value="{{$service->id}}"> {{ucfirst($service->category_name)}} </option>
								@endforeach
							@endif
						</select>
					</div>
					<div class="form-group">
						<label for="status">
							Status
						</label>
						<select id="status" class="form-control" name="status">							
							<option value="Active">Active</option>
							<option value="Inactive">In Active</option>
						</select>
					</div>
				</div>
			</div>
				
			<div class="modal-footer col-md-12">
				<button type="submit" class="btn btn-blue">
					Save
				</button>
			</div>

        </form>
    </div>
    <!-- End form--->

	<div id="coupon_edit_modal" class="modal fade" tabindex="-1" data-width="600" style="display: none;">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                <i class="clip-close-3"></i>
            </button>
            <h4 class="modal-title">Update Coupon</h4>
        </div>
        <form method="POST" action="{{url('/admin/coupon/update')}}" enctype="multipart/form-data" id="coupon_edit">
         @csrf
		 @method("PUT")
			<div class="modal-body">
				<input type="hidden" name="coupon_id" id="coupon_id_u" />
				<div class="col-md-8 col-md-offset-2">
					<div class="form-group">
						<label for="status">
							Provider Type
						</label>
						<select id="provider_type_u" class="form-control" name="provider_type">							
							<option value="Admin">Admin</option>
							<option value="Partner">Partner</option>
						</select>
					</div>
					<div class="form-group" id="partner_select_u" style="display:none">
						<label class="control-label">
							Partner Name*
							<span class="symbol" aria-required="true"></span>
						</label>
						<select class="form-control search-select"  id="partner_u" name="partner">
							@if(isset($partners)&&count($partners)>0)
								@foreach($partners as $partner)
									 <option value="{{$partner->partner_user_id}}"> {{ucfirst($partner->partner_name)}} </option>
								@endforeach
							@endif
						</select>
					</div>
					<div class="form-group">
						<label for="title">Coupon Number*</label>
						<input type="text" class="form-control" name="coupon_number" id="coupon_number_u" placeholder="Enter Coupon No." required>
					</div>
					<div class="form-group">
						<label for="title">Title*</label>
						<input type="text" class="form-control" name="title" id="title_u" placeholder="Enter Title" required>
					</div>
					<div class="form-group">
						<label for="details">Details</label>
						<input type="text" class="form-control" name="details" id="details_u" placeholder="Enter details" >
					</div>
					<div class="form-group">
						<label for="status">
							Type*
						</label>
						<select id="coupon_type_u" class="form-control" name="coupon_type">
							<option value="Flatrate">Flatrate</option>
							<option value="Percentage">Percentage</option>
						</select>
					</div>
					<div class="form-group">
						<label for="rate">Amount*</label>
						<input type="text" class="form-control" name="amount" id="amount_u" placeholder="Enter Amount" required>
					</div>
					<div class="form-group">
						<label for="rate">Min. Order Amount*</label>
						<input type="text" class="form-control" name="min_order_amount" id="min_order_amount_u" placeholder="Enter Amount" >
					</div>
					<div class="form-group">
						<label for="status">
							Redeem Type
						</label>
						<select id="redeem_type_u" class="form-control" name="redeem_type">
							<option value="Once">Once</option>
							<option value="Multiple">Multiple</option>
						</select>
					</div>
					<div class="form-group " id="coupon_usage_limit_div_u" style="display:none" >
						<label for="rate">Coupon Redeem limit</label>
						<input type="text" class="form-control" name="coupon_usage_limit" id="coupon_usage_limit_u" value="1" required>
					</div>
					<div class="form-group">
						<label for="display_from">From Date</label>
						<div class="input-group">
							<input type="text" data-date-format="dd-mm-yyyy" data-date-viewmode="years" class="form-control date-picker" name="start_date" id="start_date_u" placeholder="Select From date">
							<span class="input-group-addon"> <i class="fa fa-calendar"></i> </span>
						</div>
					</div>
					<div class="form-group">
						<label for="display_till">Till Date</label>
						<div class="input-group">
							<input type="text" data-date-format="dd-mm-yyyy" data-date-viewmode="years" class="form-control date-picker" name="end_date" id="end_date_u" placeholder="Select To date">
							<span class="input-group-addon"> <i class="fa fa-calendar"></i> </span>
						</div>
					</div>
					<div class="form-group" style="padding-left:20px">	
						<input type="checkbox" name="selective_customer" id="selective_customer_u" value="1" />Selective Customer?<br />
					</div>
					<div class="form-group" id="selective_customer_select_u" style="display:none">
						<label class="control-label">
							Select Customers*
							<span class="symbol" aria-required="true"></span>
						</label>
						<select multiple="multiple" class="form-control search-select"  id="selective_customer_list_u" name="selective_customer_list[]" >
							@if(isset($customers)&&count($customers)>0)
								@foreach($customers as $customer)
									 <option value="{{$customer->id}}"> {{ucfirst($customer->customer_name)}} </option>
								@endforeach
							@endif
						</select>
					</div>
					<div class="form-group" style="padding-left:20px">	
						<input type="checkbox" name="selective_service" id="selective_service_u" value="1" />Selective Service?<br />					
					</div>
					<div class="form-group" id="selective_services_select_u" style="display:none">
						<label class="control-label">
							Select Services*
							<span class="symbol" aria-required="true"></span>
						</label>
						<select multiple="multiple" class="form-control search-select" id="selective_service_list_u" name="selective_service_list[]" >
							@if(isset($services)&&count($services)>0)
								@foreach($services as $service)
									 <option value="{{$service->id}}"> {{ucfirst($service->category_name)}} </option>
								@endforeach
							@endif
						</select>
					</div>
					<div class="form-group">
						<label for="status">
							Status
						</label>
						<select id="status_u" class="form-control" name="status">							
							<option value="Active">Active</option>
							<option value="Inactive">In Active</option>
						</select>
					</div>
				</div>
			</div>
			<div class="modal-footer col-md-12">
				<button type="submit" class="btn btn-blue">
					Save
				</button>
			</div>

        </form>
    </div>

	<div id="coupon_view_modal" class="modal fade " tabindex="-1" data-width="600" style="display: none;">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                <i class="clip-close-3"></i>
            </button>
            <h4 class="modal-title">Coupon Details</h4>
        </div>
        <div class="modal-body">
            <div class="container">
                <div class="row">
                    <div class="col-xs-12">
						<div class="row">
							<span class="col-sm-4 text-left"><strong>Coupon Number: </strong></span><span class="col-sm-8 text-left" id="coupon_number_v"></span><br>
							<span class="col-sm-4 text-left"><strong>Title: </strong></span><span class="col-sm-8 text-left" id="title_v"></span><br>
							<span class="col-sm-4 text-left"><strong>Details:</strong></span><span class="col-sm-8 text-left"  id="details_v">&nbsp;</span><br><br>
							<span class="col-sm-4 text-left" id="status_v"></span><span class="col-sm-4 text-left" id="approve_status_v"></span><span class="col-sm-4 text-left"  ></span><br><br>
							<span class="col-sm-4 text-left"><strong>Created By: </strong></span><span class="col-sm-8 text-left" id="provider_type_v"></span><br>
							<span class="col-sm-4 text-left"><strong>Start Date: </strong></span><span class="col-sm-8 text-left" id="start_date_v"></span><br>
							<span class="col-sm-4 text-left"><strong>End Date : </strong></span><span class="col-sm-8 text-left" id="end_date_v"></span><br>
							<br>
							<span class="col-sm-4 text-left"><strong>Coupon Type: </strong></span><span class="col-sm-8 text-left" id="coupon_type_v"></span><br>
							<span class="col-sm-4 text-left"><strong>Redeem Type : </strong></span><span class="col-sm-8 text-left" id="redeem_type_v"></span><br>
							<span class="col-sm-4 text-left"><strong>Amount: </strong></span><span class="col-sm-8 text-left" id="amount_v"></span><br>
							<span class="col-sm-4 text-left"><strong>Min Order Amount: </strong></span><span class="col-sm-8 text-left" id="min_order_amount_v"></span><br>
						</div> 
						<div class="row" id="selected_customer_html"></div>
						<div class="row" id="selected_service_html"></div>
                    </div> 	
                </div> 
            </div>
        </div>
        <div class="modal-footer">
        </div>
    </div>

@endsection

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
                    Plan deleted successfully
                </div>
        </div>
   </div>
   <div class="row ">
        <div class="col-md-12">
            <div style="padding:10px;">
                @if($ACL->hasPermission('create'))
                <button href="#responsive" data-toggle="modal" class="demo btn btn-blue">
                    Add new advertise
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
					<div class="table-responsive">
						<table class="table table-hover table-bordered table-striped nopadding ad_table" id="ad_master_table">
                        <thead>
                            <tr>
                                <th>Sr.no</th>
                                <th>Title</th>
								<th class="hidden-xs">Plan Details</th>
								<th class="hidden-xs">Partner</th>
                                <th class="hidden-xs">From </th>
                                <th class="hidden-xs">Till</th>
								<th class="hidden-xs">Redirect Url</th>
                                <th >App. Status</th>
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

            <!-- END plan -->
        </div>
    </div>

	<!-- start: Form to create plan -->
    <div id="responsive" class="modal fade" tabindex="-1" data-width="600" style="display: none;">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                <i class="clip-close-3"></i>
            </button>
            <h4 class="modal-title">Add new Advertise</h4>
        </div>
        <form method="POST" action="{{url('/admin/ad/store')}}" enctype="multipart/form-data">
            @csrf
        <div class="modal-body">
			<div class="col-md-8 col-md-offset-2">
				<div class="form-group">
					<label for="title">Title*</label>
					<input type="text" class="form-control" name="title" id="title" placeholder="Enter Ad Title" required>
				</div>
				<div class="form-group">
					<label for="details">Details</label>
					<input type="text" class="form-control" name="details" id="details" placeholder="Enter details" >
				</div>
				
				<div class="form-group">
					<label>
						Image ( <small>max size: 50mb</small> )
					</label>
					<div class="fileupload fileupload-new" data-provides="fileupload">
						<div class="fileupload-new thumbnail" style="width: 200px; height: 150px; margin-bottom: 20px !important"><img src="http://www.placehold.it/200x150/EFEFEF/AAAAAA?text=no+image" alt=""/>
						</div>
						<div class="fileupload-preview fileupload-exists thumbnail" style="max-width: 200px; max-height: 150px; line-height: 20px; margin-bottom: 20px !important"></div>
						<div>
							<span class="btn btn-light-grey btn-file"><span class="fileupload-new"><i class="fa fa-picture-o"></i> Select image</span><span class="fileupload-exists"><i class="fa fa-picture-o"></i> Change</span>
								<input type="file" name="ad_image" id="ad_image">
							</span>
							<a href="#" class="btn fileupload-exists btn-light-grey" data-dismiss="fileupload">
								<i class="fa fa-times"></i> Remove
							</a>
						</div>
					</div>
					<br>
				</div>
				<!--partner_id, price_plan_id,  ad_title,  details, redirect_url, display_from, display_till, created_by, approve_status, status-->

				<div class="form-group">
					<label for="partner_id">Partner</label>
				    <select class="form-control search-select " name="partner_id" id="partner_id">
						<option value=""> Please select a partner</option>
						@if (!empty($partners) && count($partners)>0)
							@foreach ($partners as $key => $partner)
								<option value="{{$partner->id}}"> {{ucfirst($partner->partner_name)}} </option>
							@endforeach
						@endif
					</select>
				</div>
				<div class="form-group">
					<label for="price_plan_id">Price Plan</label>
					<select class="form-control" name="price_plan_id" id="price_plan_id">
						@foreach($plans as $plan)
							@php			
								//1:Monthly,2:Daily,3:Once
								$duration = ($plan->plan_type=='Once')?'Once':$plan->duration.$plan->plan_type;
								$plan_details = $plan->title.' - ('.$plan->rate.'/'.$duration.')';
								
							@endphp
							<option value="{{ $plan->id }}">{{ $plan_details }}</option>
						@endforeach
					</select>
				</div>
				<div class="form-group">
					<label for="redirect_url">Redirect Url</label>
					<input type="text" class="form-control" name="redirect_url" id="redirect_url" placeholder="Enter Url">
				</div>
				<div class="form-group">
					<label for="display_from">From Date</label>
					<div class="input-group">
						<input type="text" data-date-format="dd-mm-yyyy" data-date-viewmode="years" class="form-control date-picker" name="display_from" id="display_from" placeholder="Select From date">
						<span class="input-group-addon"> <i class="fa fa-calendar"></i> </span>
					</div>
				</div>
				<div class="form-group">
					<label for="display_till">Till Date</label>
					<div class="input-group">
						<input type="text" data-date-format="dd-mm-yyyy" data-date-viewmode="years" class="form-control date-picker" name="display_till" id="display_till" placeholder="Select To date">
						<span class="input-group-addon"> <i class="fa fa-calendar"></i> </span>
					</div>
				</div>
				<div class="form-group">
					<label for="approve_status">
						Approve Status 
					</label>
					<select id="approve_status" class="form-control" name="approve_status">
						<option value="Requested">Requested</option>
						<option value="Approved">Approved</option>
						<option value="Rejected">Rejected</option>
					</select>
				</div>
				<div class="form-group">
					<label for="status">
						Status
					</label>
					<select id="status" class="form-control" name="status">
						<option value="Inactive">In Active</option>
						<option value="Active">Active</option>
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
	
	
	
	<!-- start: Form to Extend date -->
    <div id="responsive3" class="modal fade adExtendModal" tabindex="-1" data-width="800" style="display: none;">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                <i class="clip-close-3"></i>
            </button>
            <h4 class="modal-title">Request ad's date extension</h4>
        </div>
        <div class="modal-body">
			<input type="hidden" name="ad_id" id="ad_id_e" />
			
			<div class="col-md-8 col-md-offset-2">				
				<div class="form-group">
					<label for="display_from">Extend From Date</label>
					<div class="input-group">
						<input type="text" data-date-format="dd-mm-yyyy" data-date-viewmode="years" class="form-control date-picker" name="display_from" id="display_from_e" placeholder="Select From date">
						<span class="input-group-addon"> <i class="fa fa-calendar"></i> </span>
					</div>
				</div>
				<div class="form-group">
					<label for="display_till">Till Date</label>
					<div class="input-group">
						<input type="text" data-date-format="dd-mm-yyyy" data-date-viewmode="years" class="form-control date-picker" name="display_till" id="display_till_e" placeholder="Select To date">
						<span class="input-group-addon"> <i class="fa fa-calendar"></i> </span>
					</div>
				</div>
			</div>
		</div>	
        <div class="modal-footer col-md-12">
            <button id="request_ad_extension" type="button" class="btn btn-blue">
                Request Extension
            </button>
        </div>
    </div>
    <!-- End form--->
	
	
	<!-- start: Form to Bill -->
    <div id="responsive4" class="modal fade adBillModal" tabindex="-1" data-width="800" style="display: none;">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                <i class="clip-close-3"></i>
            </button>
            <h4 class="modal-title">Generate Bill</h4>
        </div>
        <div class="modal-body">
			<div class="col-sm-12">	
				<input type="hidden" name="ad_id" id="ad_id_b" />
				<span class="col-sm-2 text-left"><strong>Ad Details: </strong></span><span class="col-sm-10 text-left" id="title_b"></span><br>
				<span class="col-sm-2 text-left"><strong>Plan Details: </strong></span><span class="col-sm-10 text-left" id="plan_details_b"></span><br>
				<span class="col-sm-2 text-left"><strong>Duration: </strong></span><span class="col-sm-10 text-left" id="date_range_b"></span><br>
				<br>
				<span class="col-sm-2 text-left"><strong>Bill Type</strong></span>
				<div class=" col-sm-10">
					<div class="input-group col-sm-6">
						<select class="form-control" name="bill_type" id="bill_type_b">
							<option value="Once">Once</option>
							<option value="Monthly">Monthly</option>
						</select>
					</div>
				</div>
				<br><br><br>
				<span class="col-sm-2 text-left"><strong>Bill Date</strong></span>
				<div class=" col-sm-10">
					<div class="input-group col-sm-6">
						<input type="text" data-date-format="dd-mm-yyyy" data-date-viewmode="years" class="form-control date-picker" name="bill_date" id="bill_date" placeholder="Select bill date">
						<span class="input-group-addon"> <i class="fa fa-calendar"></i> </span>
					</div>
				</div>
				<br><br><br>
				<span class="col-sm-2 text-left"><strong> Bill for the Month</strong></span>
				<div class=" col-sm-10">
					<div class="input-group col-sm-6">
						<input type="text" data-date-format="MM-yyyy" data-date-viewmode="years" class="form-control date-picker" name="bill_month" id="bill_month" placeholder="Select bill date">
						<span class="input-group-addon"> <i class="fa fa-calendar"></i> </span>
					</div>
				</div>
				<br><br><br>
				<span class="col-sm-2 text-left"><strong>Note</strong></span>
				<div class=" col-sm-10">
					<div class="input-group col-md-12">
						<input type="text" class="form-control"  name="note" id="note">
					</div>
				</div>
				<br><br><br>
				<span class="col-sm-2 text-left"><strong>Bill Details: </strong></span>
				<div class="col-sm-10 text-left" id="date_range_b">
					<div class="table-responsive">
						<table class="table table-bordered col-md-12">
							<tbody>
								<tr>
									<td class="col-md-8">Bill Amount</td>
									<td class="col-md-4">
										<div class="form-group">
											<input type="text" class="form-control text-right numeric" name="total_charge" id="total_charge" >
										</div>
									</td>
								</tr>
								<tr>
									<td class="col-md-8">Tax</td>
									<td class="col-md-4">
										<div class="form-group">
											<select class="form-control " name="tax_id" id="tax_id">
												<option value="" selected='selected'> Select a tax Methode</option>
												@if (!empty($taxMethodes) && count($taxMethodes)>0)
													@foreach ($taxMethodes as $key => $taxMethode)
														<option value="{{$taxMethode['id']}}"> {{ucfirst($taxMethode['settings_name'].' ('.$taxMethode['meta_field_name'].') - '.$taxMethode['meta_field_value'])}} </option>
													@endforeach
												@endif
											</select><br>
											<input type="text" class="form-control text-right " name="tax_amount" id="tax_amount" >
										</div>
									</td>
								</tr>
								<tr>
									<td class="col-md-8">Discount</td>
									<td class="col-md-4">
										<div class="form-group">
											<input type="text" class="form-control text-right calculate_total numeric" name="discount" id="discount" >
										</div>
									</td>
								</tr>
								<tr>
									<td class="col-md-8">Total Bill Payable</td>
									<td class="col-md-4">
										<div class="form-group">
											<input type="text" class="form-control text-right numeric" name="total_bill" id="total_bill" >
										</div>
									</td>
								</tr>
							</tbody> 
						</table>
					</div>
				</div>
			</div>	
		</div>
        <div class="modal-footer col-md-12">
			<div id="modal_message_div" style="display:none"></div>
            <button id="request_ad_bill" type="button" class="btn btn-blue ">
                Save Bill
            </button>
        </div>
    </div>
    <!-- End form--->
	
	
	<!-- start: Form to create plan -->
    <div id="responsive2" class="modal fade adUpdateModal" tabindex="-1" data-width="800" style="display: none;">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                <i class="clip-close-3"></i>
            </button>
            <h4 class="modal-title">Update Ad</h4>
        </div>
        <form method="POST" action="{{url('/admin/ad/update')}}" enctype="multipart/form-data">
            @csrf
			@method("PUT")
        <div class="modal-body">
			<input type="hidden" name="ad_id" id="ad_id_u" />
			<input type="hidden" name="ad_image_id" id="ad_image_id" />
			
			<div class="col-md-8 col-md-offset-2">
				<div class="form-group">
					<label for="title">Title*</label>
					<input type="text" class="form-control" name="title" id="title_u" placeholder="Enter Ad Title" required>
				</div>
				<div class="form-group">
					<label for="details">Details</label>
					<input type="text" class="form-control" name="details" id="details_u" placeholder="Enter details" >
				</div>
				<!--partner_id, price_plan_id,  ad_title,  details, redirect_url, display_from, display_till, created_by, approve_status, status-->
				<div class="form-group">
					<label>
						Image ( <small>max size: 50mb</small> )
					</label>

					<div class="fileupload fileupload-exists" data-provides="fileupload"><input type="hidden" value="" name="">
						<div class="fileupload-new thumbnail" style="width: 340px; height: 166px; margin-bottom: 20px !important;">
							<img src="http://www.placehold.it/200x150/EFEFEF/AAAAAA?text=no+image" alt="">
						</div>
						<div class="fileupload-preview fileupload-exists thumbnail" style="width: 336px; height: 166px; line-height: 166px;  margin-bottom: 20px !important">
						</div>
						<div>
							<span class="btn btn-light-grey btn-file"><span class="fileupload-new">
									<i class="fa fa-picture-o"></i> Select image</span><span class="fileupload-exists"><i class="fa fa-picture-o"></i> Change</span>
								<input type="file" name="ad_image" id="ad_image">
							</span>
							<a href="#" class="btn fileupload-exists btn-light-grey" data-dismiss="fileupload">
								<i class="fa fa-times"></i> Remove
							</a>
						</div>
					</div>
					<br>
				</div>
				<div class="form-group">
					<label for="partner_id_u">Partner</label>
				    <select class="form-control search-select" name="partner_id" id="partner_id_u">
						<option value=""> Please select a partner</option>
						@if (!empty($partners) && count($partners)>0)
							@foreach ($partners as $key => $partner)
								<option value="{{$partner->id}}"> {{ucfirst($partner->partner_name)}} </option>
							@endforeach
						@endif
					</select>
				</div>
				<div class="form-group">
					<label for="price_plan_id">Price Plan</label>
					<select class="form-control" name="price_plan_id" id="price_plan_id_u">
						@foreach($plans as $plan)
							@php
								//1:Monthly,2:Daily,3:Once
								$duration = ($plan->plan_type=='Once')?'Once':$plan->duration.$plan->plan_type;
								$plan_details = $plan->title.' - ('.$plan->rate.'/'.$duration.')';
								
							@endphp
							<option value="{{ $plan->id }}">{{ $plan_details }}</option>
						@endforeach
					</select>
				</div>
				<div class="form-group">
					<label for="redirect_url">Redirect Url</label>
					<input type="text" class="form-control" name="redirect_url" id="redirect_url_u" placeholder="Enter Url">
				</div>
				<div class="form-group">
					<label for="display_from">From Date</label>
					<div class="input-group">
						<input type="text" data-date-format="dd-mm-yyyy" data-date-viewmode="years" class="form-control date-picker" name="display_from" id="display_from_u" placeholder="Select From date">
						<span class="input-group-addon"> <i class="fa fa-calendar"></i> </span>
					</div>
				</div>
				<div class="form-group">
					<label for="display_till">Till Date</label>
					<div class="input-group">
						<input type="text" data-date-format="dd-mm-yyyy" data-date-viewmode="years" class="form-control date-picker" name="display_till" id="display_till_u" placeholder="Select To date">
						<span class="input-group-addon"> <i class="fa fa-calendar"></i> </span>
					</div>
				</div>
				<div class="form-group">
					<label for="approve_status">
						Approve Status 
					</label>
					<select id="approve_status_u" class="form-control" name="approve_status">
						<option value="Requested">Requested</option>
						<option value="Approved">Approved</option>
						<option value="Rejected">Rejected</option>
						<option value="Closed">Closed</option>
					</select>
				</div>
				<div class="form-group">
					<label for="status">
						Status
					</label>
					<select id="status_u" class="form-control" name="status">						
						<option value="Inactive">In Active</option>
						<option value="Active">Active</option>
					</select>
				</div>
			</div>
		</div>
			
        <div class="modal-footer col-md-12">
            <button type="submit" class="btn btn-blue">
                Update
            </button>
        </div>

        </form>
    </div>
    <!-- End form--->

<!-- start: Form to View plan -->
    <div id="viewAd" class="modal fade adViewModal" tabindex="-1" data-width="600" style="display: none;">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                <i class="clip-close-3"></i>
            </button>
            <h4 class="modal-title">Ad Details</h4>
        </div>
        <div class="modal-body">
            <div class="container">
                <div class="row">
                    <div class="col-xs-12">
						<div class="row">
							<div class="col-sm-3">
								<img width="150px" height="150px" src="" alt="Ad photo" id="image_v">
							</div>
							<div class="col-sm-9">
								<span class="col-sm-4 text-left"><strong>Title: </strong></span><span class="col-sm-8 text-left" id="title_v"></span><br>
								<span class="col-sm-4 text-left"><strong>Details:</strong></span><span class="col-sm-8 text-left"  id="details_v">&nbsp;</span><br><br>
								<span class="col-sm-4 text-left" id="status_v"></span><span class="col-sm-4 text-left" id="approve_status_v"></span><span class="col-sm-4 text-left"  ></span><br><br>
								<span class="col-sm-4 text-left"><strong>Created By: </strong></span><span class="col-sm-8 text-left" id="created_by_v"></span><br>
								<br><br>
								<span class="col-sm-4 text-left"><strong>Plan Details: </strong></span><span class="col-sm-8 text-left" id="plan_details_v"></span><br>
								<span class="col-sm-4 text-left"><strong>Partner: </strong></span><span class="col-sm-8 text-left" id="partner_v"></span><br>
								<span class="col-sm-4 text-left"><strong>Return Url: </strong></span><span class="col-sm-8 text-left" id="redirect_url_v"></span><br>
								<br>
								<span class="col-sm-4 text-left"><strong>Ad History </strong></span><span class="col-sm-8 text-left" id=""></span><br>
								<div class="col-sm-12 text-left" >
									<div class="table-responsive">
										<table class="table table-bordered">
											<thead>
												<tr>
													<th>From Date</th>
													<th>Till Date</th>
													<th>Status</th>
												</tr>
											</thead>
											<tbody id="extension_details">

											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div> 
                    </div> 
					
                </div> 
            </div>
        </div>
        <div class="modal-footer">
        </div>
    </div>
@endsection

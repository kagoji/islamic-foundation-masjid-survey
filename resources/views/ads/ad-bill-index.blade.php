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
                    Add new Bill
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
						<table class="table table-hover table-bordered table-striped nopadding ad_bill_table" id="ad_bill_table">
                        <thead>
                            <tr>
                                <th>Sr.no</th>
                                <th>Invoice No</th>
								<th class="hidden-xs">Ad Title</th>
								<th class="hidden-xs">Partner</th>
                                <th class="hidden-xs">Bill Date </th>
                                <th class="">Total Bill</th>
								<th class="">Paid Amount</th>
                                <th >Payment Status</th>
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

	
	
	<!-- start: Form to Bill -->
    <div id="responsive" class="modal fade adBillModal" tabindex="-1" data-width="600" style="display: none;">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                <i class="clip-close-3"></i>
            </button>
            <h4 class="modal-title">Generate Bill</h4>
        </div>
        <div class="modal-body">
			<div class="col-sm-12">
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
					<label for="ad_id">Ad Details</label>
					<select class="form-control" name="ad_id" id="ad_id_u">
						@foreach($ads as $ad)
							@php			
								
							@endphp
							<option value="{{ $ad->id }}">{{ $ad->title }}</option>
						@endforeach
					</select>
				</div>
				<div class="form-group">
					<label for="bill_type">Bill Type</label>
					<div class="input-group col-sm-6">
					<select class="form-control" name="bill_type" id="bill_type_b">
						<option value="Once">Once</option>
						<option value="Monthly">Monthly</option>
					</select>
					</div>
				</div>
				<div class="form-group">
					<label for="bill_date">Bill Date</label>
					<div class="input-group col-sm-6">						
						<input type="text" data-date-format="dd-mm-yyyy" data-date-viewmode="years" class="form-control date-picker" name="bill_date" id="bill_date" placeholder="Select bill date">
						<span class="input-group-addon"> <i class="fa fa-calendar"></i> </span>
					</div>
				</div>
				<div class="form-group">
					<label for="bill_month">Bill for the Month</label>
					<div class="input-group col-sm-6">
						<input type="text" data-date-format="MM-yyyy" data-date-viewmode="years" class="form-control date-picker" name="bill_month" id="bill_month" placeholder="Select bill date">
						<span class="input-group-addon"> <i class="fa fa-calendar"></i> </span>
					</div>
				</div>
				<div class="form-group">
					<label for="bill_month">Note</label>
					<input type="text" class="form-control"  name="note" id="note">
				</div>
				<br><br>
				<div class="form-group">
					<label for="bill_month">Bill Details</label>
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
											<input type="text" class="form-control text-right numeric" name="tax_amount" id="tax_amount" >
										</div>
									</td>
								</tr>
								<tr>
									<td class="col-md-8">Discount</td>
									<td class="col-md-4">
										<div class="form-group">
											<input type="text" class="form-control text-right numeric" name="discount" id="discount" >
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
            <button id="request_ad_bill" type="button" class="btn btn-blue">
                Save Bill
            </button>
        </div>
    </div>
    <!-- End form--->
	
	<!-- start: Form to Bill -->
    <div id="responsive2" class="modal fade adBillUpdateModal" tabindex="-1" data-width="600" style="display: none;">
	<form method="POST" id="bill_update_frm" action="{{url('/admin/ad-bill/update')}}" enctype="multipart/form-data">
            @csrf
			@method("PUT")
        <input type="hidden" name="bill_id" id="bill_id_u" />
		<div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                <i class="clip-close-3"></i>
            </button>
            <h4 class="modal-title">Update Bill</h4>
        </div>
        <div class="modal-body">
			<div class="col-sm-12">
				<div class="form-group">
					<label for="partner_id">Partner</label>
				    <select class="form-control search-select " name="partner_id" id="partner_id_u">
						<option value=""> Please select a partner</option>
						@if (!empty($partners) && count($partners)>0)
							@foreach ($partners as $key => $partner)
								<option value="{{$partner->id}}"> {{ucfirst($partner->partner_name)}} </option>
							@endforeach
						@endif
					</select>
				</div>
				<div class="form-group">
					<label for="ad_id">Ad Details</label>
					<select class="form-control" name="ad_id" id="ad_id_u"> 
						@foreach($ads as $ad)
							@php			
								
							@endphp
							<option value="{{ $ad->id }}">{{ $ad->title }}</option>
						@endforeach
					</select>
				</div>
				<div class="form-group">
					<label for="bill_type">Bill Type</label>
					<div class="input-group col-sm-6">
					<select class="form-control" name="bill_type" id="bill_type_u">
						<option value="Once">Once</option>
						<option value="Monthly">Monthly</option> 
					</select>
					</div>
				</div>
				<div class="form-group">
					<label for="bill_date">Bill Date</label>
					<div class="input-group col-sm-6">						
						<input type="text" data-date-format="dd-mm-yyyy" data-date-viewmode="years" class="form-control date-picker" name="bill_date" id="bill_date_u" placeholder="Select bill date">
						<span class="input-group-addon"> <i class="fa fa-calendar"></i> </span>
					</div>
				</div>
				<div class="form-group">
					<label for="bill_month">Bill for the Month</label>
					<div class="input-group col-sm-6">
						<input type="text" data-date-format="MM-yyyy" data-date-viewmode="years" class="form-control date-picker" name="bill_month" id="bill_month_u" placeholder="Select bill date">
						<span class="input-group-addon"> <i class="fa fa-calendar"></i> </span>
					</div>
				</div>
				<div class="form-group">
					<label for="status">
						Status
					</label>
					<div class="input-group col-sm-6">
						<select id="status_u" class="form-control" name="status">						
							<option value="Inactive">In Active</option>
							<option value="Active">Active</option>
						</select>
					</div>
				</div>
				<div class="form-group">
					<label for="bill_month">Note</label>
					<input type="text" class="form-control"  name="note" id="note_u">
				</div>
				<br><br>
				<div class="form-group">
					<label for="bill_month">Bill Details</label>
					<div class="table-responsive">
						<table class="table table-bordered col-md-12">
							<tbody>
								<tr>
									<td class="col-md-8">Bill Amount</td>  
									<td class="col-md-4">
										<div class="form-group">
											<input type="text" class="form-control text-right numeric" name="total_charge" id="total_charge_u" >
										</div>
									</td>
								</tr>
								<tr>
									<td class="col-md-8">Tax</td>
									<td class="col-md-4">
										<div class="form-group">
											<select class="form-control " name="tax_id" id="tax_id_u">
												<option value="" selected='selected'> Select a tax Methode</option>
												@if (!empty($taxMethodes) && count($taxMethodes)>0)
													@foreach ($taxMethodes as $key => $taxMethode)
														<option value="{{$taxMethode['id']}}"> {{ucfirst($taxMethode['settings_name'].' ('.$taxMethode['meta_field_name'].') - '.$taxMethode['meta_field_value'])}} </option>
													@endforeach
												@endif
											</select><br>
											<input type="text" class="form-control text-right numeric" name="tax_amount" id="tax_amount_u" >
										</div>
									</td>
								</tr> 
								<tr> 
									<td class="col-md-8">Discount</td>
									<td class="col-md-4">
										<div class="form-group">
											<input type="text" class="form-control text-right numeric" name="discount" id="discount_u" >
										</div>
									</td>
								</tr>
								<tr>
									<td class="col-md-8">Total Bill Payable</td>
									<td class="col-md-4">
										<div class="form-group">
											<input type="text" class="form-control text-right numeric" readonly name="total_bill" id="total_bill_u" >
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
            <button type="submit" class="btn btn-blue">
                Update Bill
            </button>
        </div>
		</form>
    </div>
    <!-- End form--->
	
<!-- start: Form to View plan -->
    <div id="viewAdBill" class="modal fade adBillViewModal" tabindex="-1" data-width="700" style="display: none;">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                <i class="clip-close-3"></i>
            </button>
            <h4 class="modal-title">Bill Details</h4>
        </div>
        <div class="modal-body">
            <div class="container">
                <div class="row">
                    <div class="col-xs-12">
						<div class="row">
							<span class="col-sm-3 text-left"><strong>Ad Details: </strong></span><span class="col-sm-9 text-left" id="ad_details_v"></span><br>
							<span class="col-sm-3 text-left"><strong>Partner Details:</strong></span><span class="col-sm-9 text-left"  id="bill_partner_v">&nbsp;</span><br>
							<span class="col-sm-3 text-left"><strong>Bill Type:</strong></span><span class="col-sm-9 text-left"  id="bill_type_v">&nbsp;</span><br>
							<span class="col-sm-3 text-left"><strong>Bill Date:</strong></span><span class="col-sm-9 text-left"  id="bill_date_v">&nbsp;</span><br>
							<span class="col-sm-3 text-left"><strong>Bill Month:</strong></span><span class="col-sm-9 text-left"  id="bill_month_v">&nbsp;</span><br>
							<span class="col-sm-3 text-left"><strong>Note:</strong></span><span class="col-sm-9 text-left"  id="bill_note_v">&nbsp;</span><br>
							<span class="col-sm-3 text-left" id="status_v"></span><br><br> 
							 
							<span class="col-sm-3 text-left"><strong>Bill Details </strong></span>
							<div class="col-sm-9 text-left" >
								<div class="table-responsive">
									<table class="table table-bordered col-md-12">
										<tbody>
											<tr>
												<td class="col-md-8">Bill Amount</td>
												<td class="col-md-4 text-right" id="bill_amount_v"></td>
											</tr>
											<tr>
												<td class="col-md-8">Tax</td>
												<td class="col-md-4 text-right" id="tax_amount_v"></td>
											</tr>
											<tr>
												<td class="col-md-8">Discount</td>
												<td class="col-md-4 text-right" id="discount_amount_v"></td>
											</tr>
											<tr>
												<td class="col-md-8">Total Bill Payable</td>
												<td class="col-md-4 text-right" id="total_amount_v"></td>
											</tr>
											<tr>
												<td class="col-md-8">Total Paid</td>
												<td class="col-md-4 text-right" id="total_paid_v"></td>
											</tr>
											<tr>
												<td class="col-md-8"><strong>Balance</strong></td>
												<td class="col-md-4 text-right " id="total_balance_v"></td>
											</tr>
										</tbody> 
									</table>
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

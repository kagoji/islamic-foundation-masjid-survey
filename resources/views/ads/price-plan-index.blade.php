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
					Add new price plan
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
						<table class="table table-hover table-bordered table-striped nopadding plan_table" id="plan_table">
							<thead>
								<tr>
									<th>Sr.no</th>
									<th>Title</th>
									<th>Ad Type</th>
									<th class="hidden-xs">Show Type </th>
									<th class="hidden-xs">Location</th>
									<th class="hidden-xs">Display Time</th>
									<th class="hidden-xs">Duration</th>
									<th class="">Rate</th>
									<th class="hidden-xs">Status</th>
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
    <div id="responsive" class="modal fade" tabindex="-1" data-width="800" style="display: none;">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                <i class="clip-close-3"></i>
            </button>
            <h4 class="modal-title">Add new plan</h4>
        </div>
        <form method="POST" action="{{url('/admin/price-plan/store')}}" enctype="multipart/form-data">
            @csrf
        <div class="modal-body">
			<div class="col-md-12">
				<div class="form-group">
					<label for="title">Title*</label>
					<input type="text" class="form-control" name="title" id="title" placeholder="Enter Plan Title" required>
				</div>
				<div class="form-group">
					<label for="details">Details</label>
					<input type="text" class="form-control" name="details" id="details" placeholder="Enter details" >
				</div>
			</div>
			<div class="col-md-6">
				<div class="form-group">
					<label for="ad_size">Ad Size</label>
					<input type="text" class="form-control" name="ad_size" id="ad_size" placeholder="Enter ad size">
				</div>
				<div class="form-group">
					<label for="page_to_show_id">Show in page</label>
					<select class="form-control" name="page_to_show_id" id="page_to_show_id">
						@foreach($pages as $page)
							<option value="{{ $page->id }}">{{ $page->page_title }}</option>
						@endforeach
					</select>
				</div>
				<div class="form-group">
					<label for="plan_type">Plan Type*</label>
					 <select id="plan_type" class="form-control" name="plan_type" required>
						<option value="Monthly">Monthly</option>
						<option value="Daily">Daily</option>
						<option value="Once">Once</option> <!--1:Monthly,2:Daily,3:Once-->
					</select>
				</div>
				<div class="form-group">
					<label for="duration">Duration/Unit*</label>
					<input type="text" class="form-control " name="duration" id="duration" placeholder="Select duration" required>
				</div>
				<div class="form-group">
					<label for="form-field-select-1">
						Status
					</label>
					<select id="status" class="form-control" name="status">
						<option value="Active">Active</option>
						<option value="Inactive">Inactive</option>
					</select>
				</div>
				<div class="form-group">
					<label for="from_hour">From Hour</label>
					<div class="input-group input-append bootstrap-timepicker">
						<input type="text" class="form-control time-picker" name="from_hour" id="from_hour" placeholder="Select From Hour">
						<span class="input-group-addon add-on"><i class="fa fa-clock-o"></i></span>
					</div>
				</div>
				<div class="form-group">
					<label for="country_dependent">Country</label>
					<select id="country_dependent" class="form-control" name="country_dependent">
						<option value="All">All</option>
						<option value="Selective">Selective Country</option>
					</select>
				</div>

			</div> 
			<div class="col-md-6">
				<div class="form-group">
					<label for="ad_type">Ad Type*</label>
					 <select id="ad_type" class="form-control" name="ad_type" required>
						<option value="Image">Image</option>
						<option value="Animation">Animation</option>
						<option value="video">video</option> <!--1:Image, 2: Animation, 3:video-->
					</select>
				</div>				
				<div class="form-group">
					<label for="ad_showcase_type">Show Ad Type*</label>
					 <select id="ad_showcase_type" class="form-control" name="ad_showcase_type" required>
						<option value="Still">Still Image</option>
						<option value="Rotation">Rotation</option>
						<option value="Slider">Slider</option> <!--1:Still Image, 2: Rotation, 3:slider-->
					</select>
				</div>
				<div class="form-group">
					<label for="form-field-select-1">
						Bill Type
					</label>
					<select id="bill_type" class="form-control" name="bill_type">
						<option value="Once">Once</option>
						<option value="Monthly">Monthly</option>
					</select>
				</div>
				<div class="form-group">
					<label for="rate">Rate*</label>
					<input type="text" class="form-control" name="rate" id="rate" placeholder="Select rate" required>
				</div>
				<div class="form-group">
					<label for="display_time">Display Time*</label>
					 <select id="display_time" class="form-control" name="display_time" required>
						<option value="Fullday">All day long</option>
						<option value="Hourely">Selective hours</option><!--1:all day long, 2: selective hour-->
					</select>
				</div>
				<div class="form-group">
					<label for="till_hour">Till Hour</label>
					<div class="input-group input-append bootstrap-timepicker"  data-date-format="HH:mm">
						<input type="text" class="form-control time-picker" name="till_hour" id="till_hour" placeholder="Select Till Hour">
						<span class="input-group-addon add-on"><i class="fa fa-clock-o"></i></span>
					</div>
				</div>
				<div class="form-group">
					<label for="country_to_show">Country List</label>
					<select multiple="multiple" class="form-control search-select" name="country_to_show" id="country_to_show_u">
						<option value="">Select countries</option>
						@if (!empty($countries) && count($countries)>0)
							@foreach($countries as $country)
									<option value="{{$country->id}}"> {{ucfirst($country->name)}} </option>
							@endforeach
						@endif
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
	
	<!-- start: Form to create plan -->
    <div id="responsive2" class="modal fade planEntryModal" tabindex="-1" data-width="800" style="display: none;">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                <i class="clip-close-3"></i>
            </button>
            <h4 class="modal-title">Update plan</h4>
        </div>
        <form method="POST" action="{{url('/admin/price-plan/update')}}" enctype="multipart/form-data">
            @csrf
			@method("PUT")
        <div class="modal-body">
			<input type="hidden" name="plan_id" id="plan_id_u" />
			<div class="col-md-12">
				<div class="form-group">
					<label for="title">Title*</label>
					<input type="text" class="form-control" name="title" id="title_u" placeholder="Enter Plan Title" required>
				</div>
				<div class="form-group">
					<label for="details">Details</label>
					<input type="text" class="form-control" name="details" id="details_u" placeholder="Enter details" >
				</div>
			</div>
			<div class="col-md-6">
				<div class="form-group">
					<label for="ad_size">Ad Size</label>
					<input type="text" class="form-control" name="ad_size" id="ad_size_u" placeholder="Enter ad size">
				</div>
				<div class="form-group">
					<label for="page_to_show_id">Show in page</label>
					<select class="form-control" name="page_to_show_id" id="page_to_show_id_u">
						@foreach($pages as $page)
							<option value="{{ $page->id }}">{{ $page->page_title }}</option>
						@endforeach
					</select>
				</div>
				<div class="form-group">
					<label for="plan_type">Plan Type*</label>
					 <select id="plan_type_u" class="form-control" name="plan_type" required>
						<option value="Monthly">Monthly</option>
						<option value="Daily">Daily</option>
						<option value="Once">Once</option> <!--1:Monthly,2:Daily,3:Once-->
					</select>
				</div>
				<div class="form-group">
					<label for="duration">Duration/Unit*</label>
					<input type="text" class="form-control " name="duration" id="duration_u" placeholder="Select duration" required>
				</div>
				<div class="form-group">
					<label for="form-field-select-1">
						Status
					</label>
					<select id="status_u" class="form-control" name="status">
						<option value="Active">Active</option>
						<option value="Inactive">Inactive</option>
					</select>
				</div>
				<div class="form-group">
					<label for="from_hour">From Hour</label>
					<div class="input-group input-append bootstrap-timepicker">
						<input type="text" class="form-control time-picker" name="from_hour" id="from_hour_u" placeholder="Select From Hour">
						<span class="input-group-addon add-on"><i class="fa fa-clock-o"></i></span>
					</div>
				</div>
				<div class="form-group">
					<label for="country_dependent">Country</label>
					<select id="country_dependent_u" class="form-control" name="country_dependent">
						<option value="All">All</option>
						<option value="Selective">Selective Country</option>
					</select>
				</div>

			</div> 
			<div class="col-md-6">
				<div class="form-group">
					<label for="ad_type">Ad Type*</label>
					 <select id="ad_type_u" class="form-control" name="ad_type" required>
						<option value="Image">Image</option>
						<option value="Animation">Animation</option>
						<option value="video">video</option> <!--1:Image, 2: Animation, 3:video-->
					</select>
				</div>				
				<div class="form-group">
					<label for="ad_showcase_type">Show Ad Type*</label>
					 <select id="ad_showcase_type_u" class="form-control" name="ad_showcase_type" required>
						<option value="Still">Still Image</option>
						<option value="Rotation">Rotation</option>
						<option value="Slider">Slider</option> <!--1:Still Image, 2: Rotation, 3:slider-->
					</select>
				</div>
				<div class="form-group">
					<label for="form-field-select-1">
						Bill Type
					</label>
					<select id="bill_type_u" class="form-control" name="bill_type">
						<option value="Once">Once</option>
						<option value="Monthly">Monthly</option>
					</select>
				</div>
				<div class="form-group">
					<label for="rate">Rate*</label>
					<input type="text" class="form-control" name="rate" id="rate_u" placeholder="Select rate" required>
				</div>
				<div class="form-group">
					<label for="display_time">Display Time*</label>
					 <select id="display_time_u" class="form-control" name="display_time" required>
						<option value="Fullday">All day long</option>
						<option value="Hourely">Selective hours</option><!--1:all day long, 2: selective hour-->
					</select>
				</div>
				<div class="form-group">
					<label for="till_hour">Till Hour</label>
					<div class="input-group input-append bootstrap-timepicker">
						<input type="text" class="form-control time-picker" name="till_hour" id="till_hour_u" placeholder="Select Till Hour">
						<span class="input-group-addon add-on"><i class="fa fa-clock-o"></i></span>
					</div>
				</div>
				<div class="form-group">
				    <label for="country_to_show">Country List</label>
				    <select multiple="multiple" class="form-control search-select" name="country_to_show" id="country_to_show_u">
						<option value="">Select countries</option>
						@if (!empty($countries) && count($countries)>0)
							@foreach($countries as $country)
									<option value="{{$country->id}}"> {{ucfirst($country->name)}} </option>
							@endforeach
						@endif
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
    <div id="viewPlan" class="modal fade planViewModal" tabindex="-1" data-width="800" style="display: none;">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                <i class="clip-close-3"></i>
            </button>
            <h4 class="modal-title">Details price plan</h4>
        </div>
        <div class="modal-body">
            <div class="container">
                <div class="row">
                    <div class="col-xs-12">
						<div class="row">
							<div class="col-sm-12">
								<span class="col-sm-1 text-left"><strong>Title: </strong></span><span class="col-sm-11 text-left" id="title_v"></span><br>
								<span class="col-sm-1 text-left"><strong>Details:</strong></span><span class="col-sm-11 text-left"  id="details_v"></span><br><br>
								<span class="col-sm-1 text-left" id="status_v"></span><span class="col-sm-11 text-left"  ></span><br>
								<br>
							</div>
							<div class="col-sm-6">								
								<span class="col-sm-6 text-left"><strong>Ad Size: </strong></span><span class="col-sm-6 text-left"  id="size_v"></span><br>								
								<span class="col-sm-6 text-left"><strong>Show Location: </strong></span><span class="col-sm-6 text-left"  id="location_v"></span><br>
								<span class="col-sm-6 text-left"><strong>Display Time: </strong></span><span class="col-sm-6 text-left"  id="display_time_v"></span><br>
								<span class="col-sm-6 text-left"><strong>Starting Time: </strong></span><span class="col-sm-6 text-left"  id="from_hour_v"></span><br><br>
								
								<span class="col-sm-6 text-left"><strong>Country dependent: </strong></span><span class="col-sm-6 text-left" id="country_dependent_v"></span><br>
								<span class="col-sm-6 text-left"><strong>Country List: </strong></span><span class="col-sm-6 text-left"  id="country_list_v"></span><br><br>
								
								<span class="col-sm-6 text-left"><strong>Duration: </strong></span><span class="col-sm-6 text-left"  id="duration_v"></span><br>
								<span class="col-sm-6 text-left"><strong>Rate: </strong></span><span class="col-sm-6 text-left"  id="rate_v"></span><br>
							</div>
							<div class="col-sm-6">
								<span class="col-sm-6 text-left"><strong>Ad Type: </strong></span><span class="col-sm-6 text-left"  id="ad_type_v"></span><br>
								<span class="col-sm-6 text-left"><strong>Plan Type: </strong></span><span class="col-sm-6 text-left"  id="plan_type_v"></span><br>
								<span class="col-sm-6 text-left"><strong>Bill Type: </strong></span><span class="col-sm-6 text-left"  id="bill_type_v"></span><br>
								<span class="col-sm-6 text-left"><strong>End Time: </strong></span><span class="col-sm-6 text-left"  id="till_hour_v"></span><br><br>	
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

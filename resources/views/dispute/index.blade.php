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
                    Dispute deleted successfully
                </div>
        </div>
   </div>
  
   <div class="row ">
        <div class="col-md-12">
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
						<li class="active"><a data-toggle="tab" id="listDispute" href="#grid">Dispute List</a></li>
						<li class=""><a data-toggle="tab" id="viewDispute" href="#view" style="display:none">Dispute Details</a></li>
					</ul>
					<div class="tab-content" style="margin-bottom: 10px;">
						<div id="grid" class="tab-pane fade in active">
							<div class="table-responsive">
								<table class="table table-hover table-bordered table-striped nopadding dispute_table" id="dispute_table">
									<thead>
										<tr>
											<th>Sr.no</th>
											<th>Ticket No</th>
											<th>Title</th>
											<th class="hidden-xs">Order</th>
											<th class="hidden-xs">Customer</th>
											<th class="hidden-xs">Partner </th>
											<th >Ticket Status</th>
											<th >Status</th>
											<th>Actions</th>
										</tr>
									</thead>
									<tbody id="tablecontents">
										
									</tbody>
								</table>
							</div>
						</div>
						<div id="view" class="tab-pane fade" >
							<span class="col-sm-2 text-left"><strong>Ticket Number: </strong></span><span class="col-sm-10 text-left" id="ticket_no_v">&nbsp;</span><br>
							<span class="col-sm-2 text-left"><strong>Title:         </strong></span><span class="col-sm-10 text-left" id="title_v">&nbsp;</span><br>
							<span class="col-sm-2 text-left"  >&nbsp;</span><span class="col-sm-1 text-left" id="status_v"></span><span class="col-sm-3 text-left" id="ticket_status_v"></span><span class="col-sm-6 text-left"  ></span><br><br>
							<span class="col-sm-2 text-left"><strong>Created At: </strong></span><span class="col-sm-10 text-left" id="created_at_v"></span><br>
							<span class="col-sm-2 text-left"><strong>Customer: </strong></span><span class="col-sm-10 text-left" id="customer_v"></span><br>
							<span class="col-sm-2 text-left"><strong>Partner: </strong></span><span class="col-sm-10 text-left" id="partner_v"></span><br>
							<span class="col-sm-2 text-left"><strong>Order No: </strong></span><span class="col-sm-10 text-left" id="order_v"></span><br>
							<br><br>
							
							<div class="text-left" id="message_div" ></div>
					
							<span class="col-sm-4 text-left"><strong>&nbsp;</strong></span>&nbsp;<span class="col-sm-8 text-left">&nbsp;</span><br><br>
							<form method="POST" action="{{url('/admin/dispute/update')}}" enctype="multipart/form-data">						
								@csrf
								@method("PUT")
								<input type="hidden" name="dispute_id" id="dispute_id" />
								<div class="form-group">
									<textarea class="form-control" name="details" id="details" placeholder="Enter Message" required ></textarea>
								</div>
								<div class="row">
									<div class="form-group col-sm-3 fileupload-buttonbar">
										<div class="col-lg-3">
											<!-- The fileinput-button span is used to style the file input field as button -->
											<span class="btn btn-success fileinput-button"> <i class="glyphicon glyphicon-plus"></i> <span>Add files...</span>
												<input type="file" name="attachments[]" multiple=""> 
											</span>
										</div>
									</div>

									<div class="form-group col-sm-2 text-left">
										<select id="ticket_status_u" class="form-control" name="ticket_status">
											<option value="Initiated">Initiated</option>
											<option value="Opend">Open</option>
											<option value="Paused">Paused</option>
											<option value="Closed">Closed</option>
										</select>
									</div>
									<div class="form-group col-sm-2 text-left">
										<select id="status_u" class="form-control" name="status">
											<option value="Active">Active</option>
											<option value="Inactive">Inactive</option>
										</select>
									</div>
									<div class="form-group col-sm-5 text-right">
										<button type="submit" class="btn btn-blue btn-lg">
											Save Message
										</button>
									</div>
								</div>
							</form>
						</div>
					</div>
                </div>
            </div>
            <!-- END plan -->
        </div>
    </div>
	
	
	<!-- start: Form to Extend date -->
    <div id="message_edit_modal" class="modal fade message_edit_modal" tabindex="-1" data-width="800" style="display: none;">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                <i class="clip-close-3"></i>
            </button>
            <h4 class="modal-title">Update Message</h4>
        </div>
        <div class="modal-body">
			<input type="hidden" name="dispute_message_id" id="dispute_message_id" />			
			<div class="form-group">
				<label for="display_from">Messaeg</label>
				<textarea class="form-control" name="details_u" id="details_u" placeholder="Enter Message" required ></textarea>
			</div>
			<div class="form-group col-sm-3 fileupload-buttonbar">
				<div class="col-lg-3">
					<!-- The fileinput-button span is used to style the file input field as button -->
					<span class="btn btn-success fileinput-button"> <i class="glyphicon glyphicon-plus"></i> <span>Add files...</span>
						<input type="file" name="attachments[]" multiple=""> 
					</span>
				</div>
			</div>
			<div id="attachment_div"></div>
		</div>	
        <div class="modal-footer col-md-12">
			<div id="modal_message_div" style="display:none"></div>
			<button type="button" id="message_update" class="btn btn-blue btn-lg">
				Update
			</button>
        </div>
    </div>
    <!-- End form--->
	
	
@endsection

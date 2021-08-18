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
            <div class="panel panel-default">


                <div class="panel-heading">
                    <i class="fa fa-external-link-square"></i>
            		{{isset($question_info->survey_questions_option)? $question_info->survey_questions_option : 'Invalid Info'}}

	            	@if(isset($all_masjid_list)&& count($all_masjid_list)>0)
		                <span style="float: right;">
		                	<a href="{{url($prefix.'/question/option/details/pdf/'.$answer_question_id.'/'.$answer_option_id)}}" data-toggle1="tooltip" data-original-title="Excel Download">
		                        <i class="clip-file-excel" ria-hidden="true"></i> Excel
		                    </a>
		                </span>
	                @endif

                </div>
                <div class="panel-body">

                    <table class="table table-hover table-bordered" style="font-size: 12px !important;">
                        <thead class="thead-dark">
                        <tr>
                            <th class="hidden-xs">Sl</th>
                            <th class="hidden-xs">Reg No.</th>
                            <th class="hidden-xs">Name</th>
                            <th class="hidden-xs">District</th>
                            <th class="hidden-xs">Upazila</th>
                            <th class="hidden-xs">Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @if(isset($all_masjid_list) && count($all_masjid_list)>0)
                            @foreach($all_masjid_list as $key => $masjid)
                                <tr>
                                    <td>{{ $key+1 }}</td>
                                    <td>{{ isset($masjid->masjid_registration_no)?$masjid->masjid_registration_no:'' }}</td>
                                    <td>{{ isset($masjid->masjid_name)?$masjid->masjid_name:'' }}</td>
                                    <td>{{ isset($masjid->masjid_district_name)?$masjid->masjid_district_name:'' }}</td>
                                    <td>{{ isset($masjid->masjid_upazila_name)?$masjid->masjid_upazila_name:'' }}</td>
                                    <td>
                                    	<a class="btn btn-success" href="{{url($prefix.'/single/masjid/details/information/'.base64_encode($masjid->answer_masjid_profile_id))}}" target="_blank"> <i class="clip-file-check"></i> View Details</a>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="7">No data available</td>
                            </tr>
                        @endif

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
        $(function () {
            var site_url = $('.site_url').val();
            var site_prefix = $('.site_prefix').val();

			// news delete
            $('.masjid_delete').on('click', function (e) {
                e.preventDefault();
                var id = $(this).data('masjid-id');
                bootbox.dialog({
                    message: "Are you sure you want to delete this Masjid Info ?",
                    title: "<i class='glyphicon glyphicon-trash'></i> Delete !",
                    buttons: {
                        success: {
                            label: "No",
                            className: "btn-success btn-squared",
                            callback: function () {
                                $('.bootbox').modal('hide');
                            }
                        },
                        danger: {
                            label: "Delete!",
                            className: "btn-danger btn-squared",
                            callback: function () {
                                $.ajax({
                                    type: 'GET',
                                    url: site_url + site_prefix + '/masjid/delete/' + id,
                                }).done(function (response) {
                                    bootbox.alert(response,
                                        function () {
                                            location.reload(true);
                                        }
                                    );
                                }).fail(function (response) {
                                    bootbox.alert(response);
                                })
                            }
                        }
                    }
                });
            });
        });
    </script>
@endsection


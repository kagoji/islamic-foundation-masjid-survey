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
                    Masjid List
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
                            <th class="hidden-xs">Status</th>
                            <th class="hidden-xs">ReporterName</th>
                            <th class="hidden-xs">Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @if(isset($all_masjid_list) && count($all_masjid_list)>0)
                            <?php $page = isset($_GET['page']) ? ($_GET['page'] - 1) : 0;?>
                            @foreach($all_masjid_list as $key => $masjid)
                                <tr>
                                    <td>{{ ($key+1+($perPage*$page)) }}</td>
                                    <td>{{ isset($masjid->masjid_registration_no)?$masjid->masjid_registration_no:'' }}</td>
                                    <td>{{ isset($masjid->masjid_name)?$masjid->masjid_name:'' }}</td>
                                    <td>{{ isset($masjid->masjid_district_name)?$masjid->masjid_district_name:'' }}</td>
                                    <td>{{ isset($masjid->masjid_upazila_name)?$masjid->masjid_upazila_name:'' }}</td>
                                    <td>
                                        @if(isset($masjid->is_survey_complete) &&($masjid->is_survey_complete==1))
                                            <span class="badge badge-success">complete</span>
                                        @else
                                            <span class="badge badge-info">Draft</span>
                                        @endif
                                        
                                    </td>
                                    <td>{{ isset($masjid->profile_creator_name)?$masjid->profile_creator_name:'' }}</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-purple">
                                                <i class="fa fa-wrench"></i>
                                                Setting
                                            </button>
                                            <button data-toggle="dropdown" class="btn btn-purple dropdown-toggle">
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu" role="menu">
                                                @if(\Auth::check() && (\Auth::user()->user_type=='admin' || (isset($masjid->profile_created_by)&&($masjid->profile_created_by==\Auth::user()->id))))
                                                    <li>
                                                        <a href="{{url($prefix.'/masjid/survey/questions',base64_encode($masjid->id))}}"
                                                           target="_blank"><i class="fa fa-pencil "></i> Edit</a></li>
                                                    @if(\Auth::check() && (\Auth::user()->user_type=='admin'))
                                                        <li><a data-masjid-id="{{$masjid->id}}" class="masjid_delete"><i
                                                                        class="fa  fa-trash-o"></i> Delete</a></li>
                                                        <li class="divider"></li>
                                                    @endif
                                                @endif
                                                <li>
                                                    <a href="{{url($prefix.'/masjid/details/information/'.base64_encode($masjid->id))}}" target="_blank"> <i class="clip-file-check"></i> View Details</a>
                                                    <!-- <a href="{{url($prefix.'/single/masjid/details/pdf/'.base64_encode($masjid->id))}}" target="_blank"> <i class="clip-file-check"></i> View Details</a> -->
                                                </li>
                                            </ul>
                                        </div>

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
                    {!! isset($pagination)&&!empty($pagination)?$pagination:'' !!}
                </div>
            </div>

            <!-- END Categoreis -->
        </div>
    </div>

    <div id="myModal" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
         aria-hidden="true">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            <h3 id="myModalLabel">Modal header</h3>
        </div>
        <div class="modal-body">
            <p>One fine body…</p>
        </div>
        <div class="modal-footer">
            <button class="btn" data-dismiss="modal" aria-hidden="true">Close</button>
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


<table class="table table-hover table-bordered" style="font-size: 12px !important;">
    <thead class="thead-dark">
        <tr>
            <th class="hidden-xs">Sl</th>
            @if(isset($all_masjid_list) && count($all_masjid_list)>0)
                @foreach($all_masjid_list as $key => $masjid)
                    @foreach($masjid as $op_key => $option)
                        @if($key==0)
                            <th>{{$op_key}}</th>
                        @endif
                    @endforeach
                @endforeach
            @else
                <th class="hidden-xs">Reg No.</th>
                <th class="hidden-xs">Name</th>
                <th class="hidden-xs">District</th>
                <th class="hidden-xs">Upazila</th>
                <th class="hidden-xs">ReporterName</th>
            @endif
        </tr>
    </thead>
    <tbody>
    @if(isset($all_masjid_list) && count($all_masjid_list)>0)
        @foreach($all_masjid_list as $key => $masjid)
            <tr>
                <td>{{$key}}</td>
                @foreach($masjid as $op_key => $option)

                        <th>{{$option}}</th>

                @endforeach
            <tr>
        @endforeach
    @else
        <tr>
            <td colspan="6">No data available</td>
        </tr>
    @endif

    </tbody>
</table>




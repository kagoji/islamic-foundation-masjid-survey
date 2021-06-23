<table class="table table-hover table-bordered" style="font-size: 12px !important;">
    <thead class="thead-dark">
    <tr>
        <th class="hidden-xs">Sl</th>
        <th class="hidden-xs">Reg No.</th>
        <th class="hidden-xs">Name</th>
        <th class="hidden-xs">District</th>
        <th class="hidden-xs">Upazila</th>
        <th class="hidden-xs">{{isset($all_masjid_list[0]->answer_question_title)&&!empty($all_masjid_list[0]->answer_question_title)?$all_masjid_list[0]->answer_question_title:'FieldName'}}</th>
    </tr>
    </thead>
    <tbody>
    @if(isset($all_masjid_list) && count($all_masjid_list)>0)
        @foreach($all_masjid_list as $key => $masjid)
            <tr>
                <td>{{ ($key+1) }}</td>
                <td>{{ isset($masjid->masjid_registration_no)?$masjid->masjid_registration_no:'' }}</td>
                <td>{{ isset($masjid->masjid_name)?$masjid->masjid_name:'' }}</td>
                <td>{{ isset($masjid->masjid_district_name)?$masjid->masjid_district_name:'' }}</td>
                <td>{{ isset($masjid->masjid_upazila_name)?$masjid->masjid_upazila_name:'' }}</td>
                <td>{{ isset($masjid->survey_question_answer)?$masjid->survey_question_answer:'' }}</td>
            </tr>
        @endforeach
    @else
        <tr>
            <td colspan="6">No data available</td>
        </tr>
    @endif

    </tbody>
</table>




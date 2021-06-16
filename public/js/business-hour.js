
$(function () {
    var site_url = $('.site_url').val();

    function getAdminScheduleDetails(partner_id) {
        $.get(site_url + '/admin/view-schedule/' + partner_id, function (data) {
            var table_html = ''
            if(data.details){
                $.each(data.details, function (i, j) {
                    table_html += '<tr class="text-center">' +
                        '<input type="hidden" name="busns_hr_dtl_id" class="busns_hr_dtl_id" value="' +j.id + '">' +
                        '<input type="hidden" name="busns_hr_id" class="busns_hr_id" value="' +j.partner_business_hour_id + '">'
                        + '<td>'+ j.working_day +'</td>' +
                        '<td>'+ j.work_hour_from +'</td>' +
                        '<td>'+ j.work_hour_to +'</td>' +
                        '<td>' +
                        '<a href="#" class="btn btn-xs tooltips btn-success edtBznsDtl"><i class="clip-pencil-3"></i></a>' +
                        ' <a href="#" class="btn btn-xs tooltips btn-danger dltBznsDtl"><i class="clip-close-2"></i></a>' +
                        '</td>'
                        + '</tr>'
                    ;
                })
                $('.schedule_details tbody').html(table_html)
            }

            if(data.schedule && $('.working_day_plan').val() == 0){
                if(data.schedule[0].days_in_a_week)
                $('.days_in_a_week_div').find('.btn-light').removeClass('btn-light').addClass('btn-primary');
                $('.days_in_a_week_btn').each(function (i,j) {
                    if($(this).attr('week_data') == data.schedule[0].days_in_a_week){
                        $(this).removeClass('btn-primary').addClass('btn-light')
                    }
                })
                $('.days_in_a_week').val(data.schedule[0].days_in_a_week)
                var ee = $('.starting_day option').filter(function () { return $(this).html() == data.schedule[0].starting_day; }).val();
                $('.starting_day').val(ee)
            }
            var business_start_time = data.schedule[0].business_start_time.split(':');
            var total_work_hour = data.schedule[0].total_work_hour.split(':');
            $('.work_hour').val(total_work_hour[0]);
            $('.work_minute').val(total_work_hour[1]);
            $('.start_hour').val(business_start_time[0]);
            $('.start_minute').val(business_start_time[1]);

        }, 'json')
    }

    function getScheduleDetails(id){
        $.get(site_url + '/partner/view-schedule/' + id, function (data) {
            var table_html = ''
            if(data.details){
                $.each(data.details, function (i, j) {
                    table_html += '<tr class="text-center">' +
                        '<input type="hidden" name="busns_hr_dtl_id" class="busns_hr_dtl_id" value="' +j.id + '">' +
                        '<input type="hidden" name="busns_hr_id" class="busns_hr_id" value="' +j.partner_business_hour_id + '">'
                        + '<td>'+ j.working_day +'</td>' +
                        '<td>'+ j.work_hour_from +'</td>' +
                        '<td>'+ j.work_hour_to +'</td>' +
                        '<td>' +
                        '<a href="#" class="btn btn-xs tooltips btn-success edtBznsDtl"><i class="clip-pencil-3"></i></a>' +
                        ' <a href="#" class="btn btn-xs tooltips btn-danger dltBznsDtl"><i class="clip-close-2"></i></a>' +
                    '</td>'
                    + '</tr>'
                    ;
                })
                $('.schedule_details tbody').html(table_html)
            }

        }, 'json')
    }
    // $("select").select2();
    $('.businessHourForm').on('click', '.days_in_a_week_btn', function () {
        var This = $(this);
        This.parents('.days_in_a_week_div').find('.btn-light').removeClass('btn-light').addClass('btn-primary');
        This.removeClass('btn-primary').addClass('btn-light')
        This.parents('.days_in_a_week_div').find('.days_in_a_week').val($(this).attr('week_data'))

    })

    $('.businessHourForm').on('click', '.day_in_a_week_btn', function () {
        var This = $(this);
        This.parents('.day_in_a_week_div').find('.btn-light').removeClass('btn-light').addClass('btn-primary');
        This.removeClass('btn-primary').addClass('btn-light')
        This.parents('.day_in_a_week_div').find('.day_in_a_week').val($(this).attr('week_data'))

    })

    $('.savePartnerSchedule').on('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        // var partner_id = $('.partner_id').val();
        $.post(site_url + '/partner/save-schedule', $('.businessHourForm').serialize(), function (data) {
            if(data.status == 'success'){
                getScheduleDetails(data.schedule_id)
            }
        }, 'json')
    })

    $('.schedule_details').on('click', '.edtBznsDtl', function (e) {
        e.preventDefault();
        e.stopPropagation();
        var dtl_id = $(this).parents('tr').find('.busns_hr_dtl_id').val();
        var busns_hr_id = $(this).parents('tr').find('.busns_hr_id').val();
        var start_day = $(this).parents('tr').find('td').eq(0).html();
        var start_hour = $(this).parents('tr').find('td').eq(1).html();
        var end_hour = $(this).parents('tr').find('td').eq(2).html();
        var split_strt_hr = start_hour.split(':');
        var split_end_hr = end_hour.split(':');
        $('.bznsDtlModal').find('.dtl_id').val(dtl_id);
        $('.bznsDtlModal').find('.busns_hr_id').val(busns_hr_id);
        var ee = $('.bznsDtlModal').find('.starting_day option').filter(function () { return $(this).html() == start_day; }).val();
        $('.bznsDtlModal').find('.starting_day').val(ee);
        $('.bznsDtlModal').find('.start_hour').val(split_strt_hr[0]);
        $('.bznsDtlModal').find('.end_hour').val(split_end_hr[0]);
        $('.bznsDtlModal').find('.start_minute').val(split_strt_hr[1]);
        $('.bznsDtlModal').find('.end_minute').val(split_end_hr[1]);
        $('.bznsDtlModal').modal()
    });

    //update details
    $('.bznsDtlModal').on('click', '.saveBznsDtlBtn', function (e) {
        e.preventDefault();
        e.stopPropagation();
        $.post(site_url + '/update-schedule-details', $('.businessDtlsHourForm').serialize(), function (data) {
            if(data.status == 'success'){
                getScheduleDetails(data.details.partner_business_hour_id)
                $('.bznsDtlModal').modal('hide')
            }
        }, 'json')
    })


    $('.schedule_details').on('click', '.dltBznsDtl', function (e) {
        e.preventDefault();
        e.stopPropagation();
        var dtl_id = $(this).parents('tr').find('.busns_hr_dtl_id').val();
        var This = $(this)
        $.get(site_url + '/delete-schedule-details/' + dtl_id, function (data) {
            if(data.status == 'success'){
                This.parents('tr').remove();
            }
        }, 'json')
    })

    //show partner wise
    $('.service_item_partner_id').on('change', function (e) {
        e.preventDefault();
        var partner_id = $(this).val()
        getAdminScheduleDetails(partner_id);
    })

    //admin save partner
    $('.saveAdminPartnerSchedule').on('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        // var partner_id = $('.partner_id').val();
        if($('.working_day_plan').val() == 0){
            $.post(site_url + '/admin/save-schedule', $('.businessHourForm').serialize(), function (data) {
                if(data.status == 'success'){
                    getAdminScheduleDetails(data.partner_id)
                }
            }, 'json')
        } else {
            $.post(site_url + '/admin/save-selected-schedule', $('.businessHourForm').serialize(), function (data) {
                if(data.status == 'success'){
                    getAdminScheduleDetails(data.partner_id)
                }
            }, 'json')
        }

    })

    //update details
    $('.bznsDtlModal').on('click', '.saveAdminBznsDtlBtn', function (e) {
        e.preventDefault();
        e.stopPropagation();
        $.post(site_url + '/update-schedule-details', $('.businessDtlsHourForm').serialize(), function (data) {
            if(data.status == 'success'){
                getAdminScheduleDetails($('.service_item_partner_id').val())
                $('.bznsDtlModal').modal('hide')
            }
        }, 'json')
    })

    $('.working_day_plan').on('change', function (e) {
        e.preventDefault();
        var working_day_plan = $(this).val();
        // $('.businessHourForm').get(0).reset()
        if(working_day_plan == 1){
            $('.starting_day_div').addClass('hide');
            $('.week_days_select_total').addClass('hide');
            $('.working_hours_div').addClass('hide');
            $('.week_days_select').removeClass('hide');
            $('.end_time_div').removeClass('hide');
        } else {
            $('.starting_day_div').removeClass('hide');
            $('.week_days_select_total').removeClass('hide');
            $('.working_hours_div').removeClass('hide');
            $('.week_days_select').addClass('hide');
            $('.end_time_div').addClass('hide');
        }

    })
})

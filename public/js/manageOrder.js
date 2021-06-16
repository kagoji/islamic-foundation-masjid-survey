
$(function(){
    var site_url = $('.site_url').val();
    var site_prefix = $('.site_prefix').val();

    function getAllNotification(){
        $.get(site_url + '/get-notification', function (data) {
            $('.notifications_list').html(data);
            /*if(data.new){
                $('.notificationCounter').html(data.new);
                $('.notificationCounter').attr('notificationCount', data.new);
                $('.notificationCountertext').html(' You have ' + data.new + ' new notifications')
            }

            let html = '';
            if(data.data){
                $(data.data).each(function (i,j) {
                    var notify_data = JSON.parse(j.notify_data)
                    html+= '<li>' +
                        '<a href="javascript:void(0)">' +
                        '<span class="label label-primary" notify_id="'+ j.id +'"><i class="fa fa-user"></i></span>' +
                        '<span class="message">'+ notify_data.message +'</span>' +
                        // '<span class="time"> 1 min</span>' +
                        '</a>' +
                        '</li>'
                });
                $('.notificationList ul').html(html);
            }*/
        }, 'html')
    }
    getAllNotification();

    $('.orderAdminTbl thead tr').clone(true).appendTo( '.orderAdminTbl thead' );
    var exceptArr = [0,1,2,5,9]
    $('.orderAdminTbl thead tr:eq(1) th').each( function (i) {
        if($.inArray(i, exceptArr) !== -1) {
            return;
        }
        var title = $(this).text();
        $(this).html( '<input type="text" placeholder="Search '+title+'" style="width: 110px !important; font-size:10px"/>' );

        $( 'input', this ).on( 'keyup change', function () {
            if ( table.column(i) !== this.value ) {
                table
                    .column(i)
                    .search( this.value )
                    .draw();
            }
        } );
    });
    var table = $('.orderAdminTbl').DataTable({
        "orderCellsTop": true,
        "fixedHeader": true,
        "processing": false,
        "serverSide": true,
        "ordering": false,
        "ajax": {
            "url": site_url+site_prefix+"/service/partner/order-json-list",
            "dataType": "json",
            "type": "POST",
            "data":{ _token: $('#token').val()}
        },
        "aoColumns": [
            { mData: 'expand'},
            { mData: 'service_date'},
            { mData: 'order_no'},
            { mData: 'service_name' },
            // { mData: 'company_name'},
            // { mData: 'service_date'},
            // { mData: 'cost'},
            { mData: 'is_valid'},
            { mData: 'service_order_grand_total'},
            { mData: 'service_order_status'},
            { mData: 'service_order_deliver_status'},
            { mData: 'service_order_payment_status'},
            { mData: 'action'},
        ]
    });

    $('.orderCustomerTbl thead tr').clone(true).appendTo( '.orderCustomerTbl thead' );
    var exceptArr = [0,1,2,5,9]
    $('.orderCustomerTbl thead tr:eq(1) th').each( function (i) {
        if($.inArray(i, exceptArr) !== -1) {
            return;
        }
        var title = $(this).text();
        $(this).html( '<input type="text" placeholder="Search '+title+'" style="width: 110px !important; font-size:10px"/>' );

        $( 'input', this ).on( 'keyup change', function () {
            if ( orderCustomerTbl.column(i) !== this.value ) {
                orderCustomerTbl
                    .column(i)
                    .search( this.value )
                    .draw();
            }
        } );
    });
    //customer order listing
    var orderCustomerTbl = $('.orderCustomerTbl').DataTable({
        "orderCellsTop": true,
        "fixedHeader": true,
        "processing": false,
        "serverSide": true,
        "ordering": false,
        "ajax": {
            "url": site_url+site_prefix+"/service/partner/customer-order-json-list/" + $('.order_customer_id').val(),
            "dataType": "json",
            "type": "POST",
            "data":{ _token: $('#token').val()}
        },
        "aoColumns": [
            { mData: 'expand'},
            { mData: 'service_date'},
            { mData: 'order_no'},
            { mData: 'service_name' },
            // { mData: 'company_name'},
            // { mData: 'service_date'},
            // { mData: 'cost'},
            { mData: 'is_valid'},
            { mData: 'service_order_grand_total'},
            { mData: 'service_order_status'},
            { mData: 'service_order_deliver_status'},
            { mData: 'service_order_payment_status'},
            { mData: 'action'},
        ]
    });


    $('.orderSearchBtn').on('click', function (e){
        e.preventDefault();
        table.ajax.url(site_url+site_prefix+'/service/partner/order-json-list?'+$('.orderSearchForm').serialize()).load();
    })

    var partnertable = $('.orderPartnerTbl').DataTable({
        "processing": false,
        "serverSide": true,
        "ordering": false,
        "ajax": {
            "url": site_url+site_prefix+"/service/order-json-list",
            "dataType": "json",
            "type": "POST",
            "data":{ _token: $('#token').val()}
        },
        "aoColumns": [
            { mData: 'expand'},
            { mData: 'created_at'},
            { mData: 'order_no'},
            { mData: 'customer_name' },
            // { mData: 'company_name'},
            // { mData: 'service_date'},
            { mData: 'cost'},
            { mData: 'service_order_grand_total'},
            { mData: 'service_order_status'},
            { mData: 'service_order_deliver_status'},
            { mData: 'service_order_payment_status'},
            { mData: 'action'},
        ]
    });

//notification json
    $('.notificationDataTbl').DataTable({
        "processing": false,
        "serverSide": true,
        "ordering": false,
        "ajax": {
            "url": site_url+"/notification-json-list",
            "dataType": "json",
            "type": "POST",
            "data":{ _token: $('#token').val()}
        },
        "aoColumns": [
            { mData: 'sl'},
            { mData: 'title'},
            { mData: 'message'},
            //{ mData: 'url'},
        ]
    });

    //order details
    $('.orderAdminTbl').on('click', '.previwOrderDtlsBtn', function (e) {
        e.preventDefault();
        e.stopPropagation();

        var order_id = $(this).attr('id');
        $.get(site_url+site_prefix+'/order-details/' + order_id, function (data) {

            $('.viewOrderDetailsModal').html(data);
            $('.viewOrderDetailsModal').modal();//now its working
        }, 'html')

    })

    //order details
    $('.orderPartnerTbl').on('click', '.previwOrderDtlsBtn', function (e) {
        e.preventDefault();
        e.stopPropagation();

        var order_id = $(this).attr('id');
        var partner_id = $(this).attr('partner_id');
        $.get(site_url+site_prefix+'/order-details-partner/' + order_id + '/' + partner_id, function (data) {

            $('.viewOrderDetailsModal').html(data);
            $('.viewOrderDetailsModal').modal();//now its working
        }, 'html')
    });

    $('.viewOrderDetailsModal').on('click', '.orderStatusBtn', function (e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).attr('disabled','disabled');
        var order_id = $('.viewOrderDetailsModal').find('.order_id').val();
        var order_status = $(this).attr('btnattr');
        $.post(site_url+site_prefix+'/order-status-update', {'order_id':order_id, order_status : order_status}, function (data) {
            $(".viewOrderDetailsModal .close").click();
            $('.orderTblCommonClass').DataTable().ajax.reload(null,false);
            $.notify(data.msg, data.status);
        },'json');

        // return false;
    });


    $('.viewOrderDetailsModal').on('click', '.orderItemStatusBtn', function (e) {
        $(this).attr('disabled','disabled');
        var order_id = $(this).attr('td_ord_id');
        var order_item_status = $(this).attr('td_ord_type');
        var This = $(this);
        $.post(site_url+site_prefix+'/order-item-status', {order_id : order_id, order_item_status : order_item_status}, function (data) {
            // console.log(data);
            if(data.order_status == 'accepted'){
                This.parents('.orderDtlPreviewTable tr').find('.orderitemStatusLable').html('<span class="label label-primary">'+ data.order_status + '</span>')
                This.parents('.orderDtlPreviewTable tr').find('.ordItmStsSpan').html('<a href="#" class="btn btn-xs tooltips btn-info orderItemStatusBtn processBtn" td_ord_id="'+ order_id +'" title="Process Start" td_ord_type="processed">' +
                    '<i class="fa fa-wrench" aria-hidden="true"></i>' +
                    '</a>');
            }else if(data.order_status == 'rejected'){
                This.parents('.orderDtlPreviewTable tr').find('.orderitemStatusLable').html('<span class="label label-danger">'+ data.order_status + '</span>')
            }else if(data.order_status == 'processed'){
                This.parents('.orderDtlPreviewTable tr').find('.orderitemStatusLable').html('<span class="label label-info">'+ data.order_status + '</span>')
                This.parents('.orderDtlPreviewTable tr').find('.ordItmStsSpan').html('<a href="#" class="btn btn-xs tooltips btn-success orderItemStatusBtn processBtn" td_ord_id="'+ order_id +'" title="Process Start" td_ord_type="completed">' +
                    '<i class="fa fa-thumbs-o-up" aria-hidden="true"></i>' +
                    '</a>');
            }else if(data.order_status == 'completed'){
                This.parents('.orderDtlPreviewTable tr').find('.orderitemStatusLable').html('<span class="label label-success">'+ data.order_status + '</span>')
                This.parents('.orderDtlPreviewTable tr').find('.ordItmStsSpan').html('');
            }
            $('.orderTblCommonClass').DataTable().ajax.reload(null, false);
            $.notify(data.msg, data.status);
        }, 'json')
    });

    function format ( d, data ) {
        var htm_table = '';
        htm_table+= '<table class="table table-hover" style="width:50%;"  align="center"><tr>';
        var once_added = 0;
        $(data).each(function (i,j) {
            if(j.orders_items_class_id == 0){
                htm_table += '<th>Main Service</th>' +
                    '<td>' + j.service_pricing_title + '</td>' +
                    '<td>' + j.service_pricing_currency_unit + ' '+ j.orders_items_type_cost + '</td>'+
                    '<tr>';
            } else if(j.orders_items_class_id > 0) {
                if(once_added == 0){
                    htm_table += '<tr><th>Additional Elements</th>';
                    once_added = 1;
                } else {
                    htm_table += '<tr><th></th>';
                }
                htm_table += '<td>' + j.attribute_field_value + '</td>' +
                    '<td>' + j.service_pricing_currency_unit + ' '+ j.orders_items_type_cost + '</td>'+
                    '<tr>';
            }
        });
        htm_table+= '</table>';
        return htm_table;
    }

    $('.orderAdminTbl').on('click', '.expandOrderList', function (e) {
        e.preventDefault();
        var order_id = $(this).attr('expand_order_id');
        var tr = $(this).closest('tr');
        var row = table.row( tr );

        $.get(site_url + site_prefix+'/order-items/' + order_id, function (data) {
            if ( row.child.isShown() ) {
                // This row is already open - close it
                row.child.hide();
                tr.removeClass('shown');
            }
            else {
                // Open this row
                row.child( format(row.data(), data) ).show();
                tr.addClass('shown');
            }
        }, 'json')
    })

    $('.orderPartnerTbl').on('click', '.expandOrderList', function (e) {
        e.preventDefault();
        var order_id = $(this).attr('expand_order_id');
        var tr = $(this).closest('tr');
        var row = partnertable.row( tr );

        $.get(site_url + site_prefix +'/order-items/' + order_id, function (data) {
            if ( row.child.isShown() ) {
                // This row is already open - close it
                row.child.hide();
                tr.removeClass('shown');
            }
            else {
                // Open this row
                row.child( format(row.data(), data) ).show();
                tr.addClass('shown');
            }
        }, 'json')
    })


    //view partner documents
    $('.document_verify_btn').on('click', function (e){
        e.preventDefault();
        partner_id = $(this).attr('data-partner-id');
        $.get(site_url + site_prefix+'/service/partner/verification-docs/id-' + partner_id, function (data){
            var doc_html = '';
            var veri_type_id = [];
            var ver_btn = 0;
            if(data.length > 0){
                $(data).each(function (i,j) {
                    if(ver_btn == 0){
                        ver_btn = j.verification_status == 'received' ? 1 : 0;
                    }
                    if(j.verification_status == 'received'){
                        veri_type_id.push(j.id);
                    }

                    doc_html += '<div class="row">'
                    + '<div class="col-sm-4">'
                    + '<strong><span class="doc_name">' + j.document_type.toUpperCase() + '</span></strong>' +
                        '('+ j.verification_status +')'+ '<br>'
                    + '</div><div class="col-sm-8">'
                    + (j.document_front_side ? '<img width="150px" height="150px" src="'+ j.document_front_side +'" alt="doc photo" class="doc_image zoom">' : '')
                    + ' ' + (j.document_back_side ? '<img width="150px" height="150px" src="'+ j.document_back_side +'" alt="doc photo" class="doc_image zoom">' : '')
                    + ' </div></div> <br>';
                });
            }
            if(ver_btn == 0){
                $('.viewVerificationDocsModal').find('.modal-footer').addClass('hide');
            } else {
                $('.viewVerificationDocsModal').find('.modal-footer').removeClass('hide');

            }
            $('.viewVerificationDocsModal').find('.verificationImageDiv').html(doc_html);
            $('.viewVerificationDocsModal').find('.verification_id').val(veri_type_id);

            $('.viewVerificationDocsModal').modal();
        }, 'json')
        // $('.viewVerificationDocsModal').modal();
        // console.log()
    });

    $('.viewVerificationDocsModal').find('.accptBtn').on('click', function(e){
        e.preventDefault();
        var veri_type_id = $('.viewVerificationDocsModal').find('.verification_id').val();
        $.post(site_url + site_prefix+'/service/partner/verification-docs/status-update',
            {ver_id : veri_type_id, status : 'verified'}, function (data){
                alert(data.msg)
                location.reload();
            }, 'json')
    });

    $('.viewVerificationDocsModal').find('.rjctBtn').on('click', function(e){
        e.preventDefault();
        var veri_type_id = $('.viewVerificationDocsModal').find('.verification_id').val();
        $.post(site_url + site_prefix+'/service/partner/verification-docs/status-update',
            {ver_id : veri_type_id, status : 'rejected'}, function (){
                alert(data.msg)
                location.reload();
            }, 'json')
    });

    $('.partnerSearchTable').on('change', '.search_type', function (e){
        e.preventDefault();
        var search_type = $(this).val();
        $.get(site_url + site_prefix+'/service/column-enum/list/' + search_type,
             function (data){
               if(data.length > 0){
                   $('.search_keyword_select').removeClass('hide');
                   $('.search_keyword_input').addClass('hide');
                   $('.search_keyword_input').attr('name', 'newName');
                   $('.search_keyword_select').attr('name', 'search_keyword');
                   var option_html = '';
                   $(data).each(function (i,j) {
                       option_html += '<option value="'+ j +'">' + j +
                           '</option>'
                   });
                   $('.search_keyword_select').html(option_html);
               } else {
                   $('.search_keyword_select').addClass('hide');
                   $('.search_keyword_input').removeClass('hide');
                   $('.search_keyword_select').attr('name', 'newName');
                   $('.search_keyword_input').attr('name', 'search_keyword');
               }
            }, 'json')
    });

    $('.orderSearchTable').on('change', '.search_type', function (e){
        e.preventDefault();
        var search_type = $(this).val();
        if(search_type == 'tasker'){
            $('.order_search_keyword_select').removeClass('hide');
            $('.order_search_keyword_input').addClass('hide');
            $('.order_search_keyword_select').attr('name', 'search_keyword');
            $('.order_search_keyword_input').attr('name', 'search_keyword_input');

            $.get(site_url + site_prefix+'/service/partner/order-key/' + search_type, function (data){
                var option_html = '';
                option_html += '<option value="">Select Partner</option>'
                $(data).each(function (i,j){
                    option_html += '<option value="'+ j.id +'">' + j.partner_name +
                        '</option>'
                })
                $('.order_search_keyword_select').html(option_html);
            }, 'json')
        } else if(search_type == 'customer'){
            $('.order_search_keyword_select').removeClass('hide');
            $('.order_search_keyword_input').addClass('hide');
            $('.order_search_keyword_select').attr('name', 'search_keyword');
            $('.order_search_keyword_input').attr('name', 'search_keyword_input');
            $.get(site_url + site_prefix+'/service/partner/order-key/' + search_type, function (data){
                var option_html = '';
                option_html += '<option value="">Select Customer</option>'
                $(data).each(function (i,j){
                    option_html += '<option value="'+ j.customer_user_id +'">' + j.customer_name +
                        '</option>'
                })
                $('.order_search_keyword_select').html(option_html);
            }, 'json')
        } else if(search_type == 'service'){
            $('.order_search_keyword_select').removeClass('hide');
            $('.order_search_keyword_input').addClass('hide');
            $('.order_search_keyword_select').attr('name', 'search_keyword');
            $('.order_search_keyword_input').attr('name', 'search_keyword_input');

            $.get(site_url + site_prefix+'/service/partner/order-key/' + search_type, function (data){
                var option_html = '';
                option_html += '<option value="">Select Service</option>'
                $(data).each(function (i,j){
                    option_html += '<option value="'+ j.id +'">' + j.category_name +
                        '</option>'
                })
                $('.order_search_keyword_select').html(option_html);
            }, 'json')
        } else if(search_type == 'deal_near_you'){
            $('.order_search_keyword_select').removeClass('hide');
            $('.order_search_keyword_input').addClass('hide');
            $('.order_search_keyword_select').attr('name', 'search_keyword');
            $('.order_search_keyword_input').attr('name', 'search_keyword_input');
            $.get(site_url + site_prefix+'/service/partner/order-key/' + search_type, function (data){
                var option_html = '';
                option_html += '<option value="">Select Deal Near you</option>'
                $(data).each(function (i,j){
                    option_html += '<option value="'+ j.service_pricing_item_id +'">' + j.service_pricing_title +
                        '</option>'
                })
                $('.order_search_keyword_select').html(option_html);
            }, 'json')
        } else if(search_type == 'order_date' || search_type == 'service_date'){
            $('.order_search_keyword_select').addClass('hide');
            $('.order_search_keyword_input').removeClass('hide');
            $('.order_search_keyword_input').attr('name', 'search_keyword')
            $('.order_search_keyword_select').attr('name', 'search_keyword_select')
            $( ".order_search_keyword_input" ).datepicker();
        }

    })
});

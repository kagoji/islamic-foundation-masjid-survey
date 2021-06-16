$(function(){
    var site_url = $('.site_url').val();

    $('.orderHistoryTbl').on('click', '.expandTbl', function () {
        var This = $(this);
        var order_id = This.find('.service_order_id').val();
        $.get(site_url+'/customer-order-item-details/' + order_id, function (data) {
            var html_ = ''
            $.each(data, function (i,j) {
                html_ +='<tr>' +
                    '<td>' + j.service_pricing_title +'</td>' +
                    '<td>'+ j.partner_name +'</td>'+
                    '<td>'+ j.orders_items_type_cost +'</td>'+
                    '<td>' +
                    '<span class="glyphicon glyphicon-file partnerWiseDetails" order_id="'+ order_id +'" service_id ="'+ j.service_items_id +'" aria-hidden="true" style="color: #1bb54b;font-size: 24px !important; cursor: pointer;"></span>'+
                    '&nbsp' +
                    (j.service_order_deliver_status != 'completed' ?
                    '<span class="glyphicon glyphicon-envelope sendPartnerMessage" partner_name="'+ j.partner_name +'" id="'+ j.partner_id +'" order_id="'+ order_id +'" service_id="'+j.service_items_id+'" aria-hidden="true" partner_logo="'+ j.partner_logo +'" style="color: #336599;font-size: 24px !important; cursor: pointer;""></span>'
                    : '') +'</td>' +
                    '</tr>';
            });
            This.parents('tr').next().find('.collapseTable tbody').html(html_);
            This.parents('tr').next().collapse('toggle')
        }, 'json')

    })

    $(".orderHistoryTbl").on('click', '.partnerWiseDetails', function (e) {
        e.preventDefault();
        var service_id = $(this).attr('service_id');
        var order_id = $(this).attr('order_id');
        $.post(site_url + '/customer-order-item-wise-details', {"_token": $('.albela').val(), service_id : service_id,
            order_id : order_id}, function (data) {
            $('.customer_order_preview').find('#invoice').html(data)
            $('.customer_order_preview').modal();//now its working
        }, 'html')
    });
});

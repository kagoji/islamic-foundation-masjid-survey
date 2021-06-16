$(function () {
    var site_url = $('.site_url').val();
    $(".orderHistoryTbl").on('click', '.sendPartnerMessage', function () {
        var partner_name = $(this).attr('partner_name');
        var partner_logo = $(this).attr('partner_logo');
        var order_id = $(this).attr('order_id');
        var partner_id = $(this).attr('id');
        var service_id = $(this).attr('service_id');
        var customer_id = $('#qnimate').find('.chat_customer_id').val();
        $('#qnimate').find('.chat_service_id').val(service_id)
        $('#qnimate').find('.chat_partner_id').val(partner_id)
        $('#qnimate').find('.chat_order_id').val(order_id)
        $('#qnimate').find('.sender_image').attr('src', site_url+'/service_images/partner_images/'+partner_logo)
        $('#qnimate').find('.chat_partner_name').html(partner_name)
        $.post(site_url + '/customer/chat-history',
            {"_token": $('.albela').val(), service_id : service_id,
                partner_id: partner_id, order_id : order_id, customer_id : customer_id},
                function (data) {
                    var html_chat = '';
                    if(data.length > 0){
                        $.each(data, function (i,j) {
                            html_chat += '<div class="direct-chat-messages">'+
                                '<div class="direct-chat-msg doted-border">'+
                                '<div class="direct-chat-info clearfix">'+
                                '<span class="direct-chat-name pull-left">'+ (j.sent_from == 'partner' ?partner_name  : 'Me')+'</span>'+
                                '</div>'+
                                (j.sent_from == 'partner' ? '<img alt="message user image" src="' + site_url+'/service_images/partner_images/'+partner_logo +'" class="direct-chat-img">' : '')+
                                '<div class="direct-chat-text '+ (j.sent_from =='customer' ? 'customer_chat' : '') +'">'+
                                j.messages +
                                ' </div>'+
                                '<div class="direct-chat-info clearfix">'+
                                '<span class="direct-chat-timestamp pull-right">'+ j.created_at +'</span>'+
                                '</div>'+
                                '<div class="direct-chat-info clearfix"></div>'+
                                '</div>'+
                                '</div>';
                        })
                    }
                    $('#qnimate').find('.popup-messages').html(html_chat);
                    $('#qnimate').addClass('popup-box-on');
                    $('#qnimate').find(".popup-messages").animate({ scrollTop: $(".popup-messages")[0].scrollHeight}, 1000);
                }, 'json')
    });

    $("#removeClass").click(function () {
        $('#qnimate').removeClass('popup-box-on');
    });

    $('#qnimate').find(".messageTextarea").keyup(function(e){
        e.preventDefault();
        if((e.keyCode || e.which) == 13) { //Enter keycode
            var order_id = $('#qnimate').find('.chat_order_id').val();
            var partner_id = $('#qnimate').find('.chat_partner_id').val();
            var service_id = $('#qnimate').find('.chat_service_id').val();
            var customer_id = $('#qnimate').find('.chat_customer_id').val();
            var This = $(this);
            var messages = $(this).val();
            This.val('');
            if(messages.length > 0){
                var html_chat = '';
                $.post(site_url + '/customer/send-message',
                    {"_token": $('.albela').val(), service_id : service_id,
                        partner_id: partner_id, order_id : order_id, customer_id : customer_id,
                        messages : messages, sent_from : 'customer', seen:0},function (data) {
                        if(data.messages.length > 0){
                            html_chat += '<div class="direct-chat-messages">'+
                                '<div class="direct-chat-msg doted-border">'+
                                '<div class="direct-chat-info clearfix">'+
                                '<span class="direct-chat-name pull-left">'+ 'Me' +'</span>'+
                                '</div>'+
                                '<div class="direct-chat-text customer_chat">'+
                                data.messages +
                                ' </div>'+
                                '<div class="direct-chat-info clearfix">'+
                                '<span class="direct-chat-timestamp pull-right">'+ data.created_at +'</span>'+
                                '</div>'+
                                '<div class="direct-chat-info clearfix"></div>'+
                                '</div>'+
                                '</div>';
                        }
                        $('#qnimate').find('.popup-messages').append(html_chat);
                        $('#qnimate').addClass('popup-box-on');
                        $('#qnimate').find(".popup-messages").animate({ scrollTop: $(".popup-messages")[0].scrollHeight}, 1000);
                    }, 'json');
            } else {
                // $.notify('Please write your message first.')
            }
        }
    });

})

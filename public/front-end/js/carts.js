$(function () {
    var site_url = $('.site_url').val();
   $('.cart_details').on('click', function (e) {
        e.preventDefault();
        window.location.href = site_url + '/cart-details';
        // $.get(site_url + '/cart-details', function (data) {
        //
        // })
   })

    $('.removeCartItem').on('click', function (e) {
        e.preventDefault();
        var This = $(this);
        var selected_item_id = $(this).parents('.removeCartDiv').find('.cart_item_id').val();
        $.post(site_url + '/cancel-cart-data', {"_token": $('.albela').val(), selected_item_id : selected_item_id}, function (data) {
            if(data.status = 'success'){
                $('#lblCartCount').html(data.total_item);
                This.parents('.basket-product').remove();
            }
        }, 'json')
    })
})

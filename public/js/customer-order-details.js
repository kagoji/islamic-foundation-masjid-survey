var acc = document.getElementsByClassName("accordion");
var i;

for (i = 0; i < acc.length; i++) {
    acc[i].addEventListener("click", function() {
        this.classList.toggle("active-accordion");
        var panel = this.nextElementSibling;
        if (panel.style.maxHeight) {
            panel.style.maxHeight = null;
        } else {
            panel.style.maxHeight = panel.scrollHeight + "px";
        }
    });
}

$(function(){
    var site_url = $('.site_url').val();
    $('.orderCustomerTbl').on('click', '.previwOrderDtlsBtn', function (e){
        order_id = $(this).attr('id');
        customer_id = $(this).attr('customer_id');
        window.open(site_url+'/admin/service/customer/' + customer_id + '/order-history/' + order_id, '_blank');
    });
})

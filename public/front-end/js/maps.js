
function initAutocomplete() {
    var map;
    map = new google.maps.Map(document.getElementById('map'), {
        center: {lat: -33.8688, lng: 151.2195},
        zoom: 13,
        disableDefaultUI: true,
        // mapTypeId: 'roadmap'
    });

    // Create the search box and link it to the UI element.
    var input = document.getElementById('pac-input');
    var button_ = document.getElementById('save_map');
    var map_details = document.getElementById('map_details');
    var searchBox = new google.maps.places.SearchBox(input);
    map.controls[google.maps.ControlPosition.TOP_LEFT].push(map_details);

    if (navigator.geolocation && $('.customer_location').find('.location_input').length == 0) {
        var pos;
        var geocoder = new google.maps.Geocoder;
        var marker;
        marker = new google.maps.Marker({
            // draggable:true
        });
        navigator.geolocation.getCurrentPosition(function (position) {
            console.log(position)
            // pos = {
            //     lat: position.coords.latitude,
            //     lng: position.coords.longitude
            // };
           var lat  = parseFloat(position.coords.latitude).toFixed(8);
           var lon  = parseFloat(position.coords.longitude).toFixed(8);
            pos = new google.maps.LatLng(lat, lon);
            geocoder.geocode({'location': pos}, function(results, status) {
                console.log(results)
                var my_place = results[0].formatted_address;
                map.setCenter(pos);
                marker.setPosition(pos);
                marker.setMap(map);
                $('#pac-input').val(my_place)
            });
        });
    }

    // Bias the SearchBox results towards current map's viewport.
    map.addListener('bounds_changed', function() {
        searchBox.setBounds(map.getBounds());
    });
    var markers = [];
    // Listen for the event fired when the user selects a prediction and retrieve
    // more details for that place.
    searchBox.addListener('places_changed', function() {
        // console.log(searchBox)
        var places = searchBox.getPlaces();
        if (places.length == 0) {
            return;
        }

        // Clear out the old markers.
        markers.forEach(function(marker) {
            marker.setMap(null);
        });
        markers = [];

        // For each place, get the icon, name and location.
        var bounds = new google.maps.LatLngBounds();
        places.forEach(function(place) {
            // console.log(place)
            if (!place.geometry) {
                console.log("Returned place contains no geometry");
                return;
            }
            var icon = {
                url: place.icon,
                size: new google.maps.Size(71, 71),
                origin: new google.maps.Point(0, 0),
                anchor: new google.maps.Point(17, 34),
                scaledSize: new google.maps.Size(30, 30)
            };

            // Create a marker for each place.
            markers.push(new google.maps.Marker({
                map: map,
                icon: icon,
                title: place.name,
                position: place.geometry.location,
                draggable:true
            }));

            if (place.geometry.viewport) {
                // Only geocodes have viewport.
                bounds.union(place.geometry.viewport);
            } else {
                bounds.extend(place.geometry.location);
            }
        });
        map.fitBounds(bounds);
    });
}

$(function () {
    if($('#map').length > 0 && ($('.is_add_to_cart').length == 0 || $('.is_add_to_cart').val() == 2)){
        // initAutocomplete();
        $('.mapModal').modal({
            backdrop: 'static',
            keyboard: false
        });
    }

    $('.customer_location').on('click', '.location_name', function (e) {
        e.preventDefault();
        if($('.customer_location').find('.location_input').length > 0){
        //     // initAutocomplete();
            $('.mapModal').find('#pac-input').val($('.customer_location').find('.location_input').val());
        }
        $('.mapModal').modal({
            backdrop: 'static',
            keyboard: false
        });
    });


    var site_url = $('.site_url').val();

    $('#map').on('click', '#save_map',function (e) {
        e.preventDefault();
        var selected_item_id = $('#selected_item_id').val();
        var selected_location = $('#pac-input').val();
        if(selected_location.length > 0){
            $.post(site_url + '/store-cart-data', {"_token": $('.albela').val(), selected_id : selected_item_id, selected_location : $('#pac-input').val()}, function (data) {
                $('.location_name').html(selected_location)
                $('.mapModal').modal('hide');
            }, 'json')
        }

    })

    $('.nextDate').on('click', function (e) {
        e.preventDefault();
        window.location.href = site_url + '/order-calender'
    })

    $('.customer_date').on('click', '.service_date_time',function (e) {
        e.preventDefault();
        window.location.href = site_url + '/order-calender'
    })


    $('.add_to_cart_btn').on('click', function (e) {
        e.preventDefault();
        var is_add_to_cart = $('.is_add_to_cart').val();
        var service_item_id = $('.service_item_id').val();
        if(is_add_to_cart){
            $.post(site_url + '/store-cart-data', {"_token": $('.albela').val(), is_add_to_cart : is_add_to_cart, service_item_id :  service_item_id}, function (data) {
                if(data.status = 'success'){
                    $('#lblCartCount').html(data.total_item)
                    window.location.href = site_url;
                }
            }, 'json')
        }
    })

    $('.cancelBtn').on('click', function (e) {
        e.preventDefault();
        var selected_item_id = $('#selected_item_id').val();
        $.post(site_url + '/cancel-cart-data', {"_token": $('.albela').val(), selected_item_id : selected_item_id}, function (data) {
            if(data.status = 'success'){
                $('#lblCartCount').html(data.total_item)
                window.location.href = site_url;
            }
        }, 'json')
    })

})


$(function(){
    $.fn.editable.defaults.mode = 'inline';
    $('.addPartnerServiceItemForm .service_pricing_description').summernote();
    $('.addServiceItemForm .service_pricing_description').summernote();
    $('.addServiceItemForm .service_pricing_description_est').summernote();
    $('.addServiceItemForm .service_pricing_description_rus').summernote();
    $('.editPartnerServiceItemForm .service_pricing_description').summernote();
    $('.editServiceItemForm .service_pricing_description').summernote();
    $('.editServiceItemForm .service_pricing_description_est').summernote();
    $('.editServiceItemForm .service_pricing_description_rus').summernote();
    $('.addServiceItemForm .input-images').imageUploader({
        imagesInputName: 'images-0',
        extensions: ['.jpg', '.jpeg', '.png', '.gif', '.svg'],
        mimes: ['image/jpeg', 'image/png', 'image/gif', 'image/svg+xml'],
    });

    $('.addPartnerServiceItemForm .input-images').imageUploader({
        imagesInputName: 'images-0',
        extensions: ['.jpg', '.jpeg', '.png', '.gif', '.svg'],
        mimes: ['image/jpeg', 'image/png', 'image/gif', 'image/svg+xml'],
    });
    // $('.input-images').imageUploader();


    function updateAmount(){
        $('.addServiceModal').on('input', '.base_price', function(){
            var base_price = $(this).val();
            $('.addServiceModal').find('.amount').val(base_price);
        })
    }
    $('.addServiceItemForm').find('.service_pricing_unit_cost_amount').on('keypress keyup blur', function(event){
        $(this).val($(this).val().replace(/[^0-9\.]/g,''));
        if ((event.which != 46 || $(this).val().indexOf('.') != -1) && (event.which < 48 || event.which > 57)) {
            event.preventDefault();
        }
    });

    var site_url = $('.site_url').val();
    var site_prefix = $('.site_prefix').val();

    //modal reset for static html it will be replaced lately by the dynamic content load
    $(".addServiceModal").on("hidden.bs.modal", function(){
        $(this).find('form')[0].reset();
    });

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    //load modal
    $(".createService").click(function(e){
        e.preventDefault();
        if($('.service_partner_id').length > 0){
            partner_id = $('.service_partner_id').val();
            window.location.href = site_url+site_prefix+'/service/partner/create-service-item/' + partner_id;
        } else {
            window.location.href = site_url+site_prefix+'/create-service-item';
        }
    });

    //load partner wise service html
    $('.createPartnerService').on('click', function (e) {
        e.preventDefault();
        window.location.href = site_url+'/partner/service-create';
    });

    //service catalogue create
    $('.createServiceCatalogue').on('click', function (e) {
        e.preventDefault();
        $('.addServiceCatalogueModal').find('form')[0].reset();
        $('.addServiceCatalogueModal').find('.service_id').val('')
        $('.addServiceCatalogueModal').modal();
    })

    //add more products
    var countServiceAddedDiv = 0;
    $('.servicePanel').on('click', '.addMoreProductsBtn',function (e) {
        e.preventDefault();
        e.stopPropagation();
        countServiceAddedDiv++;
        var addProductPanelClone = $('.addProductPanelClone').find('.addMoreProductsPanel').clone();
        $(addProductPanelClone).find('.service_pricing_description').summernote();
        $(addProductPanelClone).find('.service_pricing_description_est').summernote();
        $(addProductPanelClone).find('.service_pricing_description_rus').summernote();
        $(addProductPanelClone).find('.tab_eng').attr('href', '#en' + countServiceAddedDiv);
        $(addProductPanelClone).find('.tab_est').attr('href', '#est' + countServiceAddedDiv);
        $(addProductPanelClone).find('.tab_rs').attr('href', '#rs' + countServiceAddedDiv);
        $(addProductPanelClone).find('.tab_cont_eng').attr('id', 'en' + countServiceAddedDiv);
        $(addProductPanelClone).find('.tab_cont_est').attr('id', 'est' + countServiceAddedDiv);
        $(addProductPanelClone).find('.tab_cont_rs').attr('id', 'rs' + countServiceAddedDiv);
        $(addProductPanelClone).find('.service_frequency_id').attr('name', 'service_frequency_id['+ countServiceAddedDiv + '][]');
        $(addProductPanelClone).find('.input-images').imageUploader({
            id:countServiceAddedDiv,
            imagesInputName: 'images-' + countServiceAddedDiv
        });
        $('.addServiceItemForm').append(addProductPanelClone);
    });

    var countPartnerAddedDiv = 0;
    $('.addPartnerServiceItemForm').on('click', '.addMoreProductsBtn',function (e) {
        e.preventDefault();
        e.stopPropagation();
        countPartnerAddedDiv++;
        var addProductPanelClone = $('.addProductPanelClone').find('.addMoreProductsPanel').clone();
        $(addProductPanelClone).find('.service_pricing_description').summernote();
        $(addProductPanelClone).find('.service_pricing_description_est').summernote();
        $(addProductPanelClone).find('.service_pricing_description_rus').summernote();
        $(addProductPanelClone).find('.service_frequency_id').attr('name', 'service_frequency_id['+ countPartnerAddedDiv + '][]');
        $(addProductPanelClone).find('.input-images').imageUploader({
            id:countPartnerAddedDiv,
            imagesInputName: 'images-' + countPartnerAddedDiv
        });
        $('.addPartnerServiceItemForm').append(addProductPanelClone);
    });


    //remove service form.eq(i)
    $('.servicePanel').on('click', '.removeProducts',function (e) {
        e.preventDefault();
        e.stopPropagation();
        countServiceAddedDiv--;
        console.log(countServiceAddedDiv);
        $(this).parents('.addMoreProductsPanel').remove();
        for(i=0;i<=countServiceAddedDiv;i++){
            $('.addServiceItemForm').find('.input-images').eq(i).find('input:file').attr('name', 'images-'+i+'[]');
        }
    });

    //remove service form
    $('.addPartnerServiceItemForm').on('click', '.removeProducts',function (e) {
        e.preventDefault();
        e.stopPropagation();
        countPartnerAddedDiv--;
        $(this).parents('.addMoreProductsPanel').remove();
        for(i=0;i<=countPartnerAddedDiv;i++){
            $('.addPartnerServiceItemForm').find('.input-images').eq(i).find('input:file').attr('name', 'images-'+i+'[]');
        }
    });

    //add new service
    $('.addServiceItemForm').on('change', '.service_pricing_catalogue_id', function (e) {
        e.preventDefault();
        if($(this).val() == 'addNewService'){
            $(".addServiceModal").find('form')[0].reset();
            $(".addServiceModal").find('.service_id').val('')
            $(".addServiceModal").modal();
        }
    });

    //save Service catalogue
    $('.saveServiceCatalogueBtn').on('click', function(e){
        e.preventDefault();
        var formData = new FormData($('.addServiceCatalogueForm') [0] );
        $.ajax({
            url: site_url+'/admin/save-service',
            type: 'POST',
            data: formData,
            async: false,
            cache: false,
            contentType: false,
            processData: false,
            dataType: "json",
            success: function (data) {
                if(data.status == 'success'){
                    $.notify(data.msg, "success");
                    window.location.href = site_url + site_prefix+'/services-catalogue';
                } else {
                    $.notify(data.msg, "error");
                }
            },
            error: function (data) {
                // $.notify(data.msg, "error");
            }
        });
    });

    //edit service catalogue
    $('.serviceCatalogueTbl').on('click', '.editServiceCatalogueBtn', function (e) {
        e.preventDefault();
        $('.editServiceCatalogueModal').find('form')[0].reset();
        $('.editServiceCatalogueModal').find('.service_id').val('')

        var service_catalogue_id = $(this).attr('id');
        $.get(site_url+site_prefix+'/services-catalogue-edit/' + service_catalogue_id, function (data) {
            if(data.status == 'success'){
                $('.editServiceCatalogueModal').find('.service_id').val(data.data[0].id);
                $('.editServiceCatalogueModal').find('.services_categories_id').val(data.data[0].services_categories_id);
                $('.editServiceCatalogueModal').find('#status').val(data.data[0].status);
                $('.editServiceCatalogueModal').find('.service_name').val(data.data[0].service_name);
                $('.editServiceCatalogueModal').find('.description').val(data.data[0].service_description);
                if(data.image != null){
                    $('.editServiceCatalogueModal').find('.fileupload-preview').html('<img src="' + site_url+ '/service_images/catalogue_images/'+ data.image.image_name + '">');
                    $('.editServiceCatalogueModal').find('.service_catalogue_image_id').val(data.image.id);;
                }
                $('.editServiceCatalogueModal').modal();
            }
        }, 'json')

    });

    $('.updateServiceCatalogueBtn').on('click', function(e){
        e.preventDefault();
        var formData = new FormData($('.editServiceCatalogueForm') [0] );
        $.ajax({
            url: site_url+site_prefix+'/save-service',
            type: 'POST',
            data: formData,
            async: false,
            cache: false,
            contentType: false,
            processData: false,
            dataType: "json",
            success: function (data) {
                if(data.status == 'success'){
                    $.notify(data.msg, "success");
                    window.location.href = site_url + site_prefix+'/services-catalogue';
                } else {
                    $.notify(data.msg, "error");
                }
            },
            error: function (data) {
                // $.notify(data.msg, "error");
            }
        });
    });

    //save service and populate the option
    $('.saveServiceBtn').on('click', function(e){
        e.preventDefault();
        $.post(site_url+site_prefix+'/save-service', $('.addServiceForm').serialize(), function(data){
            if(data.status == 'success'){
                $('.service_pricing_catalogue_id').select2("destroy");
                $('.service_pricing_catalogue_id').append('<option value="'+ data.service_id +'" selected>'+ data.service_name +'</option>');
                $.notify(data.msg, "success");
            } else {
                $.notify(data.msg, "error");
            }
        }, 'json');
    });

    function multipleValueStatus(){
        var multipleSlectVld = 0;
        if($(".service_pricing_category_id").select2('data').length == 0){
            multipleSlectVld = 1;
        } else{
            multipleSlectVld = 0;
        }

        if(multipleSlectVld == 1){
            $(".service_pricing_category_id").parents('.form-group').find('.errorMsg').removeClass('hide');
        } else{
            $(".service_pricing_category_id").parents('.form-group').find('.errorMsg').addClass('hide');
        }
        return multipleSlectVld;
    }

    $('.addServiceItemForm').on('keyup change paste', '.service_pricing_description', function () {
        textareaValidation();
    });

    function textareaValidation() {
        var texareaiDationField = 0;
        $('.addServiceItemForm').find('.service_pricing_description').each(function (i) {
            if($('.addServiceItemForm').find('.service_pricing_description').eq(i).val() == ''){
                texareaiDationField = 1;
                return false;
            } else {
                texareaiDationField =0;
            }
        });

        $('.addServiceItemForm').find('.service_pricing_description').each(function (i) {
            if($('.addServiceItemForm').find('.service_pricing_description').eq(i).val() == ''){
                $('.note-codable').eq(i).parents('.form-group').find('.errorMsg').removeClass('hide');
            } else {
                $('.note-codable').eq(i).parents('.form-group').find('.errorMsg').addClass('hide');
            }
        });

        return texareaiDationField;
    }

//form validation function
    function addFormValidation(){
        var inputiDationField = 0;
        var selectiDationField = 0;
        var valiDationField = 0;
        $('.addServiceItemForm input').each(function (i) {
            if($('input').eq(i).attr('class') != undefined){
                if(($('input').eq(i).attr('class') != 'select2-input' &&
                    $('input').eq(i).attr('class') != 'select2-focusser select2-offscreen') &&
                    $('input').eq(i).attr('class').indexOf("note") == -1
                ){
                    if($('input').eq(i).attr('class') != 'service_pricing_catalogue_id'
                        &&
                        $('input').eq(i).attr('class') != 'form-control service_pricing_title_est'
                        &&
                        $('input').eq(i).attr('class') != 'form-control service_pricing_title_rus'){

                        if ($('input').eq(i).val() == '') {
                            console.log($('input').eq(i).attr('class'))
                            inputiDationField = 1;
                            return false;
                        } else {
                            inputiDationField = 0;
                        }
                    }
                }
            }

        });

        $('.addServiceItemForm input').each(function (i) {
            // console.log($('input').eq(i).attr('class').indexOf("note"));
            if($('input').eq(i).attr('class') != undefined){
                if(($('input').eq(i).attr('class') != 'select2-input' &&
                    $('input').eq(i).attr('class') != 'select2-focusser select2-offscreen') &&
                    $('input').eq(i).attr('class').indexOf("note") == -1
                ){
                    if($('input').eq(i).attr('class') != 'service_pricing_catalogue_id' ||
                        $('input').eq(i).attr('class') != 'form-control service_pricing_title_est'
                        ||
                        $('input').eq(i).attr('class') != 'form-control service_pricing_title_rus'){
                        if($('input').eq(i).val() == ''){
                            $('input').eq(i).parents('.form-group').find('.errorMsg').removeClass('hide');
                        } else {
                            $('input').eq(i).parents('.form-group').find('.errorMsg').addClass('hide');
                        }
                    }
                }
            }
        });

        $('.addServiceItemForm select').each(function (i) {
            // if($('select').eq(i).attr('class') != 'form-control service_pricing_category_id search-select select2-offscreen'){
            if($('select').eq(i).val() == ''){
                selectiDationField = 1;
                return false;
            } else {
                selectiDationField =0;
            }
        });

        $('.addServiceItemForm select').each(function (i) {
            if($('select').eq(i).attr('class') != 'form-control service_pricing_category_id search-select select2-offscreen'){
                if($('select').eq(i).val() == ''){
                    $('select').eq(i).parents('.form-group').find('.errorMsg').removeClass('hide');
                } else {
                    $('select').eq(i).parents('.form-group').find('.errorMsg').addClass('hide');
                }
            } else {
                multipleValueStatus();
            }
        });



        // console.log(texareaiDationField + ' //' + selectiDationField + ' //' + inputiDationField);
        if(selectiDationField == 0 && inputiDationField == 0){
            valiDationField = 0;
        } else {
            valiDationField = 1;
        }
        return valiDationField;
    }
    $('.addServiceItemForm').on('keyup change paste', 'input, select, textarea', function(e){
        addFormValidation();
        textareaValidation();
    });

    //save service item
    $('.saveServiceItem').on('click',function (e) {
        e.preventDefault();
        var multiple_select = multipleValueStatus();
        var textAreaVal =  textareaValidation();
         var form_status = addFormValidation();
         // console.log(multiple_select + ', ' + textAreaVal + ', ' + form_status)
        if(form_status == 0 && multiple_select == 0 && textAreaVal == 0){
            // $(this).attr('disabled','disabled');
            var formData = new FormData($('.addServiceItemForm') [0] );
            $.ajax({
                url: site_url+site_prefix+'/save-service-item',
                type: 'POST',
                data: formData,
                async: false,
                cache: false,
                contentType: false,
                processData: false,
                dataType: "json",
                success: function (data) {
                    if(data.status == 'success'){
                        $.notify(data.msg, "success");
                        window.location.href = site_url+ data.url;
                    } else {
                        $.notify(data.msg, "error");
                    }
                },
                error: function (data) {
                    // $.notify(data.msg, "error");
                }
            });
        }

    });

    //save service item for every partner
    $('.savePartnerServiceItem').on('click', function(e){
        e.preventDefault();
        var formData = new FormData($('.addPartnerServiceItemForm') [0] );
        $.ajax({
            url: site_url+site_prefix+'/save-service-item',
            type: 'POST',
            data: formData,
            async: false,
            cache: false,
            contentType: false,
            processData: false,
            dataType: "json",
            success: function (data) {
                if(data.status == 'success'){
                    $.notify(data.msg, "success");
                    window.location.href = site_url+ data.url;
                } else {
                    $.notify(data.msg, "error");
                }
            },
            error: function (data) {
                // $.notify(data.msg, "error");
            }
        });
        // $.post(site_url+'/partner/save-service-item', $('.addPartnerServiceItemForm').serialize(), function(data){
        //     if(data.status == 'success'){
        //         window.location.href = site_url+ data.url;
        //     }
        //     $.notify(data.msg, data.status);
        // }, 'json');
    });

    //update service form
    $('.updateServiceItem').on('click',function (e) {
        e.preventDefault();
        var formData = new FormData($('.editServiceItemForm') [0] );
        $.ajax({
            url: site_url+site_prefix+'/update-service',
            type: 'POST',
            data: formData,
            async: false,
            cache: false,
            contentType: false,
            processData: false,
            dataType: "json",
            success: function (data) {
                if(data.status == 'success'){
                    $.notify(data.msg, "success");
                    if(data.url){
                        window.location.href = site_url+data.url;
                    }
                } else {
                    $.notify(data.msg, "error");
                }
            },
            error: function (data) {
                // $.notify(data.msg, "error");
            }
        });
        // $.post(site_url+'/admin/update-service', $('.editServiceItemForm').serialize(), function (data) {
        //     if(data.status == 'success'){
        //         window.location.href = site_url+'/admin/services';
        //     }
        //     $.notify(data.msg, data.status);
        // }, 'json');

    });

    //partner update service
    $('.updatePartnerServiceItem').on('click',function (e) {
        e.preventDefault();
        var formData = new FormData($('.editPartnerServiceItemForm') [0] );
        $.ajax({
            url: site_url+site_prefix+'/update-service',
            type: 'POST',
            data: formData,
            async: false,
            cache: false,
            contentType: false,
            processData: false,
            dataType: "json",
            success: function (data) {
                if(data.status == 'success'){
                    $.notify(data.msg, "success");
                    window.location.href = site_url+site_prefix+'/services';
                } else {
                    $.notify(data.msg, "error");
                }
            },
            error: function (data) {
                // $.notify(data.msg, "error");
            }
        });
        // $.post(site_url+'/partner/update-service', $('.editPartnerServiceItemForm').serialize(), function (data) {
        //     if(data.status == 'success'){
        //         window.location.href = site_url+'/partner/services';
        //     }
        //     $.notify(data.msg, data.status);
        // }, 'json');

    })

    //service autocomplete
    $(".addServiceItemForm").on('focus', '.service_pricing_name', function (event) {
        var This = $(this)
        $.get(site_url+site_prefix+'/service-auto-suggestion', function(data){
            This.autocomplete({
                source: function(req, response) {
                    var re = $.ui.autocomplete.escapeRegex(req.term);
                    var matcher = new RegExp( "^" + re, "i" );
                    response($.grep( data, function(item){
                        return matcher.test(item.value); }) );
                },
                select: function( event, ui ) {
                    console.log(event);
                    This.parents('.serviceDiv').find('.service_pricing_catalogue_id').val( ui.item.id )
                    $(this).trigger('change');
                },
                change: function (event, ui) {
                    console.log(event);
                    if (ui.item === null) {
                        This.parents('.serviceDiv').find('.service_pricing_catalogue_id').val('');
                    }
                }
            });
        }, 'json');
    });

    $(".editServiceItemForm").on('focus', '.service_pricing_name', function (event) {
        var This = $(this)
        $.get(site_url+site_prefix+'/service-auto-suggestion', function(data){
            This.autocomplete({
                source: function(req, response) {
                    var re = $.ui.autocomplete.escapeRegex(req.term);
                    var matcher = new RegExp( "^" + re, "i" );
                    response($.grep( data, function(item){
                        return matcher.test(item.value); }) );
                },
                select: function( event, ui ) {
                    console.log(event);
                    This.parents('.serviceDiv').find('.service_pricing_catalogue_id').val( ui.item.id )
                    $(this).trigger('change');
                },
                change: function (event, ui) {
                    console.log(event);
                    if (ui.item === null) {
                        This.parents('.serviceDiv').find('.service_pricing_catalogue_id').val('');
                    }
                }
            });
        }, 'json');
    });


    //data table ajax load
    var partner_id = 0
    if($('.service_partner_id').length > 0){
        partner_id = $('.service_partner_id').val();
    }
    var serviceListTable = $('.serviceTbl').DataTable({
        "processing": false,
        "serverSide": true,
        "ordering": false,
        "ajax": {
            "url": site_url+site_prefix+"/service-list",
            "dataType": "json",
            "type": "POST",
            "data":{ _token: $('#token').val(), 'partner_id' : partner_id}
        },
        "aoColumns": [
            { mData: 'sl'},
            { mData: 'title'},
            // { mData: 'service_name' },
            { mData: 'category_name'},
            // { mData: 'currency'},
            { mData: 'amount'},
            { mData: 'status'},
            { mData: 'action'},
        ]
    });

    $('.serviceSearchBtn').on('click', function (e){
        e.preventDefault();
        serviceListTable.ajax.url(site_url+site_prefix+'/service-list?'+$('.serviceSearchForm').serialize()).load();
    })


    $('.partnerServiceListTbl').DataTable({
        "processing": false,
        "serverSide": true,
        "ordering": false,
        "ajax": {
            "url": site_url+site_prefix+"/service-list",
            "dataType": "json",
            "type": "POST",
            "data":{ _token: $('#token').val()}
        },
        "aoColumns": [
            { mData: 'sl'},
            { mData: 'title'},
            { mData: 'service_name' },
            { mData: 'category_name'},
            // { mData: 'currency'},
            { mData: 'amount'},
            { mData: 'status'},
            { mData: 'action'},
        ]
    });




    //service catalogue list
    $('.serviceCatalogueTbl').DataTable({
        "processing": false,
        "serverSide": true,
        "ordering": false,
        "ajax": {
            "url": site_url+site_prefix+"/service-catalogue-list",
            "dataType": "json",
            "type": "POST",
            "data":{ _token: $('#token').val()}
        },
        "aoColumns": [
            { mData: 'sl'},
            { mData: 'service_name' },
            { mData: 'category' },
            { mData: 'status' },
            { mData: 'service_description' },
            { mData: 'action' },
        ],
        columnDefs: [{
            targets: 3,
            className: 'statusEditorTd'
        }]
    });


    $('.serviceTbl').on('click', '.deltServiceBtn', function (e) {
        e.preventDefault();
        var id = $(this).attr('id');
        bootbox.dialog({
            message: "Are you sure you want to delete this Service?",
            title: "<i class='glyphicon glyphicon-trash'></i> Delete !",
            buttons: {
                success: {
                    label: "No",
                    className: "btn-success btn-squared",
                    callback: function() {
                        $('.bootbox').modal('hide');
                    }
                },
                danger: {
                    label: "Delete!",
                    className: "btn-danger btn-squared",
                    callback: function() {
                        $.ajax({
                            type: 'GET',
                            url: site_url+site_prefix+'/delete/'+id,
                        }).done(function(response){
                            $('.serviceTbl').DataTable().ajax.reload();
                            $.notify('Successfully deleted', "error");
                        }).fail(function(response){
                            bootbox.alert(response);
                        })
                    }
                }
            }
        });
    });

    //delete partner service
    $('.partnerServiceListTbl').on('click', '.deltServiceBtn', function (e) {
        e.preventDefault();
        var id = $(this).attr('id');
        bootbox.dialog({
            message: "Are you sure you want to delete this Service?",
            title: "<i class='glyphicon glyphicon-trash'></i> Delete !",
            buttons: {
                success: {
                    label: "No",
                    className: "btn-success btn-squared",
                    callback: function() {
                        $('.bootbox').modal('hide');
                    }
                },
                danger: {
                    label: "Delete!",
                    className: "btn-danger btn-squared",
                    callback: function() {
                        $.ajax({
                            type: 'GET',
                            url: site_url+site_prefix+'/delete/'+id,
                        }).done(function(response){
                            $('.partnerServiceListTbl').DataTable().ajax.reload();
                            $.notify('Successfully deleted', "error");
                        }).fail(function(response){
                            bootbox.alert(response);
                        })
                    }
                }
            }
        });
    });

    //delete partner service
    $('.serviceCatalogueTbl ').on('click', '.deltCatalogueServiceBtn', function (e) {
        e.preventDefault();
        var id = $(this).attr('id');
        bootbox.dialog({
            message: "Are you sure you want to delete this Service Catalogue?",
            title: "<i class='glyphicon glyphicon-trash'></i> Delete !",
            buttons: {
                success: {
                    label: "No",
                    className: "btn-success btn-squared",
                    callback: function() {
                        $('.bootbox').modal('hide');
                    }
                },
                danger: {
                    label: "Delete!",
                    className: "btn-danger btn-squared",
                    callback: function() {
                        $.ajax({
                            type: 'GET',
                            url: site_url+site_prefix+'/catalogue-delete/'+id,
                        }).done(function(response){
                            $('.serviceCatalogueTbl').DataTable().ajax.reload();
                            $.notify('Successfully deleted', "error");
                        }).fail(function(response){
                            bootbox.alert(response);
                        })
                    }
                }
            }
        });
    });


    //view individual service
    $('.serviceTbl').on('click', '.viewDtlServiceBtn', function (e) {
        var service_item_id = $(this).attr('id');
        $.get(site_url+site_prefix+'/view-service-item/'+ service_item_id, function (data) {
            console.log(data)
            if(data.status == 'success'){
                $(".viewServiceModal").find('.modal-title').empty().append(data.data.service_pricing_title + ' Details');
                $(".viewServiceModal").find('.service_desc').empty().append(data.data.service_pricing_description);
                $(".viewServiceModal").find('.service_category').empty().append(data.data.category_name);
                $(".viewServiceModal").find('.service_name').empty().append(data.data.service_name);
                $(".viewServiceModal").find('.service_price').empty().append(data.data.service_pricing_unit_cost_amount + ' ' + data.data.service_pricing_currency_unit);
                $(".viewServiceModal").find('.attr_list').remove()
                var html_data = '';
                $(data.images).each(function(i,j){
                    html_data += '<div class="col-xs-3"><img src="' + site_url+ '/service_images/service_item_images/'+ j.image_name + '" alt="Snow" style="width:100%"></div>';
                });
                $(".viewServiceModal").find('.images_ser').empty().append(html_data);

                $(".viewServiceModal").modal();
            } else{
                $.notify(data.msg, data.status);
            }
        }, 'json')

    });

    //view partner service details
    //view individual service
    $('.partnerServiceListTbl').on('click', '.viewDtlServiceBtn', function (e) {
        var service_item_id = $(this).attr('id');
        $.get(site_url+site_prefix+'/view-service-item/'+ service_item_id, function (data) {
            if(data.status == 'success'){
                $(".viewServiceModal").find('.modal-title').empty().append(data.data.service_pricing_title + ' Details');
                $(".viewServiceModal").find('.service_desc').empty().append(data.data.service_pricing_description);
                $(".viewServiceModal").find('.service_category').empty().append(data.data.category_name);
                $(".viewServiceModal").find('.service_name').empty().append(data.data.service_name);
                $(".viewServiceModal").find('.service_price').empty().append(data.data.service_pricing_unit_cost_amount + ' ' + data.data.service_pricing_currency_unit);
                $(".viewServiceModal").find('.attr_list').empty()
                if(data.data.dtl){
                    var ul_html = '';
                    $(data.data.dtl).each(function (i, j) {
                        $.each(j, function (k,l) {
                            ul_html += '<li class="list-group-item list-group-item-info">'+ k + '</li><ul class="list-group">'
                            $.each(l, function (m, n) {
                                ul_html += '<li class="list-group-item">' + m;
                                $.each(n, function (o,p) {
                                    ul_html +=  ': ' + p + '</li>';
                                });
                            });
                            ul_html += '</ul>';
                        })
                    })
                    $(".viewServiceModal").find('.attr_list').append(ul_html);
                }

                var html_data = '';
                $(data.images).each(function(i,j){
                    html_data += '<div class="col-xs-3"><img src="' + site_url+ '/service_images/service_item_images/'+ j.image_name + '" alt="Snow" style="width:100%"></div>';
                });
                $(".viewServiceModal").find('.images_ser').empty().append(html_data);

                $(".viewServiceModal").modal();
            } else{
                $.notify(data.msg, data.status);
            }
        }, 'json')

    });

    $('#category_table thead tr').clone(true).appendTo( '#category_table thead' );
    $('#category_table thead tr:eq(1) th').each( function (i) {
        if(i == 5){
            return;
        }
        var width = '200px';
        if (i == 0){
            width = '50px'
        }
        var title = $(this).text();
        if(i == 4){
            $(this).html('<select style="width: '+ width +'">'
                + '<option value="active">active</option>'
                + '<option value="in active">In active</option>'
                + '</select>')
        } else {
            $(this).html( '<input type="text" placeholder="Search '+title+'" style="width: '+ width +'"/>' );
        }

        if(i == 4){
            $( 'select', this ).on( 'keyup change', function () {
                if ( category_ajax_table.column(i).search() !== this.value ) {
                    category_ajax_table
                        .column(i)
                        .search( this.value )
                        .draw();
                }
            } );
        } else {
            $( 'input', this ).on( 'keyup change', function () {
                if ( category_ajax_table.column(i).search() !== this.value ) {
                    category_ajax_table
                        .column(i)
                        .search( this.value )
                        .draw();
                }
            } );
        }


    });
    //data table ajax load
    var category_ajax_table = $('#category_table').DataTable({
        "orderCellsTop": true,
        "fixedHeader": true,
        "processing": true,
        "serverSide": false,
        "ajax": site_url+"/admin/ajax/category-list",
        "aoColumns": [
            { mData: 'sno'},
            { mData: 'category_name' },
            { mData: 'parent_category_name'},
            { mData: 'description'},
            { mData: 'status'},
            { mData: 'actions'},
        ],
        "ordering": false
    });

    $('.categorySearchBtn').on('click', function (e){
        e.preventDefault();
        category_ajax_table.ajax.url(site_url+'/admin/ajax/category-list?'+$('.categorySearchForm').serialize()).load();
    })



    $('.category_table').on('click', '.category-delete', function (e) {
        e.preventDefault();
        var del_id =  $(this).attr('id');
        var res = del_id.split("_");

        var data= {
            category_id: res[1],
        };
        bootbox.dialog({
            message: "Are you sure you want to delete category?",
            title: "<i class='glyphicon glyphicon-trash'></i> Delete !",
            buttons: {
                success: {
                    label: "No",
                    className: "btn-success btn-squared",
                    callback: function() {
                        $('.bootbox').modal('hide');
                    }
                },
                danger: {
                    label: "Delete!",
                    className: "btn-danger btn-squared",
                    callback: function() {
                        $.ajax({
                            type: 'POST',
                            url: site_url+'/admin/category/delete',
                            data: data,
                            dataType:'json'
                        }).done(function(response){
                            bootbox.alert(response,
                                function(){
                                    location.reload(true);
                                }
                            );
                        }).fail(function(response){
                            bootbox.alert(response.responseText,function(){
                                location.reload(true);
                            });

                        })
                    }
                }
            }
        });
    });

    //edit service
    $('.category_table').on('click', '.category-edit', function (e) {
        e.preventDefault();
        var category_id= $(this).attr('id');
        console.log(category_id);

        $.get(site_url+'/admin/category/edit/'+ category_id, function (data) {
            console.log(data.category);
            $(".categoryModal").find('#category_name_e').val(data.category.category_name);
            $(".categoryModal").find('#category_name_est').val(data.category.category_name_est);
            $(".categoryModal").find('#category_name_rus').val(data.category.category_name_rus);
            $(".categoryModal").find('#parent_id_e').html(data.select);
            $(".categoryModal").find('#status_e').html(data.select_status);
            $(".categoryModal").find('#license').val(data.category.license);
            if(data.category.enable_end_location == 1){
                $(".categoryModal").find('.enable_end_location').prop( "checked", true );
            } else {
                $(".categoryModal").find('.enable_end_location').prop( "checked", false );
            }


            $(".categoryModal").find('#description_e').val(data.category.description);
            $(".categoryModal").find('#description_est').val(data.category.description_est);
            $(".categoryModal").find('#description_rus').val(data.category.description_rus);
            $(".categoryModal").find('#category_id').val(data.category.id);
            if(data.image !== null) {
                $(".categoryModal").find('.category_image_id').val(data.image.id);
                $(".categoryModal").find('.fileupload-preview').html('<img src="' + data.image.image_name + '">');
            }

            $(".categoryModal").modal();
        }, 'json')
    });

    //edit service
    $('.category_table').on('click', '.category-view', function (e) {
        e.preventDefault();
        var _id =  $(this).attr('id');
        var res = _id.split("_");
        var category_id = res[1];

        $.get(site_url+'/admin/category/view/'+ category_id, function (data) {
            var image_url = site_url+"/service_images/category_images/"+data.category.cimage;
            $(".categoryViewModal").find("#image_v").attr('src', image_url);
            $(".categoryViewModal").find('#name_v').html(data.category.category_name);
            $(".categoryViewModal").find('#parent_v').html(data.category.parent_category_name);
            $(".categoryViewModal").find('#des_v').html(data.category.description);
            $(".categoryViewModal").find('#status_v').html(data.category.status);
            $(".categoryViewModal").modal();
        }, 'json')
    });

    //Roles data table on ajax
    $('#role_table').DataTable({
        "processing": true,
        "serverSide": false,
        "ajax": site_url+"/admin/ajax/role-list",
        "aoColumns": [
            { mData: 'sno'},
            { mData: 'name' },
            { mData: 'slug'},
            { mData: 'description'},
            { mData: 'actions'},
        ]
    });

    //edit service
    $('.role_table').on('click', '.edit-role', function (e) {
        e.preventDefault();
        var role_id= $(this).attr('id');
        $.get(site_url+'/admin/roles/edit/'+ role_id, function (data) {

            $(".roleModal").find('#role_name').val(data.role.name);
            $(".roleModal").find('#role_slug').val(data.role.slug);

            $(".roleModal").find('#role_description').val(data.role.description);
            $(".roleModal").find('#role_id').val(data.role.id);
            $(".roleModal").modal();
        }, 'json')
    });

    //Permissions data table on ajax
    $('#permission_table').DataTable({
        "processing": true,
        "serverSide": false,
        "ajax": site_url+"/admin/ajax/permission-list",
        "aoColumns": [
            { mData: 'sno'},
            { mData: 'name' },
            { mData: 'slug'},
            { mData: 'description'},
            { mData: 'actions'},
        ]
    });

    //edit role
    $('.permission_table').on('click', '.edit-permission', function (e) {
        e.preventDefault();
        var role_id= $(this).attr('id');

        $.get(site_url+'/admin/permissions/edit/'+ role_id, function (data) {

            $(".permission-modal").find('#permission_name').val(data.permission.name);
            $(".permission-modal").find('#permission_slug').val(data.permission.slug);

            $(".permission-modal").find('#permission_description').val(data.permission.description);
            $(".permission-modal").find('#permission_id').val(data.permission.id);
            $(".permission-modal").modal();
        }, 'json')
    });

    $("#schrollmenu .paginate_items").eq(0).trigger("click");
    //partner category show
    $('.partnerServiceCategoryDiv').on('click', '.service-cat', function (e) {
        e.preventDefault();
        var service_category_id = $(this).attr('id');
        $('.partnerServiceCatalogueDiv').removeClass('hide');
        $('.partnerServiceCategoryDiv a.selectedCat').removeClass('selectedCat');
        $('.service_pricing_category_id').val(service_category_id);
        $(this).addClass('selectedCat');
        $('.partnerServiceCatalogueDiv .box-body').remove();
        $.get(site_url+'/partner/cat-service-list/'+ service_category_id, function(data){
            var html_data = '';
            $(data).each(function (i,j) {
                html_data += '<a class="btn btn-app service-catalogue '+ (i==0? 'selectedCat' : '')+'" href="#" id="'+ j.id +'"><i class="fa fa-folder-open fa-2x"></i> <br>'+ j.service_name +'</a><input type="hidden" name="service_pricing_catalogue_id" class="service_pricing_catalogue_id" value="'+j.id+'">';
            });
            $('.partnerServiceCatalogueDiv').append('<div class="box-body">'+ html_data +'</div>');
        }, 'json')
    });

    $('.partnerServiceCatalogueDiv').on('click', '.service-catalogue', function (e) {
        e.preventDefault();
        $('.productItemPanel').removeClass('hide');
        var service_catalogue_id = $(this).attr('id');
        $('.partnerServiceCatalogueDiv a.selectedCat').removeClass('selectedCat');
        $('.service_pricing_catalogue_id').val(service_catalogue_id);
        $(this).addClass('selectedCat');
    });

    //delete permission
    $('.permission_table ').on('click', '.delete-permission', function (e) {
        e.preventDefault();
        var id = $(this).attr('id');
        bootbox.dialog({
            message: "Are you sure you want to delete this permissions?",
            title: "<i class='glyphicon glyphicon-trash'></i> Delete !",
            buttons: {
                success: {
                    label: "No",
                    className: "btn-success btn-squared",
                    callback: function() {
                        $('.bootbox').modal('hide');
                    }
                },
                danger: {
                    label: "Delete!",
                    className: "btn-danger btn-squared",
                    callback: function() {
                        $.ajax({
                            type: 'GET',
                            url: site_url+'/admin/permissions/delete/'+id,
                        }).done(function(response){

                            bootbox.alert(response,
                                function(){
                                    location.reload(true);
                                }
                            );
                        }).fail(function(response){
                            bootbox.alert(response.responseText,function(){
                                location.reload(true);
                            });
                        })
                    }
                }
            }
        });
    });

    //delete role
    $('.role_table ').on('click', '.delete-role', function (e) {
        e.preventDefault();
        var id = $(this).attr('id');
        bootbox.dialog({
            message: "Are you sure you want to delete this role?",
            title: "<i class='glyphicon glyphicon-trash'></i> Delete !",
            buttons: {
                success: {
                    label: "No",
                    className: "btn-success btn-squared",
                    callback: function() {
                        $('.bootbox').modal('hide');
                    }
                },
                danger: {
                    label: "Delete!",
                    className: "btn-danger btn-squared",
                    callback: function() {
                        $.ajax({
                            type: 'GET',
                            url: site_url+'/admin/roles/delete/'+id,
                        }).done(function(response){

                            bootbox.alert(response,
                                function(){
                                    location.reload(true);
                                }
                            );
                        }).fail(function(response){
                            bootbox.alert(response.responseText,function(){
                                location.reload(true);
                            });
                        })
                    }
                }
            }
        });
    });


    $(document).on('click', '.delete-image', function(closeEvent) {
        $(this).parents('span').remove();
        var fileInput = $('#uploadFile')[0];

        //if the checkbox is checked, then remove all selected files
        // if ($('#clearOnDelete:checked').length) {
        //     fileInput.value = '';
        // }
        var files = fileInput.files;
        var index = closeEvent.target.id.replace('file_','');

        console.log('s');
        //this is not possible, since the FileList is read-only
        //files[index].remove();
        //files = Array.prototype.splice.call(files,closeEvent.target.id.replace('file_',''),1);
        //console.log('files: ',files);
    })
    //edit service item from services item create
    // $('.serviceTbl').on('click', '.editServiceBtn', function () {
    //     service_item_id = $(this).attr('id');
    //     $.get(site_url+'/admin/service-item-images/'+ service_item_id, function(data){
    //
    //     }, 'json')
    // });
    var source = [
        {'value': 'active', 'text': 'Active'},
        {'value': 'inactive', 'text': 'Inactive'},
        {'value': 'draft', 'text': 'Draft'},
        {'value': 'pending', 'text': 'Pending'}
        ];
    //test editable
    $('.serviceCatalogueTbl').on('click', '.statusEditor', function (e) {
        e.preventDefault();
        $(this).editable({
            prepend: "not selected",
            mode:'popup',
            type: 'select',
            'source': function() {
                return source;
            },
            // url: '/post',
            pk: 1,
            placement: 'top',
            title: 'Enter username'
        });
    });


    $('.serviceCatalogueTbl').on('click', '.editable-submit', function (e) {
        e.preventDefault();
        e.stopPropagation();
        var this_id = $(this).parents('tr').find('.editServiceCatalogueBtn').attr('id');
        var selectedvalue = $(this).parents('tr').find('.input-sm').val();
        var This = $(this);
        $.post('/admin/update-catalogue-status', {'service_catalogue_id' : this_id, 'status' : selectedvalue}, function (data) {
            $('.serviceCatalogueTbl').DataTable().ajax.reload();
            $.notify('Status updated', 'success');
        }, 'json');
    });

    //get tax value
    $('.addPartnerServiceItemForm').on('input', '.service_pricing_unit_cost_amount', function () {
        var This = $(this);
        var service_price = $(this).val();
        $.get(site_url + '/admin/get-price-settings', function (data) {
            var commission = parseFloat(service_price) *(parseFloat(data.commission) / 100);
            var tax = (parseFloat(service_price) + commission) * (parseFloat(data.tax) / 100);
            This.parents('.addMoreProductsPanel').find('.service_commission_price').val(commission.toFixed(2))
            This.parents('.addMoreProductsPanel').find('.service_tax_price').val(tax.toFixed(2))
        }, 'json')
    });

    $('.editPartnerServiceItemForm').on('input', '.service_pricing_unit_cost_amount', function () {
        var This = $(this);
        var service_price = $(this).val();
        $.get(site_url + '/admin/get-price-settings', function (data) {
            var commission = parseFloat(service_price) *(parseFloat(data.commission) / 100);
            var tax = (parseFloat(service_price) + commission) * (parseFloat(data.tax) / 100);
            This.parents('.addMoreProductsPanel').find('.service_commission_price').val(commission.toFixed(2))
            This.parents('.addMoreProductsPanel').find('.service_tax_price').val(tax.toFixed(2))
        }, 'json')
    });

    $('.addServiceItemForm').on('input', '.service_pricing_unit_cost_amount', function () {
        var This = $(this);
        var service_price = $(this).val();
        $.get(site_url + '/admin/get-price-settings', function (data) {
            var commission = parseFloat(service_price) *(parseFloat(data.commission) / 100);
            var tax = (parseFloat(service_price) + commission) * (parseFloat(data.tax) / 100);
            This.parents('.addMoreProductsPanel').find('.service_commission_price').val(commission.toFixed(2))
            This.parents('.addMoreProductsPanel').find('.service_tax_price').val(tax.toFixed(2))
        }, 'json')
    });

    $('.editServiceItemForm').on('input', '.service_pricing_unit_cost_amount', function () {
        var This = $(this);
        var service_price = $(this).val();
        $.get(site_url + '/admin/get-price-settings', function (data) {
            var commission = parseFloat(service_price) *(parseFloat(data.commission) / 100);
            var tax = (parseFloat(service_price) + commission) * (parseFloat(data.tax) / 100);
            This.parents('.addMoreProductsPanel').find('.service_commission_price').val(commission.toFixed(2))
            This.parents('.addMoreProductsPanel').find('.service_tax_price').val(tax.toFixed(2))
        }, 'json')
    });

    //checkbox value update
    $('.addServiceItemForm').on('change', '.check_service_date', function (e) {
        if($(this).is( ':checked' )){
            $(this).parents('.dateCheckDiv').find('.is_service_date').val(0);
        } else {
            $(this).parents('.dateCheckDiv').find('.is_service_date').val(1);
        }
    })

    $('.editServiceItemForm').on('change', '.check_service_date', function (e) {
        if($(this).is( ':checked' )){
            $(this).parents('.dateCheckDiv').find('.is_service_date').val(0);
        } else {
            $(this).parents('.dateCheckDiv').find('.is_service_date').val(1);
        }
    })

    // $( ".category_table tbody" ).sortable({
    //     update: function() {
    //         // sendOrderToServer();
    //     }
    // });

    // Sortable rows
    var sortable_arr = [];
    // $('.category_table').sortable({
    //     containerSelector: 'table',
    //     itemPath: '> tbody',
    //     itemSelector: 'tr',
    //     placeholder: '<tr class="placeholder"/>',
    //     onDrop: function($item, container, _super) {
    //         sortable_arr = [];
    //         $(container.el[0].rows).each(function (i,j) {
    //             if(typeof $(j).find('.category-edit').attr('id') != 'undefined'){
    //                 sortable_arr[i-1] = $(j).find('.category-edit').attr('id');
    //             }
    //         });
    //         saveOrder(sortable_arr);
    //     },
    // });

    function saveOrder() {
        $.post(site_url+ '/admin/category/category-sort', {sort_data : sortable_arr, token: $('#token').val()}, function (data) {
            $('.category_table').DataTable().ajax.reload();
            $.notify(data.msg, data.status);
        }, 'json')
    }
    // $( "#tablecontents" ).sortable();
    // $( "#tablecontents" ).disableSelection();



/*------------------------------Advertise management---------------------------------*/
// writen by: Momit
// date:12-06-2020

//------------- price  plan--------------------
    $('#plan_table').DataTable({
        "processing": true,
        "serverSide": false,
        "ajax": site_url+"/admin/ajax/price-plan-list",
        "aoColumns": [
            { mData: 'sno'},
            { mData: 'title' },
            { mData: 'type'},
            { mData: 'show_type'},
			{ mData: 'location'},
			{ mData: 'display_time'},
			{ mData: 'duration'},
			{ mData: 'rate'},
            { mData: 'status'},
            { mData: 'actions'},
        ],
        "ordering": false
    });

    $('.plan_table').on('click', '.plan-delete', function (e) {
        e.preventDefault();
        var del_id =  $(this).attr('id');
        var res = del_id.split("_");

        var data= {
            plan_id: res[1],
        };
        bootbox.dialog({
            message: "Are you sure you want to delete this plan?",
            title: "<i class='glyphicon glyphicon-trash'></i> Delete !",
            buttons: {
                success: {
                    label: "No",
                    className: "btn-success btn-squared",
                    callback: function() {
                        $('.bootbox').modal('hide');
                    }
                },
                danger: {
                    label: "Delete!",
                    className: "btn-danger btn-squared",
                    callback: function() {
                        $.ajax({
                            type: 'POST',
                            url: site_url+'/admin/price-plan/delete',
                            data: data,
                            dataType:'json'
                        }).done(function(response){
                            bootbox.alert(response,
                                function(){
                                    location.reload(true);
                                }
                            );
                        }).fail(function(response){
                            bootbox.alert(response.responseText,function(){
                                location.reload(true);
                            });

                        })
                    }
                }
            }
        });
    });

    //edit plan
    $('.plan_table').on('click', '.plan-edit', function (e) {
        e.preventDefault();
        var plan_id= $(this).attr('id');
       // console.log(plan_id);

        $.get(site_url+'/admin/price-plan/edit/'+ plan_id, function (data) {
			$('#plan_id_u').val(plan_id);
			$('#title_u').val(data.plan.title);
			$('#ad_size_u').val(data.plan.ad_size);
			$('#page_to_show_id_u').val(data.plan.page_to_show_id);
			$('#details_u').val(data.plan.details);
			$('#ad_type_u').val(data.plan.ad_type);
			$('#ad_showcase_type_u').val(data.plan.ad_showcase_type);
			$('#plan_type_u').val(data.plan.plan_type);
			$('#display_time_u').val(data.plan.display_time);
			$('#bill_type_u').val(data.plan.bill_type);
			$('#from_hour_u').val(data.plan.from_hour);
			$('#till_hour_u').val(data.plan.till_hour);
			$('#duration_u').val(data.plan.duration);
			$('#rate_u').val(data.plan.rate);
			$('#country_dependent_u').val(data.plan.country_dependent);
			$('#country_to_show_u').val(data.plan.country_to_show);
			$('#status_u').val(data.plan.status);

            $(".planEntryModal").modal();
        }, 'json')
    });

    //view plan
    $('.plan_table').on('click', '.plan-view', function (e) {
        e.preventDefault();
        var _id =  $(this).attr('id');
        var res = _id.split("_");
        var plan_id = res[1];

        $.get(site_url+'/admin/price-plan/view/'+ plan_id, function (data) {
            $(".planViewModal").find('#title_v').html(data.plan.title);
            $(".planViewModal").find('#details_v').html(data.plan.details);
            $(".planViewModal").find('#status_v').html(data.plan.status);
            $(".planViewModal").find('#size_v').html(data.plan.ad_size);
			$(".planViewModal").find('#location_v').html(data.plan.location);
			$(".planViewModal").find('#display_time_v').html(data.plan.display_time);
			$(".planViewModal").find('#bill_type_v').html(data.plan.bill_type);

			$(".planViewModal").find('#from_hour_v').html(data.plan.from_hour);
			$(".planViewModal").find('#country_dependent_v').html(data.plan.country_dependent);
			$(".planViewModal").find('#ad_type_v').html(data.plan.type);
			$(".planViewModal").find('#plan_type_v').html(data.plan.plan_type);
			$(".planViewModal").find('#till_hour_v').html(data.plan.till_hour);
			$(".planViewModal").find('#country_list_v').html(data.plan.country_list);
			$(".planViewModal").find('#duration_v').html(data.plan.duration);
			$(".planViewModal").find('#rate_v').html(data.plan.rate);
            $(".planViewModal").modal();
        }, 'json')
    });

//------------------end price polan-------------


//------------- Ad--------------------
    /*$('#ad_table').DataTable({
        "processing": true,
        "serverSide": false,
        "ajax": site_url+"/admin/ajax/ad-list",
        "aoColumns": [
            { mData: 'sno'},
            { mData: 'title' },
			{ mData: 'plan_details'},
			{ mData: 'partner'},
            { mData: 'display_from'},
            { mData: 'display_till'},
			{ mData: 'redirect_url'},
			{ mData: 'approve_status'},
            { mData: 'status'},
            { mData: 'actions'},
        ],
        "ordering": false
    });*/

	$('#ad_master_table').DataTable({
		"processing": true,
        "serverSide": false,
        "ajax": site_url+"/admin/ajax/ad-list",
        "aoColumns": [
            { mData: 'sno'},
            { mData: 'title' },
			{ mData: 'plan_details'},
			{ mData: 'partner'},
            { mData: 'display_from'},
            { mData: 'display_till'},
			{ mData: 'redirect_url'},
			{ mData: 'approve_status'},
            { mData: 'status'},
            { mData: 'actions'},
        ],
        "ordering": false
	});

	//adBillUpdateModal
	$('.adBillUpdateModal').on('change', '#partner_id_u', function (e) {

		if($.trim($('#partner_id_u').val()) == ""){
			success_or_error_msg('#modal_message_div','danger',"Please select a partner","#partner_id_u");
		}
		else{
			$.get(site_url+'/admin/ad/partner-ad-list/'+ $('#partner_id_u').val(), function (data) {
				$(data.ads).each(function(i, ad){
					var adDetails = "";
					if(ad.parent_id !== null) {
						adDetails += "Extension of ";
					}
					adDetails += ad.title+" ("+ad.plan.title+"/"+ad.plan.rate+")";
					//$('#ad_id_u').append('<option value="'+ad.id+'">'+adDetails+'</option>');
					$('#ad_id_u').append($('<option>',
					 {
						value: ad.id,
						text : adDetails
					}));

				})

			}, 'json')
		}
	});

	//extend an ad
    $('.ad_table').on('click', '.ad-extend', function (e) {
        e.preventDefault();
        var ad_id= $(this).attr('id');
		$('#ad_id_e').val(ad_id);
		$(".adExtendModal").modal();
    });

	//extend an ad
    $('#request_ad_extension').on('click', function (e) {
        e.preventDefault();
        var ad_id= $.trim($('#ad_id_e').val()).split('_');
		var display_from_e= $('#display_from_e').val();
		var display_till_e= $('#display_till_e').val();
		$.post('/admin/ad/extend', {'ad_id' : ad_id[1], 'display_from_e' : display_from_e, 'display_till_e' : display_till_e}, function (data) {
			if(data.message == 'success'){
				//$.notify(data.msg, "success"); / what it does???
				window.location.href = site_url + '/admin/ad';
				//$('.ad-table').DataTable().ajax.reload();
			} else {
				$.notify(data.msg, "error");
			}
        }, 'json');
		$('.adExtendModal').modal('hide')
    });

	//edit ad
    $('.ad_table').on('click', '.ad-edit', function (e) {
        e.preventDefault();
        var ad_id= $(this).attr('id');
       // console.log(plan_id);

        $.get(site_url+'/admin/ad/edit/'+ ad_id, function (data) {
			if(data.ad.image !== null) {
                $(".adUpdateModal").find('#ad_image_id').val(data.ad.image.id);
                $(".adUpdateModal").find('.fileupload-preview').html('<img src="'+data.ad.image.image_name+ '">');
            }
			else{
				$(".adUpdateModal").find('#ad_image_id').val("");
                $(".adUpdateModal").find('.fileupload-preview').html('');

			}
			$('#ad_id_u').val(ad_id);
			$('#title_u').val(data.ad.title);
			$('#details_u').val(data.ad.details);
			$("#partner_id_u").select2("val", data.ad.partner_id);
			$('#price_plan_id_u').val(data.ad.price_plan_id);
			$('#redirect_url_u').val(data.ad.redirect_url);
			$('#display_from_u').val(data.ad.display_from);
			$('#display_till_u').val(data.ad.display_till);
			$('#approve_status_u').val(data.ad.approve_status);
			$('#status_u').val(data.ad.status);


            $(".adUpdateModal").modal();
        }, 'json')
    });

	$('.ad_table').on('click', '.ad-delete', function (e) {
        e.preventDefault();
        var del_id =  $(this).attr('id');
        var res = del_id.split("_");

        var data= {
            ad_id: res[1],
        };
        bootbox.dialog({
            message: "Are you sure you want to delete this Ad?",
            title: "<i class='glyphicon glyphicon-trash'></i> Delete !",
            buttons: {
                success: {
                    label: "No",
                    className: "btn-success btn-squared",
                    callback: function() {
                        $('.bootbox').modal('hide');
                    }
                },
                danger: {
                    label: "Delete!",
                    className: "btn-danger btn-squared",
                    callback: function() {
                        $.ajax({
                            type: 'POST',
                            url: site_url+'/admin/ad/delete',
                            data: data,
                            dataType:'json'
                        }).done(function(response){
                            bootbox.alert(response,
                                function(){
                                    location.reload(true);
                                }
                            );
                        }).fail(function(response){
                            bootbox.alert(response.responseText,function(){
                                location.reload(true);
                            });

                        })
                    }
                }
            }
        });
    });

	 //view ad
    $('.ad_table').on('click', '.ad-view', function (e) {
        e.preventDefault();
        var _id 	=  $(this).attr('id');
        var res 	= _id.split("_");
        var ad_id 	= res[1];

        $.get(site_url+'/admin/ad/view/'+ ad_id, function (data) {
			var image_url = data.ad.image_name;
            $(".adViewModal").find("#image_v").attr('src', image_url);

            $(".adViewModal").find('#title_v').html(data.ad.title);
            $(".adViewModal").find('#details_v').html(data.ad.details);
            $(".adViewModal").find('#status_v').html(data.ad.status);
            $(".adViewModal").find('#approve_status_v').html(data.ad.approve_status);

			$(".adViewModal").find('#plan_details_v').html(data.ad.plan_details);
			$(".adViewModal").find('#partner_v').html(data.ad.partner);
			$(".adViewModal").find('#redirect_url_v').html(data.ad.redirect_url);
			$(".adViewModal").find('#created_by_v').html(data.ad.createdBy);
			$(".adViewModal").find('#display_from_v').html(data.ad.display_from);
			$(".adViewModal").find('#display_till_v').html(data.ad.display_till);

			var history_tr = "";
			$(data.ad.extension_detais).each(function(i,ext_ad){
				if(ext_ad.status == 'Active') 	status_class = "success";
				else 							status_class = "danger";
				history_tr += '<tr ><td>'+ext_ad.display_from+'</td><td>'+ext_ad.display_till+'</td><td><span class="label label-sm label-'+status_class+'">'+ext_ad.status+'</span></td></tr>';
			})
			$('#extension_details').html(history_tr);
            $(".adViewModal").modal();
        }, 'json')
    });

	//extend an ad
    $('.ad_table').on('click', '.ad-bill', function (e) {
        e.preventDefault();
        var _id 	=  $(this).attr('id');
        var res 	= _id.split("_");
        var ad_id 	= res[1];
		$('#ad_id_e').val(ad_id);
		$.get(site_url+'/admin/ad/view/'+ ad_id, function (data) {
			$('#ad_id_b').html(ad_id);
			$('#title_b').html(data.ad.title);
			$('#plan_details_b').html(data.ad.plan_details);
			$('#bill_type_b').val(data.ad.bill_type);

			$('#date_range_b').html(data.ad.display_from+" <strong>Till </strong>"+data.ad.display_till);

			$('#total_charge').val(data.ad.total_bill);
			$('#tax_id').val("");
			$('#tax_amount').val();
			$('#discount').val();

			calculate_total_bill();
            $(".adBillModal").modal();
        }, 'json')
    });

	//extend an ad
    $('#request_ad_bill').on('click', function (e) {
        e.preventDefault();
        var ad_id			= $.trim($('#ad_id_e').val());
		var bill_date		= $('#bill_date').val();
		var bill_month		= $('#bill_month').val();
		var bill_type		= $('#bill_type_b').val();
		var note			= $('#note').val();
		var total_charge	= parseFloat($('#total_charge').val());
		var tax_id 			= parseFloat($('#tax_id').val());
		var tax_amount 		= parseFloat($('#tax_amount').val());
		var discount 		= parseFloat($('#discount').val());
		var total_bill 		= parseFloat($('#total_bill').val());
		var partner_id = "";


		if($.trim($('#bill_date').val()) == ""){
			success_or_error_msg('#modal_message_div','danger',"Please select bill date","#bill_date");
		}
		if( $('#partner_id').length >0) {
			if($.trim($('#partner_id').val()) == ""){
				success_or_error_msg('#modal_message_div','danger',"Please select a partner","#partner_id");
			}
			partner_id = $('#partner_id').val();
		}


		$.post('/admin/ad/save-bil', {'ad_id' : ad_id, 'partner_id':partner_id, 'bill_date' : bill_date, 'bill_month' : bill_month,'note' :note,'bill_type' : bill_type,'total_charge' : total_charge, 'tax_id' : tax_id, 'tax_amount' : tax_amount, 'discount' : discount, 'total_bill' : total_bill}, function (data) {
			if(data.message == 'success'){
				success_or_error_msg('#modal_message_div','success',"Bill saved successfully","");
				window.location.href = site_url + '/admin/ad-bill';

			} else {
				success_or_error_msg('#modal_message_div','danger',data.message,"");
			}

        }, 'json');

    });


    $('#tax_id').on('change', function (e) {
		calculate_total_bill();
    });
	$('#discount , #total_charge').on('keyup', function (e) {
		calculate_total_bill();
	});

	 $('#tax_id_u').on('change', function (e) {
		calculate_total_bill_u();
    });
	$('#discount_u , #total_charge_u').on('keyup', function (e) {
		calculate_total_bill_u();
	});




	function calculate_total_bill(){
		// need to add validation later
        var tax_id		= $('#tax_id').val();
		if(tax_id != ""){
			var bill_amount	= parseFloat($('#total_charge').val());
			var tax_details = $('#tax_id option:selected').html().split('-');
			var tax_rate 	= parseFloat(tax_details[1]);
			var tax_amount	= (bill_amount*tax_rate)/100;
			$('#tax_amount').val(tax_amount);
		}

		var total_charge	= parseFloat($('#total_charge').val());
		if(total_charge>0){
			var tax_amount 		= ($('#tax_amount').val()!="")?parseFloat($('#tax_amount').val()):0;
			var discount 		= ($('#discount').val()!="")?parseFloat($('#discount').val()):0;
			var total_bill 		= total_charge+tax_amount-discount ;
			$('#total_bill').val(total_bill);
		}
	}

	function calculate_total_bill_u(){
		// need to add validation later
        var tax_id		= $('#tax_id_u').val();
		if(tax_id != ""){
			var bill_amount	= parseFloat($('#total_charge_u').val());
			var tax_details = $('#tax_id_u option:selected').html().split('-');
			var tax_rate 	= parseFloat(tax_details[1]);
			var tax_amount	= (bill_amount*tax_rate)/100;
			$('#tax_amount_u').val(tax_amount);
		}

		var total_charge	= parseFloat($('#total_charge_u').val());
		if(total_charge>0){
			var tax_amount 		= ($('#tax_amount_u').val()!="")?parseFloat($('#tax_amount_u').val()):0;
			var discount 		= ($('#discount_u').val()!="")?parseFloat($('#discount_u').val()):0;
			var total_bill 		= total_charge+tax_amount-discount ;
			$('#total_bill_u').val(total_bill);
		}
	}
	// ----------------------- end ad--------------------------

	//----------------------- ad bills --------------------------

	$('#ad_bill_table').DataTable({
		"processing": true,
        "serverSide": false,
        "ajax": site_url+"/admin/ajax/ad-bill-list",
        "aoColumns": [
            { mData: 'sno'},
            { mData: 'invoice_number' },
			{ mData: 'ad_title'},
			{ mData: 'partner'},
            { mData: 'bill_date'},
            { mData: 'total_bill'},
			{ mData: 'paid_amount'},
			{ mData: 'payment_status'},
            { mData: 'status'},
            { mData: 'actions'},
        ],
        "ordering": false
    });

	//view bill
    $('.ad_bill_table').on('click', '.bill-view', function (e) {
        e.preventDefault();
        var _id 	=  $(this).attr('id');
        var res 	= _id.split("_");
        var bill_id 	= res[1];

        $.get(site_url+'/admin/ad-bill/view/'+ bill_id, function (data) {

			//ad_details_v bill_partner_v bill_type_v bill_date_v bill_month_v bill_note_v


			$(".adBillViewModal").find('#ad_details_v').html(data.bill.ad_title+"<br>"+data.bill.plan_details);
			$(".adBillViewModal").find('#bill_partner_v').html(data.bill.partner);
			$(".adBillViewModal").find('#bill_type_v').html(data.bill.bill_type);
			$(".adBillViewModal").find('#bill_date_v').html(data.bill.bill_date);

			if(data.bill.bill_month!=null){
				$(".adBillViewModal").find('#bill_month_v').html(data.bill.bill_month);
			}
			$(".adBillViewModal").find('#bill_note_v').html(data.bill.note);

			$(".adBillViewModal").find('#bill_amount_v').html(data.bill.total_charge);
			$(".adBillViewModal").find('#tax_amount_v').html(data.bill.tax_amount);
			$(".adBillViewModal").find('#discount_amount_v').html(data.bill.discount);
			$(".adBillViewModal").find('#total_amount_v').html(data.bill.total_bill);
			$(".adBillViewModal").find('#total_paid_v').html(data.bill.paid_amount);
			$(".adBillViewModal").find('#total_balance_v').html("<strong>"+(parseFloat(data.bill.total_bill) -parseFloat(data.bill.paid_amount)).toFixed(2)+"</strong>");

            $(".adBillViewModal").modal();
        }, 'json')
    });

	//edit bill
    $('.ad_bill_table').on('click', '.bill-edit', function (e) {
        e.preventDefault();
        var bill_id= $(this).attr('id');
       // console.log(plan_id);

        $.get(site_url+'/admin/ad-bill/edit/'+ bill_id, function (data) {
			$('#bill_id_u').val(bill_id);
			$('#partner_id_u').select2("val", data.bill.partner_id);
			$('#ad_id_u').val(data.bill.ad_master_id);
			$('#bill_type_u').val(data.bill.bill_type);
			$("#bill_date_u").val( data.bill.bill_date);
			$('#bill_month_u').val(data.bill.bill_month);
			$('#note_u').val(data.bill.note);
			$('#total_charge_u').val(data.bill.total_charge);
			$('#tax_id_u').val(data.bill.tax_id);
			$('#tax_amount_u').val(data.bill.tax_amount);
			$('#discount_u').val(data.bill.discount);
			$('#total_bill_u').val(data.bill.total_bill);
            $(".adBillUpdateModal").modal();
        }, 'json')
    });

	$('.ad_bill_table').on('click', '.bill-delete', function (e) {
        e.preventDefault();
        var del_id =  $(this).attr('id');
        var res = del_id.split("_");

        var data= {
            bill_id: res[1],
        };
        bootbox.dialog({
            message: "Are you sure you want to delete this bill?",
            title: "<i class='glyphicon glyphicon-trash'></i> Delete !",
            buttons: {
                success: {
                    label: "No",
                    className: "btn-success btn-squared",
                    callback: function() {
                        $('.bootbox').modal('hide');
                    }
                },
                danger: {
                    label: "Delete!",
                    className: "btn-danger btn-squared",
                    callback: function() {
                        $.ajax({
                            type: 'POST',
                            url: site_url+'/admin/ad-bill/delete',
                            data: data,
                            dataType:'json'
                        }).done(function(response){
                            bootbox.alert(response,
                                function(){
                                    location.reload(true);
                                }
                            );
                        }).fail(function(response){
                            bootbox.alert(response.responseText,function(){
                                location.reload(true);
                            });

                        })
                    }
                }
            }
        });
    });
	/*
	//update bill
	 $('#bill_update_frm').on('submit', function (e) {
        e.preventDefault();
		if($.trim($('#bill_date_u').val()) == ""){
			success_or_error_msg('#modal_message_div','danger',"Please select bill date","#bill_date_u");
		}
		else if($.trim($('#total_bill_u').val()) == ""){
			success_or_error_msg('#modal_message_div','danger',"Please insert bill amount","#total_charge_u");
		}

		if( $('#partner_id').length >0) {
			if($.trim($('#partner_id').val()) == ""){
				success_or_error_msg('#modal_message_div','danger',"Please select a partner","#partner_id_u");
			}
		}
		alert(1);
    });

	*/



	//-----------------------end ad bills -----------------------



/*-----------------------------END advertise management------------------------------*/




/*----------------------------Dispute-------------------------------*/

	$('#dispute_table').DataTable({
		"processing": true,
        "serverSide": false,
        "ajax": site_url+"/admin/ajax/dispute-list",
        "aoColumns": [
            { mData: 'sno'},
			{ mData: 'ticket_number'},
			{ mData: 'title' },
			{ mData: 'order'},
            { mData: 'cutomer'},
            { mData: 'partner'},
			{ mData: 'ticket_status'},
            { mData: 'status'},
            { mData: 'actions'},
        ],
        "ordering": false
    });

	//view Dispute
    $('.dispute_table').on('click', '.dispute-view', function (e) {
        e.preventDefault();
        var _id 	=  $(this).attr('id');
        var res 	= _id.split("_");
        var dispute_id 	= res[1];

        $.get(site_url+'/admin/dispute/view/'+ dispute_id, function (data) {
			$('#dispute_id').val(dispute_id);
			$('#ticket_status_u').val(data.dispute.ticket_status);
			$('#status_u').val(data.dispute.status);
			$('#ticket_no_v').html("<strong>#"+data.dispute.ticket_number+"</strong>");
			$('#title_v').html(data.dispute.title);
			$('#order_v').html("<strong>#"+data.dispute.order+"</strong>");
			$('#customer_v').html(data.dispute.customer);
			$('#partner_v').html(data.dispute.partner);
			$('#created_at_v').html(data.dispute.created_at);
			$('#ticket_status_v').html(data.dispute.ticket_status_t);
			$('#status_v').html(data.dispute.status_t);
			if(data.dispute.ticket_status != "Closed"){
				$('#closed_at_v').html(data.dispute.closed_at);
				$('#remarks').html(data.dispute.remarks);
			}
			message_html = "";
			$(data.dispute.messages).each(function(i,message){
				message_html += '<div class="well col-md-12 "><div  class="col-sm-2 text-left" style="padding-top:10px"><address><strong>'+message.sender_name+'</strong><br>'+message.sender_type+'<br>'+message.created_at+'</address></div><div  class="col-sm-9 text-left"><div class="well"><p>'+message.message+'</p>';

				$(message.attachments).each(function(i,attachment){
					if(attachment.attachment_type != "image")
						message_html += '<a class="btn btn-xs  btn-default" "'+attachment.attachment_name+ '">'+attachment.attachment_name+'</a>';
					else
						message_html += '<img src="'+attachment.attachment_name+ '" style="max-width:100%">';
				})
				message_html += '</div></div><div  class="col-sm-1 text-right" style="padding-top:10px"><a id="edit_message_'+message.id+'" href="#" class="btn btn-xs btn-green message-edit" ><i class="clip-pencil-3"></i></a><a id="delete_message_'+message.id+'" href="#" class="btn btn-xs btn-danger message-delete" ><i class="clip-remove"></i></a></div></div>';
			})
		//	alert(message_html)
			$('#message_div').html(message_html);
			$('#viewDispute').trigger('click');

        }, 'json')
    });

	$('.dispute_table').on('click', '.dispute-delete', function (e) {
        e.preventDefault();
        var del_id =  $(this).attr('id');
        var res = del_id.split("_");

        var data= {
            dispute_id: res[1],
        };
        bootbox.dialog({
            message: "Are you sure you want to delete this Dispute?",
            title: "<i class='glyphicon glyphicon-trash'></i> Delete !",
            buttons: {
                success: {
                    label: "No",
                    className: "btn-success btn-squared",
                    callback: function() {
                        $('.bootbox').modal('hide');
                    }
                },
                danger: {
                    label: "Delete!",
                    className: "btn-danger btn-squared",
                    callback: function() {
                        $.ajax({
                            type: 'POST',
                            url: site_url+'/admin/dispute/delete',
                            data: data,
                            dataType:'json'
                        }).done(function(response){
                            bootbox.alert(response,
                                function(){
                                    location.reload(true);
                                }
                            );
                        }).fail(function(response){
                            bootbox.alert(response.responseText,function(){
                                location.reload(true);
                            });

                        })
                    }
                }
            }
        });
    });

    $('#message_div').on('click', '.message-edit', function (e) {
        e.preventDefault();
        var _id 				=  $(this).attr('id');
        var res 				= _id.split("_");
        var dispute_message_id 	= res[2];


        $.get(site_url+'/admin/dispute/dispute-message/edit/'+ dispute_message_id, function (data) {

			$('#dispute_message_id').val(data.dispute_msg.messageId);
			$('#details_u').val(data.dispute_msg.message);

			/*
			$(data.dispute_msg.attachments).each(function(i,attachment){
				attachment_html += '<a class="btn btn-xs  btn-default" "' + site_url+"/dispute_files/"+attachment.attachmentName+ '">'+attachment.attachmentName+'</a>';
			})

			$('#attachment_div').html(attachment_html);
			*/
			$("#message_edit_modal").modal();
        }, 'json')
    });

	$('#message_update').on('click', function (e) {
        e.preventDefault();
        var dispute_message_id	= $.trim($('#dispute_message_id').val());
		var details				= $('#details_u').val();

		if( details == "") {
			success_or_error_msg('#modal_message_div','danger',"Please enter details","#details_u");
		}

		$.post('/admin/dispute/dispute-message/update', {'dispute_message_id' : dispute_message_id, 'details':details}, function (data) {
			if(data.message == 'success'){
				success_or_error_msg('#modal_message_div','success',"Message updated successfully","");

			} else {
				success_or_error_msg('#modal_message_div','danger',data.message,"");
			}

        }, 'json');
    });

	$('#message_div').on('click', '.message-delete', function (e) {
        e.preventDefault();
        var del_id =  $(this).attr('id');
        var res = del_id.split("_");

        var data= {
            dispute_message_id: res[2],
        };
        bootbox.dialog({
            message: "Are you sure you want to delete this Dispute?",
            title: "<i class='glyphicon glyphicon-trash'></i> Delete !",
            buttons: {
                success: {
                    label: "No",
                    className: "btn-success btn-squared",
                    callback: function() {
                        $('.bootbox').modal('hide');
                    }
                },
                danger: {
                    label: "Delete!",
                    className: "btn-danger btn-squared",
                    callback: function() {
                        $.ajax({
                            type: 'POST',
                            url: site_url+'/admin/dispute/dispute-message/delete',
                            data: data,
                            dataType:'json'
                        }).done(function(response){
                            bootbox.alert(response,
                                function(){
                                  location.reload(true);
                                }
                            );
                        }).fail(function(response){
                            bootbox.alert(response.responseText,function(){
                               location.reload(true);
                            });

                        })
                    }
                }
            }
        });
    });

	$('#viewDispute').click(function (){
		$(this).show();
	})

	$('#listDispute').click(function (){
		$('#viewDispute').hide();
		$('#dispute_id').val("");
	})


/*------------------------- end Dispute------------------------------*/



/*----------------------------Coupon-------------------------------*/
	$('#coupon_table').DataTable({
		"processing": true,
        "serverSide": false,
        "ajax": site_url+"/admin/ajax/coupon-list",
        "aoColumns": [
            { mData: 'sno'},
			{ mData: 'coupon_number'},
			{ mData: 'title' },
			{ mData: 'totalConsume' },
			{ mData: 'start_date'},
            { mData: 'end_date'},
            { mData: 'coupon_type'},
			{ mData: 'provider_type'},
            { mData: 'status'},
            { mData: 'actions'},
        ],
        "ordering": false
    });


	$('#coupon_table').on('click', '.coupon-edit', function (e) {
        e.preventDefault();
        var coupon_id 		=  $(this).attr('id');

		clear_edit_form();

        $.get(site_url+'/admin/coupon/edit/'+ coupon_id, function (data) {

			$('#provider_type_u').val(data.coupon.provider_type);
			$("#provider_type_u").trigger('change');
			if(data.coupon.provider_type == 'Partner'){
				$('#partner_u').select2('val',data.coupon.created_by);

			}

			$('#coupon_id_u').val(data.coupon.id);
			$('#coupon_number_u').val(data.coupon.coupon_number);
			$('#title_u').val(data.coupon.title);
			$('#details_u').val(data.coupon.details);
			$('#coupon_type_u').val(data.coupon.coupon_type);
			$('#amount_u').val(data.coupon.amount);
			$('#min_order_amount_u').val(data.coupon.min_order_amount);
			$('#redeem_type_u').val(data.coupon.redeem_type);
			//alert(data.coupon.redeem_type)
			if(data.coupon.redeem_type=='Multiple')
				$('#coupon_usage_limit_div_u').show();
			else
				$('#coupon_usage_limit_div_u').hide();

			$('#coupon_usage_limit_u').val(data.coupon.coupon_usage_limit);

			$('#start_date_u').val(data.coupon.start_date);
			$('#end_date_u').val(data.coupon.end_date);

			if(data.coupon.selective_customer == 1){
				$('#selective_customer_u').prop('checked', true);
				$('#selective_customer_select_u').show();
				var customr_ids = "";
				$(data.coupon.customers).each(function(i,customer){
					customr_ids += customer.customerId+",";
				});
				customr_ids = "1,2";
				$('#selective_customer_list_u').val([1,2]).change();
			}

			if(data.coupon.selective_service == 1){
				$('#selective_service_u').prop('checked', true);
				$('#selective_services_select_u').show();
				var service_ids = "";
				$(data.coupon.services).each(function(i,service){
					service_ids += service.serviceId+",";
				});
				$('#selective_service_list_u').val([1,2]).change();
			}


			$('#status_u').val(data.coupon.status);
			$("#coupon_edit_modal").modal();
        }, 'json')
    });

	//view coupon
    $('.coupon_table').on('click', '.coupon-view', function (e) {
        e.preventDefault();
        var _id 	=  $(this).attr('id');
        var res 	= _id.split("_");
        var coupon_id 	= res[1];

        $.get(site_url+'/admin/coupon/view/'+ coupon_id, function (data) {
			$('#coupon_number_v').html("<strong>#"+data.coupon.coupon_number+"</strong>");
			$('#title_v').html(data.coupon.title);
			$('#details_v').html(data.coupon.details);
			$('#coupon_type_v').html(data.coupon.coupon_type);
			$('#amount_v').html(data.coupon.amount);
			$('#min_order_amount_v').html(data.coupon.min_order_amount);
			$('#start_date_v').html(data.coupon.start_date);
			$('#end_date_v').html(data.coupon.end_date);
			$('#redeem_type_v').html(data.coupon.redeem_type);
			$('#provider_type_v').html(data.coupon.provider_type);
			/*if(data.coupon.provider_type == 'Partner'){
				$("#provider_type").trigger('change');
				$('#partner_u').html(data.coupon.provider_type);
			}*/
			$('#status_v').html(data.coupon.status);

		/*	if(data.coupon.customers.length >0){
				selected_customer_html = "";
				$(data.coupon.customers).each(function(i,customer){
					selected_customer_html += customer.customer_name+', ';
				})
				$('#selected_customer_div').html(selected_customer_html);
			}

			if(data.coupon.services.length >0){
				selected_service_html = "";
				$(data.coupon.services).each(function(i,service){
					selected_service_html += customer.service_name+', ';
				})
				$('#selected_service_div').html(selected_service_html);
			}*/
		//	alert(message_html)

			$("#coupon_view_modal").modal();
        }, 'json')
    });

	$('.coupon_table').on('click', '.coupon-delete', function (e) {
        e.preventDefault();
        var del_id =  $(this).attr('id');
        var res = del_id.split("_");

        var data= {
            coupon_id: res[1],
        };
        bootbox.dialog({
            message: "Are you sure you want to delete this Coupon?",
            title: "<i class='glyphicon glyphicon-trash'></i> Delete !",
            buttons: {
                success: {
                    label: "No",
                    className: "btn-success btn-squared",
                    callback: function() {
                        $('.bootbox').modal('hide');
                    }
                },
                danger: {
                    label: "Delete!",
                    className: "btn-danger btn-squared",
                    callback: function() {
                        $.ajax({
                            type: 'POST',
                            url: site_url+'/admin/coupon/delete',
                            data: data,
                            dataType:'json'
                        }).done(function(response){
                            bootbox.alert(response,
                                function(){
                                    location.reload(true);
                                }
                            );
                        }).fail(function(response){
                            bootbox.alert(response.responseText,function(){
                                location.reload(true);
                            });

                        })
                    }
                }
            }
        });
    });

	$('#viewCoupon').click(function (){
		$(this).show();
	})

	$('#redeem_type').change(function(){
		if($(this).val()=='Multiple')
			$('#coupon_usage_limit_div').show();
		else
			$('#coupon_usage_limit_div').hide();
	})
	$('#redeem_type_u').change(function(){
		if($(this).val()=='Multiple')
			$('#coupon_usage_limit_div_u').show();
		else
			$('#coupon_usage_limit_div_u').hide();
	})
	$('#listCoupon').click(function (){
		$('#viewCoupon').hide();
		$('#coupon_id').val("");
	})

	$("#provider_type").on('change', function(){
		$('#partner').select2('val','');
		if($(this).val() == 'Partner')
			$('#partner_select').show();
		else
			$('#partner_select').hide();
	});


	$("#provider_type_u").on('change', function(){
		$('#partner_u').select2('val','');
		if($(this).val() == 'Partner')
			$('#partner_select_u').show();
		else
			$('#partner_select_u').hide();
	});



	$("#selective_customer").click(function(){
		$('#selective_customer_list').select2('val','');
		if(this.checked) {
			$('#selective_customer_select').show();
		}
		else {
			$('#selective_customer_select').hide();
		}
	});

	$("#selective_service").click(function(){
		$('#selective_service_list').select2('val','');
		if(this.checked) {
			$('#selective_services_select').show();
		}
		else {
			$('#selective_services_select').hide();
		}
	});

	$("#selective_customer_u").click(function(){
		$('#selective_customer_list_u').select2('val','');
		if(this.checked) {
			$('#selective_customer_select_u').show();
		}
		else {
			$('#selective_customer_select_u').hide();
		}
	});

	$("#selective_service_u").click(function(){
		$('#selective_service_list_u').select2('val','');
		if(this.checked) {
			$('#selective_services_select_u').show();
		}
		else {
			$('#selective_services_select_u').hide();
		}
	});

    $('.serviceSearchTable').on('change', '.search_type', function (e) {
        e.preventDefault();
        var search_type = $(this).val();
        if (search_type == 'tasker') {
            $('.order_search_keyword_select').removeClass('hide');
            $('.order_search_keyword_input').addClass('hide');
            $('.order_search_keyword_select').attr('name', 'search_keyword');
            $('.order_search_keyword_input').attr('name', 'search_keyword_input');

            $.get(site_url + site_prefix+'/service/partner/order-key/' + search_type, function (data) {
                var option_html = '';
                option_html += '<option value="">Select Partner</option>'
                $(data).each(function (i, j) {
                    option_html += '<option value="' + j.id + '">' + j.partner_name +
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
        } else if(search_type == 'deal_title' || search_type == 'offer_date'
            || search_type == 'duration' || search_type == 'address'){
            $('.order_search_keyword_select').addClass('hide');
            $('.order_search_keyword_input').removeClass('hide');
            $('.order_search_keyword_input').attr('name', 'search_keyword')
            $('.order_search_keyword_select').attr('name', 'search_keyword_select')
        }
    })

    $('.categorySearchTable').on('change', '.search_type', function (e) {
        e.preventDefault();
        var search_type = $(this).val();
        if(search_type == 'category_type'){
            $('.order_search_keyword_select').removeClass('hide');
            $('.order_search_keyword_input').addClass('hide');
            $('.order_search_keyword_select').attr('name', 'search_keyword');
            $('.order_search_keyword_input').attr('name', 'search_keyword_input');
            var option_html = '';
            option_html += '<option value="">Select Category Type</option>' +
                '<option value="'+ 'parent' +'">' + 'Parent Category' + '</option>' +
                '<option value="'+ 'child' +'">' + 'Child Category' + '</option>'
            $('.order_search_keyword_select').html(option_html);
        } else {
            $('.order_search_keyword_select').addClass('hide');
            $('.order_search_keyword_input').removeClass('hide');
            $('.order_search_keyword_input').attr('name', 'search_keyword')
            $('.order_search_keyword_select').attr('name', 'search_keyword_select')
        }
    });

/*------------------------- end Coupon------------------------------*/
});
	function clear_edit_form(){
		$('#coupon_edit').trigger("reset");
		$('#selective_customer_list_u').select2('val','');
		$('#selective_service_list_u').select2('val','');
		$('#selective_customer_select_u').hide();
		$('#selective_services_select_u').hide();
	}


function success_or_error_msg(div_to_show, class_name, message, field_id){
	$(div_to_show).addClass('alert alert-custom alert-'+class_name).html(message).show("slow");
	//$(window).scrollTop(200);
	var set_interval = setInterval(function(){
		$(div_to_show).removeClass('alert alert-custom alert-'+class_name).html("").hide( "slow" );
		if(field_id!=""){ $(field_id).focus();}
		clearInterval(set_interval);
	}, 4000);
}

$(document).on("input", ".numeric", function() {
	this.value = this.value.replace(/\D/g,'');
});








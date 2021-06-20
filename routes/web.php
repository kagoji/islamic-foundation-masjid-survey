<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::get('/wwe', function () {
    //return view('welcome');

    // Read File
    $dec = "y89auwRe/8G0Nx2f/V8uSw==";
    $plain = "122112345";
    $enc_text = base64_encode($plain);
    $dec_text = base64_decode($enc_text);

    echo "Plain: " . $plain . "| Enc: " . $enc_text . ' |Dec: ' . $dec_text;


});

/*################
# Multi Group
##################*/

$groups = ['admin', 'admin-staff', 'survey-staff'];


#Login
Route::get('/', array('as' => 'signin-page', 'task' => 'view', 'uses' => 'SystemAuthController@authLogin'));
Route::get('/login', array('as' => 'signin', 'task' => 'view', 'uses' => 'SystemAuthController@authLogin'));
Route::post('/login', array('as' => 'signin', 'task' => 'view', 'uses' => 'SystemAuthController@authPostLogin'));


#ForgetPassword
Route::get('auth/forget/password', array('as' => 'Forgot Password', 'task' => 'view', 'uses' => 'SystemAuthController@forgetPasswordAuthPage'));
Route::post('auth/forget/password', array('as' => 'Forgot Password', 'task' => 'view', 'uses' => 'SystemAuthController@authForgotPasswordConfirm'));
Route::get('auth/forget/password/{user_id}/verify', array('as' => 'Forgot Password Verify', 'task' => 'view', 'uses' => 'SystemAuthController@authSystemForgotPasswordVerification'));
Route::post('auth/forget/password/{user_id}/verify', array('as' => 'New Password Submit', 'task' => 'view', 'uses' => 'SystemAuthController@authSystemNewPasswordPost'));

//Route::group(['channel' => $groups, 'middleware' => ['auth', 'is_role', 'is_permission']], function () {

#logout
// Route::get('auth/logout/{email}', array('as' => 'Logout', 'task' => 'view', 'uses' => 'SystemAuthController@authLogout'));


/*################
# Profile
##################*/
/*Route::get('/my/profile', array('as' => 'Profile', 'task' => 'view', 'uses' => 'AdminController@Profile'));
Route::post('/profile/update', array('as' => 'Profile Update', 'task' => 'edit', 'uses' => 'AdminController@ProfileUpdate'));
Route::post('/profile/image/update', array('as' => 'Profile Image Update', 'task' => 'edit', 'uses' => 'AdminController@ProfileImageUpdate'));
Route::post('/profile/change/password', array('as' => 'User Change Password', 'task' => 'edit', 'uses' => 'AdminController@UserChangePassword'));

Route::get('/dashboard', array('as' => 'Dashboard', 'task' => 'view', 'uses' => 'AdminController@index'));

Route::get('/view-service-item/{service_item_id}', array('as' => 'Service item detail', 'task' => 'view', 'uses' => 'ServiceCatalogueController@viewServiceDtlsById'));
Route::get('/delete/{service_id}', array('as' => 'Delete Service Item', 'task' => 'delete', 'uses' => 'ServiceCatalogueController@deleteServiceItem'));

//order details
Route::get('/order-details/{order_id}', array('as' => 'Service Order Details', 'task' => 'view', 'uses' => 'OrderController@serviceOrderDetails'));
Route::get('/order-details-partner/{order_id}/{partner_id}', array('as' => 'Service Order Details', 'task' => 'view', 'uses' => 'OrderController@partnerServiceOrderDetails'));
Route::post('/order-status-update', array('as' => 'Service Order Status', 'task' => 'view', 'uses' => 'OrderController@updateOrderStatus'));
Route::post('/order-item-status', array('as' => 'Service Order Item Status', 'task' => 'edit', 'uses' => 'OrderController@updateOrderItemStatus'));
Route::get('/order-details-html/{order_id}', array('as' => 'Service Order Item Status', 'task' => 'view', 'uses' => 'OrderController@orderDetailsHtmlView'));
Route::get('/order-items/{order_id}', array('as' => 'Service Order Item list', 'task' => 'view', 'uses' => 'OrderController@orderChildList'));*/

// });


/*################
# Admin Group
##################*/

Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function () {

    ##################
    ## Admin Middleware
    ##################

    Route::group(['channel' => 'admin', 'middleware' => ['is_role', 'is_permission']], function () {
        //Goes Admin Route
        Route::get('/dashboard', array('as' => 'Dashboard', 'task' => 'view', 'uses' => 'AdminController@AdminAndStaffindex'));

        /*################
        # Profile
        ##################*/
        Route::get('/my/profile', array('as' => 'Profile', 'task' => 'view', 'uses' => 'AdminController@Profile'));
        Route::post('/profile/update', array('as' => 'Profile Update', 'task' => 'edit', 'uses' => 'AdminController@ProfileUpdate'));
        Route::post('/profile/image/update', array('as' => 'Profile Image Update', 'task' => 'edit', 'uses' => 'AdminController@ProfileImageUpdate'));
        Route::post('/profile/change/password', array('as' => 'User Change Password', 'task' => 'edit', 'uses' => 'AdminController@UserChangePassword'));


        #MasjidAdd
        Route::get('/masjid/registration', array('as' => 'Masjid Registration', 'task' => 'view', 'uses' => 'Masjid\MasjidController@masjidRegistrationPage'));
        Route::post('/masjid/registration', array('as' => 'Masjid Registration', 'task' => 'create', 'uses' => 'Masjid\MasjidController@masjidRegistrationSubmit'));
        Route::get('/masjid/survey/questions/{encrypt_masjid_id}', array('as' => 'Masjid Survey Questions', 'task' => 'create', 'uses' => 'Masjid\MasjidController@masjidSurveyQuestionPage'));
        Route::post('/masjid/survey/questions/{encrypt_masjid_id}', array('as' => 'Masjid Survey Questions', 'task' => 'create', 'uses' => 'Masjid\MasjidController@masjidSurveyQuestionSubmit'));
        Route::post('/masjid/survey/image-upload/{encrypt_masjid_id}', array('as' => 'Masjid Survey Image', 'task' => 'create', 'uses' => 'Masjid\MasjidController@majidProfileImageUpload'));

        #MajidList
        Route::get('/masjid/registration/list', array('as' => 'Masjid Registration List', 'task' => 'view', 'uses' => 'Masjid\MasjidController@masjidRegistrationList'));

        #masjid Delete
        Route::get('/masjid/delete/{masjid_id}', array('as' => 'Masjid Survey Delete', 'task' => 'delete', 'uses' => 'Masjid\MasjidController@majidInformationRemove'));

        #Masjid Detail
        Route::get('/masjid/details/information/{encrypt_masjid_id}', array('as' => 'Masjid Details Information', 'task' => 'view', 'uses' => 'Masjid\MasjidController@masjidInformationDetails'));


        #Report
        Route::get('/masjid/survey-reports', array('as' => 'MasjidSurveyReports', 'task' => 'view', 'uses' => 'Masjid\MasjidController@masjidSurveyReportPage'));

        #logout
        Route::get('auth/logout/{email}', array('as' => 'Logout', 'task' => 'view', 'uses' => 'SystemAuthController@authLogout'));

        #UserManagement
        Route::get('/user/management', array('as' => 'User Management', 'task' => 'view', 'uses' => 'AdminController@UserManagement'));
        #CreateUser
        Route::post('/user/create', array('as' => 'Create User', 'task' => 'create', 'uses' => 'AdminController@CreateUser'));
        #ChangeUserStatus
        Route::get('/change/user/status/{user_id}/{status}', array('as' => 'Change User Status', 'task' => 'edit', 'uses' => 'AdminController@changeUserStatus'));
        #UpdatePermission
        Route::post('/assign/permissions', array('as' => 'Assign Permissions to Role', 'task' => 'edit', 'uses' => 'PermissionController@assignPermissionsToRole'));

        #UserManagement
        Route::get('/user/profile/remove/{user_id}', array('as' => 'User Profile Remove', 'task' => 'delete', 'uses' => 'AdminController@userProfileRemovefromPanel'));


    });

});

Route::group(['prefix' => 'admin-staff', 'middleware' => ['auth']], function () {

    #############################
    ## Admin-staff Middleware
    #############################

    Route::group(['channel' => 'admin-staff', 'middleware' => ['is_role', 'is_permission']], function () {

        Route::get('/dashboard', array('as' => 'Dashboard', 'task' => 'view', 'uses' => 'AdminController@AdminAndStaffindex'));
        /*################
        # Profile
        ##################*/
        Route::get('/my/profile', array('as' => 'Profile', 'task' => 'view', 'uses' => 'AdminController@Profile'));
        Route::post('/profile/update', array('as' => 'Profile Update', 'task' => 'edit', 'uses' => 'AdminController@ProfileUpdate'));
        Route::post('/profile/image/update', array('as' => 'Profile Image Update', 'task' => 'edit', 'uses' => 'AdminController@ProfileImageUpdate'));
        Route::post('/profile/change/password', array('as' => 'User Change Password', 'task' => 'edit', 'uses' => 'AdminController@UserChangePassword'));

        #logout
        Route::get('auth/logout/{email}', array('as' => 'Logout', 'task' => 'view', 'uses' => 'SystemAuthController@authLogout'));

        #MajidList
        Route::get('/masjid/registration/list', array('as' => 'Masjid Registration List', 'task' => 'view', 'uses' => 'Masjid\MasjidController@masjidRegistrationList'));

        #Masjid Detail
        Route::get('/masjid/details/information/{encrypt_masjid_id}', array('as' => 'Masjid Details Information', 'task' => 'view', 'uses' => 'Masjid\MasjidController@masjidInformationDetails'));


        #Report
        Route::get('/masjid/survey-reports', array('as' => 'MasjidSurveyReports', 'task' => 'view', 'uses' => 'Masjid\MasjidController@masjidSurveyReportPage'));

        #UserManagement
        Route::get('/user/management', array('as' => 'User Management', 'task' => 'view', 'uses' => 'AdminController@UserManagement'));
        #CreateUser
        Route::post('/user/create', array('as' => 'Create User', 'task' => 'create', 'uses' => 'AdminController@CreateUser'));
        #ChangeUserStatus
        Route::get('/change/user/status/{user_id}/{status}', array('as' => 'Change User Status', 'task' => 'edit', 'uses' => 'AdminController@changeUserStatus'));
        #UpdatePermission
        Route::post('/assign/permissions', array('as' => 'Assign Permissions to Role', 'task' => 'edit', 'uses' => 'PermissionController@assignPermissionsToRole'));

        #UserManagement
        Route::get('/user/profile/remove/{user_id}', array('as' => 'User Profile Remove', 'task' => 'delete', 'uses' => 'AdminController@userProfileRemovefromPanel'));

    });
});

//Route::group(['prefix' => 'survey-staff', 'middleware' => ['auth']], function () {

    #############################
    ## Survey-staff Middleware
    #############################

    Route::group(['prefix' => 'survey-staff','channel' => 'survey-staff', 'middleware' => ['auth','is_role', 'is_permission']], function () {

        Route::get('/dashboard', array('as' => 'Dashboard', 'task' => 'view', 'uses' => 'AdminController@surveyStaffIndex'));
        /*################
        # Profile
        ##################*/
        Route::get('/my/profile', array('as' => 'Profile', 'task' => 'view', 'uses' => 'AdminController@Profile'));
        Route::post('/profile/update', array('as' => 'Profile Update', 'task' => 'edit', 'uses' => 'AdminController@ProfileUpdate'));
        Route::post('/profile/image/update', array('as' => 'Profile Image Update', 'task' => 'edit', 'uses' => 'AdminController@ProfileImageUpdate'));
        Route::post('/profile/change/password', array('as' => 'User Change Password', 'task' => 'edit', 'uses' => 'AdminController@UserChangePassword'));

        #logout
        Route::get('auth/logout/{email}', array('as' => 'Logout', 'task' => 'view', 'uses' => 'SystemAuthController@authLogout'));

        #MasjidAdd
        Route::get('/masjid/registration', array('as' => 'Masjid Registration', 'task' => 'view', 'uses' => 'Masjid\MasjidController@masjidRegistrationPage'));
        Route::post('/masjid/registration', array('as' => 'Masjid Registration', 'task' => 'create', 'uses' => 'Masjid\MasjidController@masjidRegistrationSubmit'));
        Route::get('/masjid/survey/questions/{encrypt_masjid_id}', array('as' => 'Masjid Survey Questions', 'task' => 'create', 'uses' => 'Masjid\MasjidController@masjidSurveyQuestionPage'));
        Route::post('/masjid/survey/questions/{encrypt_masjid_id}', array('as' => 'Masjid Survey Questions', 'task' => 'create', 'uses' => 'Masjid\MasjidController@masjidSurveyQuestionSubmit'));
        Route::post('/masjid/survey/image-upload/{encrypt_masjid_id}', array('as' => 'Masjid Survey Image', 'task' => 'create', 'uses' => 'Masjid\MasjidController@majidProfileImageUpload'));

        #MajidList
        Route::get('/masjid/registration/list', array('as' => 'Masjid Registration List', 'task' => 'view', 'uses' => 'Masjid\MasjidController@masjidRegistrationList'));

        #Masjid Detail
        Route::get('/masjid/details/information/{encrypt_masjid_id}', array('as' => 'Masjid Details Information', 'task' => 'view', 'uses' => 'Masjid\MasjidController@masjidInformationDetails'));

    });
//});


#####################
## General Middleware
######################

Route::group(['middleware' => ['auth']], function () {
    Route::post('/expo-token', array('as' => 'expo', 'uses' => 'OrderController@getExpoToken'));
//download pdf
    Route::get('/downloadPDF/{order_id}', array('task' => 'create', 'uses' => 'OrderController@downloadPDF'));
    Route::get('/download-pdf/{order_id}', array('task' => 'create', 'uses' => 'OrderController@downloadPDFItem'));

//get all notification
    Route::get('/get-notification', array('task' => 'view', 'uses' => 'AdminController@getAllNotification'));
    Route::get('/notification', array('task' => 'view', 'uses' => 'AdminController@notificationIndex'));
    Route::post('/notification-json-list', array('task' => 'view', 'uses' => 'AdminController@getNotificationJsonList'));

//monthly sales chart
    Route::get('/get-monthly-sale', array('task' => 'view', 'uses' => 'AdminController@monthlySalesChart'));
    Route::get('/partner-wise-order', array('task' => 'view', 'uses' => 'AdminController@getPartnerWiseOrder'));

//service business
    Route::post('/update-schedule-details', array('as' => 'Update Business Hour Schedule', 'task' => 'edit', 'uses' => 'PartnerBusinessHourController@updateDetails'));
    Route::get('/delete-schedule-details/{id}', array('as' => 'Delete Business Hour Schedule', 'task' => 'view', 'uses' => 'PartnerBusinessHourController@deleteDetails'));

});


/*################
# Partner Group
##################*/

Route::group(['prefix' => 'partner'], function () {

    #PartnerPassWordSet
    Route::get('auth/email/{user_id}/verify', array('as' => 'New Password Submit', 'uses' => 'SystemAuthController@EmailVerificationPage'));
    Route::post('auth/email/{user_id}/verify', array('as' => 'New Password Submit', 'uses' => 'SystemAuthController@EmailUpdateNewPassword'));

    Route::group(['channel' => 'partner', 'middleware' => ['is_role', 'is_permission']], function () {
        //Goes Partner Route

        #partner service create, edit, view, delete url
        Route::get('/services', array('as' => 'Service List', 'task' => 'view', 'uses' => 'PartnerController@partnerService'));
        Route::post('/service-list', array('as' => 'Show all Services', 'task' => 'view', 'uses' => 'PartnerController@getServiceData'));
        Route::get('/service-create', array('as' => 'Create Service Product', 'task' => 'view', 'uses' => 'PartnerController@partnerServiceAddHtml'));
        Route::post('/save-service-item', array('as' => 'Save Service Product', 'task' => 'create', 'uses' => 'PartnerController@partnerServiceStore'));
        Route::get('/edit-service/{service_item_id}', array('as' => 'Edit Service Product', 'task' => 'view', 'uses' => 'PartnerController@partnerServiceEditHtml'));
        Route::post('/update-service', array('as' => 'Update Service Product', 'task' => 'edit', 'uses' => 'PartnerController@updatePartnerServiceItem'));
        Route::get('/cat-service-list/{category_id}', array('as' => 'Category wise service', 'task' => 'view', 'uses' => 'PartnerController@getCatWiseServiceList'));

        #UserManagement
        Route::get('/user/management', array('as' => 'User Management', 'task' => 'view', 'uses' => 'PartnerController@UserManagement'));
        #CreateUser
        Route::post('/user/create', array('as' => 'Create User', 'task' => 'create', 'uses' => 'PartnerController@CreateUser'));
        #ChangeUserStatus
        Route::get('/change/user/status/{user_id}/{status}', array('as' => 'Change User Status', 'task' => 'edit', 'uses' => 'PartnerController@changeUserStatus'));
        #UpdatePermission
        Route::post('/assign/permissions', array('as' => 'Assign Permissions to Role', 'task' => 'edit', 'uses' => 'PermissionController@partnerAssignPermissionsToRole'));

        #order url
        Route::get('/service/order', array('as' => 'Order List', 'task' => 'view', 'uses' => 'OrderController@partnerOrderindex'));
        Route::post('/service/order-json-list', array('as' => 'Order Json List', 'task' => 'view', 'uses' => 'OrderController@getPartnerOrderJsonList'));

        #DiscountSettings
        Route::get('/partner/discount/list', array('as' => 'Discount List', 'task' => 'view', 'uses' => 'DiscountController@PartnerDiscountList'));
        Route::post('/partner/ajax/discount/list', array('as' => 'Partner Discount List', 'task' => 'view', 'uses' => 'DiscountController@PartnerAjaxDiscountList'));
        Route::post('/partner/discount/list', array('as' => 'Discount List', 'task' => 'create', 'uses' => 'DiscountController@PartnerDiscountAdd'));
        Route::get('/partner/discount/edit/{id}', array('as' => 'Discount Edit', 'task' => 'edit', 'uses' => 'DiscountController@PartnerDiscountEdit'));
        Route::post('/partner/discount/edit/{id}', array('as' => 'Discount Edit', 'task' => 'edit', 'uses' => 'DiscountController@PartnerDiscountUpdate'));
        Route::get('/partner/ajax/discount/delete/{id}', array('as' => 'Discount Delete', 'task' => 'delete', 'uses' => 'DiscountController@PartnerAjaxDiscountDelete'));

        Route::get('/partner/service/discount/list', array('as' => 'Service Discount List', 'task' => 'view', 'uses' => 'DiscountController@ServiceDiscountList'));
        Route::get('/partner/service/ajax/discount-type-list/{discount_type}', array('as' => 'Service Discount Type List', 'task' => 'view', 'uses' => 'DiscountController@AjxServiceDiscountTypeList'));
        Route::post('/partner/service/discount/list', array('as' => 'Service Discount List', 'task' => 'create', 'uses' => 'DiscountController@ServiceDiscountAdd'));
        Route::post('/partner/ajax/service/discount/list', array('as' => 'Service Ajax Discount List', 'task' => 'view', 'uses' => 'DiscountController@AjaxServiceDiscountList'));
        Route::get('/partner/service/discount/edit/{id}', array('as' => 'Service Discount Edit', 'task' => 'edit', 'uses' => 'DiscountController@ServiceDiscountEdit'));
        Route::post('/partner/service/discount/edit/{id}', array('as' => 'Service Discount Edit', 'task' => 'edit', 'uses' => 'DiscountController@ServiceDiscountUpdate'));
        Route::get('/partner/ajax/service/discount/delete/{id}', array('as' => 'Service Discount Delete', 'task' => 'delete', 'uses' => 'DiscountController@ServiceAjaxDiscountDelete'));

        //time management / Business hour
        Route::get('/schedule', array('as' => 'Business Hour Schedule', 'task' => 'view', 'uses' => 'PartnerBusinessHourController@index'));
        Route::post('/save-schedule', array('as' => 'Save Business Hour Schedule', 'task' => 'create', 'uses' => 'PartnerBusinessHourController@store'));
        Route::get('/view-schedule/{id}', array('as' => 'View Business Hour Schedule', 'task' => 'view', 'uses' => 'PartnerBusinessHourController@view'));
//        Route::post('/update-schedule-details',array('as'=>'Update Business Hour Schedule', 'task' => 'edit' , 'uses' =>'PartnerBusinessHourController@updateDetails'));
//        Route::get('/delete-schedule-details/{id}',array('as'=>'Delete Business Hour Schedule', 'task' => 'view' , 'uses' =>'PartnerBusinessHourController@deleteDetails'));


    });


});


/*#######################
## Luminor Payment Redirect
#########################*/

Route::group(['prefix' => '/payment'], function () {
    Route::get('/checkout/redirect', array('as' => 'CheckoutRedirect', 'uses' => 'APIPaymentController@getOrderPaymentRedirect'));
});

#PusherSampleROute
Route::get('/pusher/data', array('as' => 'Pusher Data', 'uses' => 'APIPushNotifyController@pusherDataViewer'));
Route::get('/pusher/trigger', array('as' => 'Pusher Trigger', 'uses' => 'APIPushNotifyController@pusherDataTrigger'));

/*#######################
## Accounts
#########################*/

Route::group(['prefix' => 'accounts'], function () {
    //Route::get('/dashboard2',array('as'=>'Dashboard' ,'task' => 'view' , 'uses' =>'AdminController@index'));
    Route::group(['channel' => 'accounts', 'middleware' => ['is_role', 'is_permission']], function () {

        #Service configuration route
        Route::get('/services', array('as' => 'Service List', 'task' => 'view', 'uses' => 'ServiceCatalogueController@index'));
        Route::get('/services-catalogue/', array('as' => 'Service Catalogue', 'task' => 'view', 'uses' => 'ServiceCatalogueController@serviceCatalogueIndex'));
        Route::get('/services-catalogue-edit/{service_catalogue_id}', array('as' => 'Service Catalogue Edit', 'task' => 'view', 'uses' => 'ServiceCatalogueController@serviceCatalogueEdit'));
        Route::get('/create-service-item', array('as' => 'Create Service', 'task' => 'view', 'uses' => 'ServiceCatalogueController@serviceAddView'));
        Route::get('/service-auto-suggestion', array('as' => 'Suggested Service', 'task' => 'view', 'uses' => 'ServiceCatalogueController@getAllServiceList'));
        Route::post('/update-service', array('as' => 'Update Service item', 'task' => 'edit', 'uses' => 'ServiceCatalogueController@updateServiceItem'));
        Route::post('/save-service-item', array('as' => 'Save Service Item', 'task' => 'create', 'uses' => 'ServiceCatalogueController@storeServiceItem'));
        Route::post('/save-service', array('as' => 'Save Service', 'task' => 'create', 'uses' => 'ServiceCatalogueController@storeService'));
        Route::post('/service-list', array('as' => 'Show all Services', 'task' => 'view', 'uses' => 'ServiceCatalogueController@getServiceData'));
        Route::post('/service-catalogue-list', array('as' => 'Show all Services catalogue', 'task' => 'view', 'uses' => 'ServiceCatalogueController@getServiceCatalougeData'));
        Route::get('/get-service/{service_item_id}', array('as' => 'Service item detail', 'task' => 'view', 'uses' => 'ServiceCatalogueController@getServiceById'));
        Route::get('/catalogue-delete/{service_id}', array('as' => 'Delete Service Catalogue', 'task' => 'delete', 'uses' => 'ServiceCatalogueController@deleteServiceCatalogue'));
        Route::post('/update-catalogue-status', array('as' => 'Update Service Catalogue status', 'task' => 'edit', 'uses' => 'ServiceCatalogueController@updateCatalogueStatus'));

        #AllCoustomerList
        Route::get('/customer/list', array('as' => 'Customer List', 'task' => 'view', 'uses' => 'AdminController@getAllCustomerList'));
        Route::get('/change/user/status/{user_id}/{status}', array('as' => 'Change User Status', 'task' => 'edit', 'uses' => 'AdminController@changeUserStatus'));
        Route::get('/user/profile/remove/{user_id}', array('as' => 'User Profile Remove', 'task' => 'delete', 'uses' => 'AdminController@userProfileRemovefromPanel'));

        ##ServicePartner
        Route::get('/service/partner/list', array('as' => 'Service Tasker List', 'task' => 'view', 'uses' => 'PartnerController@PartnerList'));
        Route::get('/service/partner/view/{partner_id}', array('as' => 'Tasker Details with Services list', 'task' => 'view', 'uses' => 'PartnerController@partnerView'));
        Route::get('/service/partner/edit/{partner_id}', array('as' => 'Service Tasker Edit', 'task' => 'view', 'uses' => 'PartnerController@PartnerEditPage'));
        Route::post('/service/partner/edit/{partner_id}', array('as' => 'Service Tasker Edit', 'task' => 'edit', 'uses' => 'PartnerController@PartnerUpdate'));
        Route::get('/service/partner/delete/{partner_id}', array('as' => 'Service Tasker Delete', 'task' => 'delete', 'uses' => 'PartnerController@PartnerDelete'));
        Route::get('/service/partner/create-service-item/{partner_id}', array('as' => 'Create Service', 'task' => 'view', 'uses' => 'PartnerController@serviceAddView'));
        Route::get('/service/partner/status-{changes}/id-{partner_id}', array('as' => 'Service Tasker Status change', 'task' => 'edit', 'uses' => 'PartnerController@PartnerStatusChange'));
        Route::get('/service/partner/verification-docs/id-{partner_id}', array('as' => 'Service Tasker Verification docs', 'task' => 'edit', 'uses' => 'PartnerController@getVerificationLists'));
        Route::post('/service/partner/verification-docs/status-update', array('as' => 'Service Tasker Verification status update', 'task' => 'edit', 'uses' => 'PartnerController@verifyDocStatus'));
        Route::get('/service/column-enum/list/{columnNam}', array('as' => 'Service Tasker List', 'task' => 'view', 'uses' => 'PartnerController@getEnumValues'));


        #order url
        Route::get('/service/partner/order', array('as' => 'Order List', 'task' => 'view', 'uses' => 'OrderController@index'));
        Route::post('/service/partner/order-json-list', array('as' => 'Order Json List', 'task' => 'view', 'uses' => 'OrderController@getOrderJsonList'));
        Route::get('/service/partner/order-key/{search_type}', array('as' => 'Partner List', 'task' => 'view', 'uses' => 'OrderController@getSearchKeyData'));

        #WithdrawalManage
        Route::get('/withdrawal/transaction/list', array('as' => 'Withdrawal Tran List', 'task' => 'view', 'uses' => 'AccountsManageController@requestWithdrawalTransactionList'));
        Route::get('/withdrawal/transaction/details/{tran_id}', array('as' => 'Withdrawal Tran Details', 'task' => 'view', 'uses' => 'AccountsManageController@requestWithdrawalTransactionDetails'));
        Route::get('/withdrawal/transaction/update-status/id-{tran_id}/status-{status}', array('as' => 'Withdrawal Tran Status Update', 'task' => 'edit', 'uses' => 'AccountsManageController@requestWithdrawalTransactionStatusUpdate'));
        Route::post('/withdrawal/transaction/reject', array('as' => 'Withdrawal Tran Reject', 'task' => 'edit', 'uses' => 'AccountsManageController@withdrawalTransactionReject'));

        #Balanence
        Route::get('/app-wallet/transaction/list', array('as' => 'APP Balance Tran List', 'task' => 'view', 'uses' => 'AccountsManageController@appWalletBalanceTransactionList'));
    });
});


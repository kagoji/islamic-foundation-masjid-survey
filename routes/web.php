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

    #GetJsonData
    $districts_data = file_get_contents(base_path('resources/json/bd-districts.json'));
    $upazilas_data = file_get_contents(base_path('resources/json/bd-upazilas.json'));
    $districts_list = json_decode($districts_data);
    $upazilas_list = json_decode($upazilas_data);

   print_r($districts_data);

    if(isset($districts_list->districts) && count($districts_list->districts)>0) {

        echo "DDDD";

        $now = date('Y-m-d H:i:s');
        #DistrictLADD
        foreach ($districts_list->districts as $districts) {

            $district_add = new \App\Model\District();
            $district_add->district_name = $districts->name;
            $district_add->district_bn_name = $districts->bn_name;
            $district_add->district_code = str_pad($districts->id, 2, '0', STR_PAD_LEFT);;
            $district_add->save();
        }

        echo "END
        ";
    }






});

/*################
# Multi Group
##################*/

$groups = ['admin', 'admin-staff','survey-staff'];


        #Login
        Route::get('/', array('as' => 'signin', 'task' => 'view', 'uses' => 'SystemAuthController@authLogin'));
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

Route::group(['prefix' => 'admin','middleware' => ['auth']], function () {

	##################
	## Admin Middleware
	##################

	Route::group(['channel'=>'admin','middleware' => ['is_role','is_permission']], function () {
		//Goes Admin Route
        Route::get('/dashboard', array('as' => 'Dashboard', 'task' => 'view', 'uses' => 'AdminController@index'));


        #MasjidAdd
        Route::get('/masjid/registration', array('as' => 'Masjid Registration', 'task' => 'view', 'uses' => 'Masjid\MasjidController@masjidRegistrationPage'));
        Route::post('/masjid/registration', array('as' => 'Masjid Registration', 'task' => 'create', 'uses' => 'Masjid\MasjidController@masjidRegistrationSubmit'));
        Route::get('/masjid/survey/questions/{encrypt_masjid_id}', array('as' => 'Masjid Survey Questions', 'task' => 'create', 'uses' => 'Masjid\MasjidController@masjidSurveyQuestionPage'));
        Route::post('/masjid/survey/questions/{encrypt_masjid_id}', array('as' => 'Masjid Survey Questions', 'task' => 'create', 'uses' => 'Masjid\MasjidController@masjidSurveyQuestionSubmit'));



        #logout
        Route::get('auth/logout/{email}', array('as' => 'Logout', 'task' => 'view', 'uses' => 'SystemAuthController@authLogout'));
		#UserManagement
		Route::get('/user/management',array('as'=>'User Management' , 'task'=>'view', 'uses' =>'AdminController@UserManagement'));
		#CreateUser
		Route::post('/user/create',array('as'=>'Create User' ,'task'=>'create', 'uses' =>'AdminController@CreateUser'));
		#ChangeUserStatus
		Route::get('/change/user/status/{user_id}/{status}',array('as'=>'Change User Status' ,'task' => 'edit', 'uses' =>'AdminController@changeUserStatus'));
		#UpdatePermission
		Route::post('/assign/permissions',array('as'=>'Assign Permissions to Role' ,'task' => 'edit', 'uses' =>'PermissionController@assignPermissionsToRole'));

        #UserManagement
        Route::get('/user/profile/remove/{user_id}',array('as'=>'User Profile Remove' , 'task'=>'delete', 'uses' =>'AdminController@userProfileRemovefromPanel'));
        #AllCoustomerList
        Route::get('/customer/list',array('as'=>'Customer List' , 'task'=>'view', 'uses' =>'AdminController@getAllCustomerList'));

		##AttributeClass
		Route::get('/service/attribute-class/create', array('as' => 'Service Attribute Class', 'task'=>'view','uses' => 'AttributeManageController@AttributeClassCreate'));
		Route::post('/service/attribute-class/create', array('as' => 'Service Attribute Class','task'=>'create', 'uses' => 'AttributeManageController@AttributeClassSave'));
		Route::get('/service/attribute-class/edit/{class_id}', array('as' => 'Service Attribute Class Edit', 'task' => 'edit', 'uses' => 'AttributeManageController@AttributeClassEditPage'));
		Route::post('/service/attribute-class/edit/{class_id}', array('as' => 'Service Attribute Class Edit','task' => 'edit',  'uses' => 'AttributeManageController@AttributeClassUpdate'));
		Route::get('/service/attribute-class/delete/{class_id}', array('as' => 'Service Attribute Class Delete', 'uses' => 'AttributeManageController@AttributeClassDelete'));


		#AttributeType
		Route::get('/service/attribute-type/create',array('as'=>'Service Attribute Type' ,'task' => 'view' , 'uses' =>'AttributeManageController@AttributeTypeCreate'));
		Route::post('/service/attribute-type/create',array('as'=>'Service Attribute Type' , 'task' => 'create' ,'uses' =>'AttributeManageController@AttributeTypeSave'));
		Route::get('/service/attribute-type/edit/{type_id}',array('as'=>'Service Attribute Type Edit' , 'task' => 'edit','uses' =>'AttributeManageController@AttributeTypeEdit'));
		Route::post('/service/attribute-type/edit/{type_id}',array('as'=>'Service Attribute Type Edit' ,'task' => 'edit', 'uses' =>'AttributeManageController@AttributeTypeUpdate'));
		Route::get('/service/attribute-type/delete/{type_id}',array('as'=>'Service Attribute Type Delete' , 'task' => 'delete','uses' =>'AttributeManageController@AttributeTypeDelete'));

		#AttributeAssign
		Route::get('/service/attribute-values/create',array('as'=>'Service Attribute Values' ,'task' => 'view' , 'uses' =>'AttributeManageController@AttributeValuesCreate'));
		Route::post('/service/attribute-values/create',array('as'=>'Service Attribute Values' , 'task' => 'create','uses' =>'AttributeManageController@AttributeValuesSave'));
		Route::get('/service/attribute-values/edit/{values_id}',array('as'=>'Service Attribute Values Edit' ,'task' => 'edit', 'uses' =>'AttributeManageController@AttributeValuesEdit'));
		Route::post('/service/attribute-values/edit/{values_id}',array('as'=>'Service Attribute Values Edit' , 'task' => 'edit','uses' =>'AttributeManageController@AttributeValuesUpdate'));
		Route::get('/service/attribute-values/delete/{values_id}',array('as'=>'Service Attribute Values Delete' , 'task' => 'delete','uses' =>'AttributeManageController@AttributeValuesDelete'));

		Route::get('/ajax/attribute/types/{attribute_class_id}',array('as'=>'Ajax Attribute Types' , 'task' => 'create','uses' =>'AttributeManageController@AjaxAttributeTypes'));

		##ServicePartner
		//Route::get('/service/partner/create',array('as'=>'Service Partner' , 'task' => 'view', 'uses' =>'PartnerController@PartnerCreate'));
		Route::get('/service/partner/list',array('as'=>'Service Tasker List' , 'task' => 'view', 'uses' =>'PartnerController@PartnerList'));
		Route::get('/service/partner/view/{partner_id}',array('as'=>'Tasker Details with Services list', 'task' => 'view' , 'uses' =>'PartnerController@partnerView'));
		Route::post('/service/partner/create',array('as'=>'Service Tasker Create', 'task' => 'create' , 'uses' =>'PartnerController@PartnerSave'));
		Route::get('/service/partner/edit/{partner_id}',array('as'=>'Service Tasker Edit', 'task' => 'view' , 'uses' =>'PartnerController@PartnerEditPage'));
		Route::post('/service/partner/edit/{partner_id}',array('as'=>'Service Tasker Edit' , 'task' => 'edit', 'uses' =>'PartnerController@PartnerUpdate'));
		Route::get('/service/partner/delete/{partner_id}',array('as'=>'Service Tasker Delete' , 'task' => 'delete', 'uses' =>'PartnerController@PartnerDelete'));
		Route::get('/service/partner/create-service-item/{partner_id}',array('as'=>'Create Service' , 'task' => 'view', 'uses' =>'PartnerController@serviceAddView'));
        Route::get('/service/partner/status-{changes}/id-{partner_id}',array('as'=>'Service Tasker Status change' , 'task' => 'edit', 'uses' =>'PartnerController@PartnerStatusChange'));
        Route::get('/service/partner/verification-docs/id-{partner_id}',array('as'=>'Service Tasker Verification docs' , 'task' => 'edit', 'uses' =>'PartnerController@getVerificationLists'));
        Route::post('/service/partner/verification-docs/status-update',array('as'=>'Service Tasker Verification status update' , 'task' => 'edit', 'uses' =>'PartnerController@verifyDocStatus'));
        Route::get('/service/column-enum/list/{columnNam}',array('as'=>'Service Tasker List' , 'task' => 'view', 'uses' =>'PartnerController@getEnumValues'));

		#Service configuration route
		Route::get('/services',array('as'=>'Service List' , 'task' => 'view',  'uses' =>'ServiceCatalogueController@index'));
		Route::get('/services-catalogue/',array('as'=>'Service Catalogue' , 'task' => 'view', 'uses' =>'ServiceCatalogueController@serviceCatalogueIndex'));
		Route::get('/services-catalogue-edit/{service_catalogue_id}',array('as'=>'Service Catalogue Edit', 'task' => 'view' , 'uses' =>'ServiceCatalogueController@serviceCatalogueEdit'));
		Route::get('/create-service-item',array('as'=>'Create Service' , 'task' => 'view', 'uses' =>'ServiceCatalogueController@serviceAddView'));
		Route::get('/service-auto-suggestion',array('as'=>'Suggested Service' , 'task' => 'view', 'uses' =>'ServiceCatalogueController@getAllServiceList'));
		Route::post('/update-service', array('as'=>'Update Service item', 'task' => 'edit' ,'uses' => 'ServiceCatalogueController@updateServiceItem'));
		Route::post('/save-service-item', array('as'=>'Save Service Item', 'task' => 'create' ,'uses' => 'ServiceCatalogueController@storeServiceItem'));
		Route::post('/save-service', array('as'=>'Save Service', 'task' => 'create' ,'uses' => 'ServiceCatalogueController@storeService'));
		Route::post('/service-list', array('as'=>'Show all Services', 'task' => 'view' ,'uses' => 'ServiceCatalogueController@getServiceData'));
		Route::post('/service-catalogue-list', array('as'=>'Show all Services catalogue', 'task' => 'view' ,'uses' => 'ServiceCatalogueController@getServiceCatalougeData'));
		Route::get('/get-service/{service_item_id}', array('as'=>'Service item detail', 'task' => 'view' ,'uses' => 'ServiceCatalogueController@getServiceById'));
		Route::get('/catalogue-delete/{service_id}', array('as'=>'Delete Service Catalogue', 'task' => 'delete' ,'uses' => 'ServiceCatalogueController@deleteServiceCatalogue'));
		Route::post('/update-catalogue-status', array('as'=>'Update Service Catalogue status', 'task' => 'edit' ,'uses' => 'ServiceCatalogueController@updateCatalogueStatus'));


		#Categories
		Route::get('/category',array('as'=>'Category' , 'task' => 'view', 'uses' =>'CategoryController@index'));
		Route::get('/ajax/category-list',array('as'=>'Category Ajax' , 'task' => 'view', 'uses' =>'CategoryController@ajaxCategoryList'));
		Route::post('/category/store',array('as'=>'Store Category' , 'task' => 'create', 'uses' =>'CategoryController@store'));
		Route::post('/category/delete',array('as'=>'Delete Category' , 'task' => 'delete', 'uses' =>'CategoryController@destroy'));
		Route::get('/category/edit/{id}',array('as'=>'Edit Category' , 'task' => 'edit', 'uses' =>'CategoryController@edit'));
		Route::put('/category/update',array('as'=>'update Category' , 'task' => 'edit', 'uses' =>'CategoryController@update'));
		Route::get('/category/view/{id}',array('as'=>'View Category' , 'task' => 'view', 'uses' =>'CategoryController@show'));
		Route::post('/category/category-sort',array('as'=>'Update Category' , 'task' => 'edit', 'uses' =>'CategoryController@categorySort'));

		## User Roles
		Route::get('/roles', array('as'=>'Roles' , 'task' => 'view', 'uses' =>'RolesController@index'));
		Route::get('/ajax/role-list', array('as'=>'Roles', 'task' => 'view', 'uses' =>'RolesController@ajaxRolesListing'));
		Route::post('/roles/store', array('as'=>'Role', 'task' => 'create', 'uses' =>'RolesController@store'));
		Route::get('/roles/edit/{id}', array('as'=>'Role' ,'task' => 'edit', 'uses' =>'RolesController@edit_role'));
		Route::put('/roles/update', array('as'=>'Role' ,'task' => 'create', 'uses' =>'RolesController@update'));
		Route::get('/roles/delete/{id}', array('as'=>'Role','task' => 'delete', 'uses' =>'RolesController@destroy'));

		## Roles with Permissions
		Route::get('/permissions', array('as'=>'Permissions', 'task' => 'view', 'uses' =>'PermissionController@index'));
		Route::post('/permissions/store', array('as'=>'Permissions', 'task' => 'create', 'uses' =>'PermissionController@store'));
		Route::get('/ajax/permission-list', array('as'=>'Permissions', 'task' => 'view', 'uses' =>'PermissionController@ajaxPermissionList'));
		Route::get('/permissions/edit/{id}', array('as'=>'Permissions', 'task' => 'edit', 'uses' =>'PermissionController@edit'));
		Route::put('/permissions/update', array('as'=>'Permissions', 'task' => 'edit', 'uses' =>'PermissionController@update'));
		Route::get('/permissions/delete/{id}', array('as'=>'Permissions', 'task' => 'delete', 'uses' =>'PermissionController@destroy'));

		#order url
		Route::get('/service/partner/order', array('as'=>'Order List', 'task' => 'view', 'uses' =>'OrderController@index'));
		Route::post('/service/partner/order-json-list', array('as'=>'Order Json List', 'task' => 'view', 'uses' =>'OrderController@getOrderJsonList'));
        Route::get('/service/partner/order-key/{search_type}', array('as'=>'Partner List', 'task' => 'view', 'uses' =>'OrderController@getSearchKeyData'));
//        Route::get('/service/partner/', array('as'=>'Partner List', 'task' => 'view', 'uses' =>'OrderController@getSearchKeyData'));
        #order url for customer
        Route::get('/service/customer/{customer_id}/order', array('as'=>'Order List', 'task' => 'view', 'uses' =>'OrderController@customerOrderIndex'));
        Route::post('/service/partner/customer-order-json-list/{customer_id}', array('as'=>'Order Json List', 'task' => 'view', 'uses' =>'OrderController@getCustomerOrderJsonList'));

        Route::get('/service/customer/{customer_id}/order-history/{order_id}', array('as'=>'Order details', 'task' => 'view', 'uses' =>'OrderController@customersAllOrderDetails'));


        #SettingsMeta
		Route::get('/service/settings-meta/list', array('as'=>'Settings Meta List', 'task' => 'view', 'uses' =>'SettingController@settingsMetaList'));
		Route::post('/service/settings-meta/list', array('as'=>'Settings Meta Create', 'task' => 'create', 'uses' =>'SettingController@settingsMetaInsert'));
		Route::post('/ajax/settings-meta/list', array('as'=>'Ajax Settings Meta List', 'task' => 'view', 'uses' =>'SettingController@ajaxSettingsMetaList'));

		Route::get('/service/settings-meta/edit/{id}', array('as'=>'Settings Meta Edit', 'task' => 'edit', 'uses' =>'SettingController@settingsMetaEditPage'));
		Route::post('/service/settings-meta/edit/{id}', array('as'=>'Settings Meta Edit', 'task' => 'edit', 'uses' =>'SettingController@settingsMetaUpdate'));
		Route::get('/ajax/settings-meta/delete/{setting_id}', array('as'=>'Ajax Settings Meta Delete', 'task' => 'delete', 'uses' =>'SettingController@ajaxSettingsMetaDelete'));

		//tax calculate
        Route::get('/get-price-settings', array('task' => 'view', 'uses' => 'PartnerController@calculateTaxCommission'));


        //time management / Business hour
        Route::get('/schedule',array('as'=>'Business Hour Schedule', 'task' => 'view' , 'uses' =>'PartnerBusinessHourController@adminIndex'));
        Route::post('/save-schedule',array('as'=>'Save Business Hour Schedule', 'task' => 'create' , 'uses' =>'PartnerBusinessHourController@adminStore'));
        Route::post('/save-selected-schedule',array('as'=>'Save Business Hour Schedule', 'task' => 'create' , 'uses' =>'PartnerBusinessHourController@adminRandomStore'));
        Route::get('/view-schedule/{id}',array('as'=>'View Business Hour Schedule', 'task' => 'view' , 'uses' =>'PartnerBusinessHourController@adminView'));
//        Route::post('/update-schedule-details',array('as'=>'Update Business Hour Schedule', 'task' => 'edit' , 'uses' =>'PartnerBusinessHourController@updateDetails'));
//        Route::get('/delete-schedule-details/{id}',array('as'=>'Delete Business Hour Schedule', 'task' => 'view' , 'uses' =>'PartnerBusinessHourController@deleteDetails'));


		#Advert
		// price plan
		Route::get('/price-plan',array('as'=>'Advertise Management' , 'task' => 'view', 'uses' =>'AdController@pricePlanindex'));
		Route::get('/ajax/price-plan-list',array('as'=>'Advertise Management' , 'task' => 'view', 'uses' =>'AdController@ajaxpricePlanList'));
		Route::post('/price-plan/store',array('as'=>'Advertise Management' , 'task' => 'create', 'uses' =>'AdController@pricePlanstore'));
		Route::post('/price-plan/delete',array('as'=>'Advertise Management' , 'task' => 'delete', 'uses' =>'AdController@pricePlandestroy'));
		Route::get('/price-plan/edit/{id}',array('as'=>'Advertise Management' , 'task' => 'edit', 'uses' =>'AdController@pricePlanedit'));
		Route::put('/price-plan/update',array('as'=>'Advertise Management' , 'task' => 'edit', 'uses' =>'AdController@pricePlanupdate'));
		Route::get('/price-plan/view/{id}',array('as'=>'Advertise Management' , 'task' => 'view', 'uses' =>'AdController@pricePlanshow'));

		// ad
		Route::get('/ad',array('as'=>'Advertise Management' , 'task' => 'view', 'uses' =>'AdController@adIndex'));
		Route::get('/ajax/ad-list',array('as'=>'Advertise Management' , 'task' => 'view', 'uses' =>'AdController@adList'));
		Route::post('/ad/store',array('as'=>'Advertise Management' , 'task' => 'create', 'uses' =>'AdController@adStore'));
		Route::post('/ad/delete',array('as'=>'Advertise Management' , 'task' => 'delete', 'uses' =>'AdController@adDestroy'));
		Route::get('/ad/edit/{id}',array('as'=>'Advertise Management' , 'task' => 'edit', 'uses' =>'AdController@adEdit'));
		Route::put('/ad/update',array('as'=>'Advertise Management' , 'task' => 'edit', 'uses' =>'AdController@adUpdate'));
		Route::get('/ad/view/{id}',array('as'=>'Advertise Management' , 'task' => 'view', 'uses' =>'AdController@adShow'));
		Route::post('/ad/extend',array('as'=>'Advertise Management' , 'task' => 'create', 'uses' =>'AdController@adExtension'));
		Route::post('/ad/save-bil',array('as'=>'Advertise Management' , 'task' => 'create', 'uses' =>'AdController@adBillStore'));
		Route::get('/ad/partner-ad-list/{id}',array('as'=>'Advertise Management' , 'task' => 'view', 'uses' =>'AdController@partnerAdList'));


		// ad-show
		Route::get('/ad-show',array('as'=>'Advertise Management' , 'task' => 'view', 'uses' =>'AdController@adShowIndex'));

		// ad Bill
		Route::get('/ad-bill',array('as'=>'Advertise Management' , 'task' => 'view', 'uses' =>'AdController@adBillIndex'));
		Route::get('/ajax/ad-bill-list',array('as'=>'Advertise Management' , 'task' => 'view', 'uses' =>'AdController@adBillList'));
		Route::post('/ad-bill/store',array('as'=>'Advertise Management' , 'task' => 'create', 'uses' =>'AdController@customBillStore'));
		Route::post('ad-bill/delete',array('as'=>'Advertise Management' , 'task' => 'delete', 'uses' =>'AdController@adBillDestroy'));
		Route::get('/ad-bill/edit/{id}',array('as'=>'Advertise Management' , 'task' => 'edit', 'uses' =>'AdController@adBillEdit'));
		Route::put('/ad-bill/update',array('as'=>'Advertise Management' , 'task' => 'edit', 'uses' =>'AdController@adBillUpdate'));
		Route::get('/ad-bill/view/{id}',array('as'=>'Advertise Management' , 'task' => 'view', 'uses' =>'AdController@adBillShow'));


		//Disputes
		Route::get('/dispute',array('as'=>'Dispute Management' , 'task' => 'view', 'uses' =>'DisputeController@disputeIndex'));
		Route::get('/ajax/dispute-list',array('as'=>'Dispute Management' , 'task' => 'view', 'uses' =>'DisputeController@disputeList'));
		//Route::post
		Route::get('/dispute/store',array('as'=>'Dispute Management' , 'task' => 'create', 'uses' =>'DisputeController@disputeStore'));
		Route::post('/dispute/delete',array('as'=>'Dispute Management' , 'task' => 'delete', 'uses' =>'DisputeController@disputeDestroy'));
		//Route::get('/dispute/edit/{id}',array('as'=>'Dispute Management' , 'task' => 'edit', 'uses' =>'DisputeController@disputeEdit'));
		Route::put('/dispute/update',array('as'=>'Dispute Management' , 'task' => 'edit', 'uses' =>'DisputeController@disputeUpdate'));
		Route::get('/dispute/view/{id}',array('as'=>'Dispute Management' , 'task' => 'view', 'uses' =>'DisputeController@disputeShow'));
		Route::get('/dispute/edit/{id}',array('as'=>'Dispute Management' , 'task' => 'edit', 'uses' =>'DisputeController@disputeEdit'));
		Route::get('/dispute/dispute-message/edit/{id}',array('as'=>'Dispute Management' , 'task' => 'edit', 'uses' =>'DisputeController@disputeMessageEdit'));
		Route::post('/dispute/dispute-message/update',array('as'=>'Dispute Management' , 'task' => 'edit', 'uses' =>'DisputeController@disputeMessageUpdate'));
		Route::post('/dispute/dispute-message/delete',array('as'=>'Dispute Management' , 'task' => 'delete', 'uses' =>'DisputeController@disputeMessageDestroy'));


		// Coupon
		Route::get('/coupon',array('as'=>'Coupon Management' , 'task' => 'view', 'uses' =>'CouponController@couponIndex'));
		Route::get('/coupon/view/{id}',array('as'=>'Coupon Management' , 'task' => 'view', 'uses' =>'CouponController@couponShow'));
		Route::get('/ajax/coupon-list',array('as'=>'Coupon Management' , 'task' => 'view', 'uses' =>'CouponController@couponList'));
		Route::post('/coupon/store',array('as'=>'Coupon Management' , 'task' => 'create', 'uses' =>'CouponController@couponStore'));
		Route::get('/coupon/edit/{id}',array('as'=>'Coupon Management' , 'task' => 'edit', 'uses' =>'CouponController@couponEdit'));
		Route::put('/coupon/update',array('as'=>'Coupon Management' , 'task' => 'edit', 'uses' =>'CouponController@couponUpdate'));
		Route::post('/coupon/delete',array('as'=>'Coupon Management' , 'task' => 'delete', 'uses' =>'CouponController@couponDestroy'));


		#promotion
        Route::get('/promotion-plan',array('as'=>'Promotion List' , 'task' => 'view', 'uses' =>'PromotionPlanController@index'));
        Route::get('/promotion-plan/add',array('as'=>'Promotion add' , 'task' => 'edit', 'uses' =>'PromotionPlanController@add'));
        Route::get('/promotion-plan/edit/{promotion_plan_id}',array('as'=>'Promotion add' , 'task' => 'edit', 'uses' =>'PromotionPlanController@edit'));
        Route::post('/promotion-plan/store',array('as'=>'Promotion store' , 'task' => 'edit', 'uses' =>'PromotionPlanController@store'));
        Route::post('/promotion-plan/update',array('as'=>'Promotion store' , 'task' => 'edit', 'uses' =>'PromotionPlanController@update'));

    });

});


#####################
## General Middleware
######################

Route::group(['middleware' => ['auth']], function () {
    Route::post('/expo-token', array('as'=>'expo', 'uses'=>'OrderController@getExpoToken'));
    //download pdf
    Route::get('/downloadPDF/{order_id}',array('task' => 'create', 'uses' =>'OrderController@downloadPDF'));
    Route::get('/download-pdf/{order_id}',array('task' => 'create', 'uses' =>'OrderController@downloadPDFItem'));

    //get all notification
    Route::get('/get-notification', array('task' => 'view', 'uses' => 'AdminController@getAllNotification'));
    Route::get('/notification', array('task' => 'view', 'uses' => 'AdminController@notificationIndex'));
    Route::post('/notification-json-list', array('task' => 'view', 'uses' => 'AdminController@getNotificationJsonList'));

    //monthly sales chart
    Route::get('/get-monthly-sale', array('task' => 'view', 'uses' => 'AdminController@monthlySalesChart'));
    Route::get('/partner-wise-order', array('task' => 'view', 'uses' => 'AdminController@getPartnerWiseOrder'));

    //service business
    Route::post('/update-schedule-details',array('as'=>'Update Business Hour Schedule', 'task' => 'edit' , 'uses' =>'PartnerBusinessHourController@updateDetails'));
    Route::get('/delete-schedule-details/{id}',array('as'=>'Delete Business Hour Schedule', 'task' => 'view' , 'uses' =>'PartnerBusinessHourController@deleteDetails'));

});


/*################
# Partner Group
##################*/

Route::group(['prefix' => 'partner'], function () {

	#PartnerPassWordSet
	Route::get('auth/email/{user_id}/verify',array('as'=>'New Password Submit' , 'uses' =>'SystemAuthController@EmailVerificationPage'));
	Route::post('auth/email/{user_id}/verify',array('as'=>'New Password Submit' , 'uses' =>'SystemAuthController@EmailUpdateNewPassword'));

	Route::group(['channel'=>'partner','middleware' => ['is_role','is_permission']], function () {
		//Goes Partner Route

		#partner service create, edit, view, delete url
		Route::get('/services',array('as'=>'Service List', 'task' => 'view' , 'uses' =>'PartnerController@partnerService'));
		Route::post('/service-list', array('as'=>'Show all Services', 'task' => 'view' ,'uses' => 'PartnerController@getServiceData'));
		Route::get('/service-create', array('as'=>'Create Service Product', 'task' => 'view' ,'uses' => 'PartnerController@partnerServiceAddHtml'));
		Route::post('/save-service-item', array('as'=>'Save Service Product', 'task' => 'create' ,'uses' => 'PartnerController@partnerServiceStore'));
		Route::get('/edit-service/{service_item_id}', array('as'=>'Edit Service Product', 'task' => 'view' ,'uses' => 'PartnerController@partnerServiceEditHtml'));
		Route::post('/update-service', array('as'=>'Update Service Product', 'task' => 'edit' ,'uses' => 'PartnerController@updatePartnerServiceItem'));
		Route::get('/cat-service-list/{category_id}', array('as'=>'Category wise service', 'task' => 'view' ,'uses' => 'PartnerController@getCatWiseServiceList'));

		#UserManagement
		Route::get('/user/management',array('as'=>'User Management' , 'task'=>'view', 'uses' =>'PartnerController@UserManagement'));
		#CreateUser
		Route::post('/user/create',array('as'=>'Create User' ,'task'=>'create', 'uses' =>'PartnerController@CreateUser'));
		#ChangeUserStatus
		Route::get('/change/user/status/{user_id}/{status}',array('as'=>'Change User Status' ,'task' => 'edit', 'uses' =>'PartnerController@changeUserStatus'));
		#UpdatePermission
		Route::post('/assign/permissions',array('as'=>'Assign Permissions to Role' ,'task' => 'edit', 'uses' =>'PermissionController@partnerAssignPermissionsToRole'));

		#order url
		Route::get('/service/order', array('as'=>'Order List', 'task' => 'view', 'uses' =>'OrderController@partnerOrderindex'));
		Route::post('/service/order-json-list', array('as'=>'Order Json List', 'task' => 'view', 'uses' =>'OrderController@getPartnerOrderJsonList'));

		#DiscountSettings
		Route::get('/partner/discount/list', array('as'=>'Discount List', 'task' => 'view', 'uses' =>'DiscountController@PartnerDiscountList'));
		Route::post('/partner/ajax/discount/list', array('as'=>'Partner Discount List', 'task' => 'view', 'uses' =>'DiscountController@PartnerAjaxDiscountList'));
		Route::post('/partner/discount/list', array('as'=>'Discount List', 'task' => 'create', 'uses' =>'DiscountController@PartnerDiscountAdd'));
		Route::get('/partner/discount/edit/{id}', array('as'=>'Discount Edit', 'task' => 'edit', 'uses' =>'DiscountController@PartnerDiscountEdit'));
		Route::post('/partner/discount/edit/{id}', array('as'=>'Discount Edit', 'task' => 'edit', 'uses' =>'DiscountController@PartnerDiscountUpdate'));
		Route::get('/partner/ajax/discount/delete/{id}', array('as'=>'Discount Delete', 'task' => 'delete', 'uses' =>'DiscountController@PartnerAjaxDiscountDelete'));

		Route::get('/partner/service/discount/list', array('as'=>'Service Discount List', 'task' => 'view', 'uses' =>'DiscountController@ServiceDiscountList'));
		Route::get('/partner/service/ajax/discount-type-list/{discount_type}', array('as'=>'Service Discount Type List', 'task' => 'view', 'uses' =>'DiscountController@AjxServiceDiscountTypeList'));
		Route::post('/partner/service/discount/list', array('as'=>'Service Discount List', 'task' => 'create', 'uses' =>'DiscountController@ServiceDiscountAdd'));
		Route::post('/partner/ajax/service/discount/list', array('as'=>'Service Ajax Discount List', 'task' => 'view', 'uses' =>'DiscountController@AjaxServiceDiscountList'));
		Route::get('/partner/service/discount/edit/{id}', array('as'=>'Service Discount Edit', 'task' => 'edit', 'uses' =>'DiscountController@ServiceDiscountEdit'));
		Route::post('/partner/service/discount/edit/{id}', array('as'=>'Service Discount Edit', 'task' => 'edit', 'uses' =>'DiscountController@ServiceDiscountUpdate'));
		Route::get('/partner/ajax/service/discount/delete/{id}', array('as'=>'Service Discount Delete', 'task' => 'delete', 'uses' =>'DiscountController@ServiceAjaxDiscountDelete'));

	    //time management / Business hour
        Route::get('/schedule',array('as'=>'Business Hour Schedule', 'task' => 'view' , 'uses' =>'PartnerBusinessHourController@index'));
        Route::post('/save-schedule',array('as'=>'Save Business Hour Schedule', 'task' => 'create' , 'uses' =>'PartnerBusinessHourController@store'));
        Route::get('/view-schedule/{id}',array('as'=>'View Business Hour Schedule', 'task' => 'view' , 'uses' =>'PartnerBusinessHourController@view'));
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
Route::get('/pusher/data',array('as'=>'Pusher Data' , 'uses' =>'APIPushNotifyController@pusherDataViewer'));
Route::get('/pusher/trigger',array('as'=>'Pusher Trigger' , 'uses' =>'APIPushNotifyController@pusherDataTrigger'));

/*#######################
## Accounts
#########################*/

Route::group(['prefix' => 'accounts'], function () {
    //Route::get('/dashboard2',array('as'=>'Dashboard' ,'task' => 'view' , 'uses' =>'AdminController@index'));
    Route::group(['channel'=>'accounts','middleware' => ['is_role','is_permission']], function () {

        #Service configuration route
        Route::get('/services',array('as'=>'Service List' , 'task' => 'view',  'uses' =>'ServiceCatalogueController@index'));
        Route::get('/services-catalogue/',array('as'=>'Service Catalogue' , 'task' => 'view', 'uses' =>'ServiceCatalogueController@serviceCatalogueIndex'));
        Route::get('/services-catalogue-edit/{service_catalogue_id}',array('as'=>'Service Catalogue Edit', 'task' => 'view' , 'uses' =>'ServiceCatalogueController@serviceCatalogueEdit'));
        Route::get('/create-service-item',array('as'=>'Create Service' , 'task' => 'view', 'uses' =>'ServiceCatalogueController@serviceAddView'));
        Route::get('/service-auto-suggestion',array('as'=>'Suggested Service' , 'task' => 'view', 'uses' =>'ServiceCatalogueController@getAllServiceList'));
        Route::post('/update-service', array('as'=>'Update Service item', 'task' => 'edit' ,'uses' => 'ServiceCatalogueController@updateServiceItem'));
        Route::post('/save-service-item', array('as'=>'Save Service Item', 'task' => 'create' ,'uses' => 'ServiceCatalogueController@storeServiceItem'));
        Route::post('/save-service', array('as'=>'Save Service', 'task' => 'create' ,'uses' => 'ServiceCatalogueController@storeService'));
        Route::post('/service-list', array('as'=>'Show all Services', 'task' => 'view' ,'uses' => 'ServiceCatalogueController@getServiceData'));
        Route::post('/service-catalogue-list', array('as'=>'Show all Services catalogue', 'task' => 'view' ,'uses' => 'ServiceCatalogueController@getServiceCatalougeData'));
        Route::get('/get-service/{service_item_id}', array('as'=>'Service item detail', 'task' => 'view' ,'uses' => 'ServiceCatalogueController@getServiceById'));
        Route::get('/catalogue-delete/{service_id}', array('as'=>'Delete Service Catalogue', 'task' => 'delete' ,'uses' => 'ServiceCatalogueController@deleteServiceCatalogue'));
        Route::post('/update-catalogue-status', array('as'=>'Update Service Catalogue status', 'task' => 'edit' ,'uses' => 'ServiceCatalogueController@updateCatalogueStatus'));

        #AllCoustomerList
        Route::get('/customer/list',array('as'=>'Customer List' , 'task'=>'view', 'uses' =>'AdminController@getAllCustomerList'));
        Route::get('/change/user/status/{user_id}/{status}',array('as'=>'Change User Status' ,'task' => 'edit', 'uses' =>'AdminController@changeUserStatus'));
        Route::get('/user/profile/remove/{user_id}',array('as'=>'User Profile Remove' , 'task'=>'delete', 'uses' =>'AdminController@userProfileRemovefromPanel'));

        ##ServicePartner
        Route::get('/service/partner/list',array('as'=>'Service Tasker List' , 'task' => 'view', 'uses' =>'PartnerController@PartnerList'));
        Route::get('/service/partner/view/{partner_id}',array('as'=>'Tasker Details with Services list', 'task' => 'view' , 'uses' =>'PartnerController@partnerView'));
        Route::get('/service/partner/edit/{partner_id}',array('as'=>'Service Tasker Edit', 'task' => 'view' , 'uses' =>'PartnerController@PartnerEditPage'));
        Route::post('/service/partner/edit/{partner_id}',array('as'=>'Service Tasker Edit' , 'task' => 'edit', 'uses' =>'PartnerController@PartnerUpdate'));
        Route::get('/service/partner/delete/{partner_id}',array('as'=>'Service Tasker Delete' , 'task' => 'delete', 'uses' =>'PartnerController@PartnerDelete'));
        Route::get('/service/partner/create-service-item/{partner_id}',array('as'=>'Create Service' , 'task' => 'view', 'uses' =>'PartnerController@serviceAddView'));
        Route::get('/service/partner/status-{changes}/id-{partner_id}',array('as'=>'Service Tasker Status change' , 'task' => 'edit', 'uses' =>'PartnerController@PartnerStatusChange'));
        Route::get('/service/partner/verification-docs/id-{partner_id}',array('as'=>'Service Tasker Verification docs' , 'task' => 'edit', 'uses' =>'PartnerController@getVerificationLists'));
        Route::post('/service/partner/verification-docs/status-update',array('as'=>'Service Tasker Verification status update' , 'task' => 'edit', 'uses' =>'PartnerController@verifyDocStatus'));
        Route::get('/service/column-enum/list/{columnNam}',array('as'=>'Service Tasker List' , 'task' => 'view', 'uses' =>'PartnerController@getEnumValues'));


        #order url
        Route::get('/service/partner/order', array('as'=>'Order List', 'task' => 'view', 'uses' =>'OrderController@index'));
        Route::post('/service/partner/order-json-list', array('as'=>'Order Json List', 'task' => 'view', 'uses' =>'OrderController@getOrderJsonList'));
        Route::get('/service/partner/order-key/{search_type}', array('as'=>'Partner List', 'task' => 'view', 'uses' =>'OrderController@getSearchKeyData'));

        #WithdrawalManage
        Route::get('/withdrawal/transaction/list', array('as'=>'Withdrawal Tran List', 'task' => 'view', 'uses' =>'AccountsManageController@requestWithdrawalTransactionList'));
        Route::get('/withdrawal/transaction/details/{tran_id}', array('as'=>'Withdrawal Tran Details', 'task' => 'view', 'uses' =>'AccountsManageController@requestWithdrawalTransactionDetails'));
        Route::get('/withdrawal/transaction/update-status/id-{tran_id}/status-{status}', array('as'=>'Withdrawal Tran Status Update', 'task' => 'edit', 'uses' =>'AccountsManageController@requestWithdrawalTransactionStatusUpdate'));
        Route::post('/withdrawal/transaction/reject', array('as'=>'Withdrawal Tran Reject', 'task' => 'edit', 'uses' =>'AccountsManageController@withdrawalTransactionReject'));

        #Balanence
        Route::get('/app-wallet/transaction/list', array('as'=>'APP Balance Tran List', 'task' => 'view', 'uses' =>'AccountsManageController@appWalletBalanceTransactionList'));
    });
});


Route::get('/cdb',function (){

//echo date('Y-m-d H:i:s',strtotime("+7 day"));


    #DoneAppWallet
    /*$done_wallet_tran['done_wallet_name'] = 'DoneApp';
    //$done_wallet_tran['done_net_deal_promotion_amount'] = isset($done_wallet->done_net_deal_promotion_amount) ? ($done_wallet->done_net_deal_promotion_amount + $this->transaction_data->payment_service_amount) : $this->transaction_data->payment_service_amount;
    $done_wallet_tran['done_net_deal_promotion_amount'] = 33;

    $done_wallet_tran_data = \App\DoneAppWallet::updateorCreate(
        [
            'done_wallet_name' => $done_wallet_tran['done_wallet_name'],
        ],
        $done_wallet_tran
    );

    var_dump($done_wallet_tran_data);*/


    //$transaction_payment_data = \App\PaymentTransaction::find(1);
    //dispatch((new PartnerDealPromotionPaymentUpdateJob($transaction_payment_data))->onQueue('order_update_queue'));
    //\App\System::CustomLogWritter("jobs","job_promotion_update_log",'Promotion Update-> Deal ID: '.$transaction_payment_data->payment_service_order_id. '|User ID: ' . $transaction_payment_data->payment_user_id);

//        $limit =5;
//        $tasks = \App\ServiceOrderItem::whereNull('service_order_items.service_items_id')->where('service_order_items.orders_category_partner_id','!=',0)
//                ->join('services_categories','service_order_items.orders_items_category_id','=','services_categories.id')
//                ->leftJoin('categories_partners','service_order_items.orders_items_category_id','=','categories_partners.category_id')
//                ->leftJoin('images as category_images', function($join)
//                {
//                    $join->on('service_order_items.orders_items_category_id', '=', 'category_images.imageable_id');
//                    $join->where('category_images.imageable_type', '=', 'App\ServicesCategory');
//                })
//            ->select(DB::raw('count(orders_items_category_id) as category_count'),DB::raw('count( DISTINCT(categories_partners.partner_id)) as partner_count'),'services_categories.*','category_images.image_name as category_image')
//            ->groupBy('orders_items_category_id')
//            ->orderBy('category_count','desc')
//            //->take($limit)->get();
//            ->get();
        //->toSql();

//    var_dump($tasks->toArray());
    //echo($tasks);

    //echo bcrypt('password');


   /* $credentials = [
        'mobile_number'=>'+8801832070233',
        'user_type'=>'customer',
        //'user_type'=>'partner',
        'password'=>'password',
        'status'=> "active",
    ];


    #Authentication
    if(\Auth::attempt($credentials)){
        echo \Auth::user()->id;
        echo '>>'.\Auth::user()->email.'>>>'.$credentials['password'];
        $tokenResult = \App\PassportToken::tokenGenerate(\Auth::user()->id,$credentials['password']);
        print_r(json_decode($tokenResult));
    }else echo "not";*/
});

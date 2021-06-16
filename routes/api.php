<?php

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

/*#######################
##
## API V2
##
##########################*/
Route::group(['prefix' => '/v2', 'middleware' => ['api']], function () {

    Route::post('/login', array('as' => 'Login', 'uses' => 'APIDoneAppAuthController@getCustomerAndPartnerLogin'));
    #PartnerMetaAdd
    Route::post('/aws/image-upload', array('as' => 'AWS image upload', 'uses' => 'APIPartnerController@ImageUpload'));
    Route::post('/aws/file-image-upload', array('as' => 'AWS image upload', 'uses' => 'APIPartnerController@FileImageUpload'));

    #TokenRefresh
    Route::post('/refresh/token', array('as' => 'RefreshToken', 'uses' => 'APIDoneAppAuthController@getRefreshToken'));


    //ad list
	Route::get('/ad-locations', array('as' => 'Advertise Management', 'uses' => 'APIAdvertManagementController@getLocation'));
	Route::get('/ad-locations/{id}', array('as' => 'Advertise Management', 'uses' => 'APIAdvertManagementController@getAdsByLocation'));

	// will need these later may be

    Route::get('/ads', array('as' => 'Advertise Management', 'uses' => 'APIAdvertManagementController@getAds'));
    Route::get('/ad-plans', array('as' => 'Advertise Management', 'task' => 'view', 'uses' => 'APIAdvertManagementController@getAdPlans'));
    Route::get('/ad-plans/{id}', array('as' => 'Advertise Management', 'task' => 'view', 'uses' => 'APIAdvertManagementController@getAdPlanDetail'));
    Route::get('/ads/{id}', array('as' => 'Advertise Management', 'task' => 'view', 'uses' => 'APIAdvertManagementController@getAdDetail'));


    /*##############
    ## Partner API
    ################*/

    Route::group(['prefix' => '/partner'], function () {
        //demo api for partner active deactivation
        Route::get('/{partner_id}/status/{changes}',array('as'=>'Service Partner Status change' , 'task' => 'edit', 'uses' =>'APIPartnerController@PartnerStatusChange'));

        //Route::post('/signup', array('as'=>'PartnerSingup', 'uses'=>'APIDoneAppAuthController@partnerSignUp'));

        // Route::post('/login', array('as'=>'PartnerLogin', 'uses'=>'APIDoneAppAuthController@getAppLogin'));
        //Route::post('/login', array('as'=>'PartnerLogin', 'uses'=>'APIDoneAppAuthController@getCustomerAndPartnerLogin'));
        Route::post('/registration', array('as' => 'PartnerRegistration', 'uses' => 'APIDoneAppAuthController@getPartnerAppRegistration'));
        //Route::post('/verification/document/submit', array('as' => 'PartnerVerificationDocument', 'uses' => 'APIPartnerController@verificationDocumentSubmit'));

        Route::group(['middleware' => 'auth:api'], function () {
            Route::get('/profile', array('as' => 'PartnerProfile', 'uses' => 'APIPartnerController@getPartnerProfile'));
            Route::get('/profile/deals', array('as' => 'PartnerDeals', 'uses' => 'APIPartnerController@getPartnerProfileDeals'));
            Route::get('/profile/gallery', array('as' => 'PartnerGallery', 'uses' => 'APIPartnerController@getPartnerProfileGallery'));
            Route::get('/profile/reviews', array('as' => 'PartnerReviews', 'uses' => 'APIPartnerController@getPartnerProfileReviews'));
            Route::post('/logout', array('as' => 'PartnerLogout', 'uses' => 'APIDoneAppAuthController@getAppLogOut'));
            Route::get('profile/tasks', array('as' => 'Search Tasks list', 'uses' => 'APISearchingController@partnerWiseTasksList'));

            #ProfileUpdate
            Route::post('/profile/update', array('as' => 'PartnerProfileUpdate', 'uses' => 'APIPartnerController@updatePartnerProfile'));
            Route::post('/profile/image/update', array('as' => 'PartnerProfileImageUpdate', 'uses' => 'APIPartnerController@updatePartnerProfileImage'));
            Route::post('/profile/bio/update', array('as' => 'PartnerProfileBioUpdate', 'uses' => 'APIPartnerController@updatePartnerProfileBio'));

            #VerificationDocument
            Route::post('/verification/document/submit', array('as' => 'PartnerVerificationDocument', 'uses' => 'APIPartnerController@verificationDocumentSubmit'));


            #PartnerMetaAdd
            Route::post('/add/partner-meta', array('as' => 'AddPartnerMeta', 'uses' => 'APIPartnerController@addPartnerMetaData'));

            #business hour api
            Route::post('/save-business-hour', array('as' => 'Business schedule', 'uses' => 'APIPartnerBusinessHourController@store'));
            Route::get('/view-business-hour', array('as' => 'Business schedule Details', 'uses' => 'APIPartnerBusinessHourController@view'));
            Route::get('/delete-business-hour/{detail_id}', array('as' => 'Business schedule Details', 'uses' => 'APIPartnerBusinessHourController@delete'));

            #messages
//            Route::post('/send-message', array('as'=>'Message send', 'uses'=>'APIMessagingController@store'));

            // partner advert management
            Route::post('/ads', array('as' => 'Advertise Management', 'task' => 'create', 'uses' => 'APIAdvertManagementController@adStore'));
            Route::delete('/ads/{id}/delete', array('as' => 'Advertise Management', 'task' => 'delete', 'uses' => 'APIAdvertManagementController@adDestroy'));
            Route::get('/ads/{id}/edit', array('as' => 'Advertise Management', 'task' => 'edit', 'uses' => 'APIAdvertManagementController@adEdit'));
            Route::put('/ads/{id}/update', array('as' => 'Advertise Management', 'task' => 'edit', 'uses' => 'APIAdvertManagementController@adUpdate'));
            Route::post('/ads/{id}/extend', array('as' => 'Advertise Management', 'task' => 'create', 'uses' => 'APIAdvertManagementController@adExtension'));

            #partner categories sync
            Route::post('/save-task', array('as' => 'Subcategory wise price', 'uses' => 'APICategoryController@storePartnerWiseSubCategory'));
            Route::get('/tasks', array('as' => 'Subcategory list with price', 'uses' => 'APICategoryController@getSubcategoryListForPartner'));
            Route::get('/task-detail/{category_id}', array('as' => 'task details', 'uses' => 'APICategoryController@getSubCatDetailByPartner'));
            Route::get('/task/{category_id}/delete', array('as' => 'task delete', 'uses' => 'APICategoryController@deletePartnerSubcategory'));

            #rating
            Route::post('/rating', array('as' => 'Insert Customer Rating', 'uses' => 'APIReviewController@customerReview'));

            #partner order
            Route::get('/current/orders', array('as' => 'Current Order Lists', 'uses' => 'APIServiceOrderController@partnerCurrentOrderLists'));
            Route::get('/finish/orders', array('as' => 'Finish Order Lists', 'uses' => 'APIServiceOrderController@partnerFinishOrderLists'));
            #order in progress
            Route::post('order/progress', array('as' => 'Confirm Order', 'uses' => 'APIServiceOrderController@orderInProgress'));
            #order details
            Route::get('/current/order/{order_id}', array('as' => 'Current Order details', 'uses' => 'APIServiceOrderController@partnerCurrentOrderDetails'));


            // Dispute list for partner
			Route::get('/disputes', array('as' => 'Dispute Management', 'uses' => 'APIDisputeSystemController@getPartnerDisputes'));
			Route::get('/disputes/{id}/edit', array('as' => 'Dispute Management', 'task' => 'create', 'uses' => 'APIDisputeSystemController@partnerDisputeEdit'));
            Route::put('/disputes/{id}/update', array('as' => 'Dispute Management', 'task' => 'create', 'uses' => 'APIDisputeSystemController@partnerDisputeUpdate'));
			Route::delete('/disputes/{id}/delete', array('as' => 'Dispute Management', 'task' => 'create', 'uses' => 'APIDisputeSystemController@partnerDisputeDestroy'));

			// Dispute Message
			Route::get('/disputes/{id}', array('as' => 'Dispute Management', 'uses' => 'APIDisputeSystemController@getPartnerDisputeDetail'));
			Route::post('/disputes', array('as' => 'Dispute Management', 'task' => 'create', 'uses' => 'APIDisputeSystemController@partnerDisputeStore'));
			Route::get('/disputes/{id}/dispute-messages', array('as' => 'Dispute Management', 'task' => 'create', 'uses' => 'APIDisputeSystemController@getPartnerDisputeMessage'));
            Route::post('/disputes/{id}/dispute-messages', array('as' => 'Dispute Management', 'task' => 'create', 'uses' => 'APIDisputeSystemController@partnerDisputeMessageStore'));

            /*
            Route::get('/disputes/{id}/dispute-messages/{messageId}', array('as' => 'Dispute Management', 'task' => 'create', 'uses' => 'APIDisputeSystemController@disputeMessageForEdit'));
            Route::put('/disputes/{id}/dispute-messages/{messageId}/update', array('as' => 'Dispute Management', 'task' => 'create', 'uses' => 'APIDisputeSystemController@disputeMessageUpdate'));
            Route::delete('/disputes/{id}/dispute-messages/{messageId}/delete', array('as' => 'Dispute Management', 'task' => 'create', 'uses' => 'APIDisputeSystemController@disputeMessageDestroy'));
            */
			// Dispute Message Attachment
            Route::post('/disputes/{id}/dispute-messages/{messageId}/attachments', array('as' => 'Dispute Management', 'task' => 'create', 'uses' => 'APIDisputeSystemController@partnerDisputeMessageAttachmentStore'));
            Route::delete('/disputes/{id}/dispute-messages/{messageId}/attachments/{attachmentId}/delete', array('as' => 'Dispute Management', 'task' => 'create', 'uses' => 'APIDisputeSystemController@partnerDisputeMessageAttachmentDestroy'));

            //Coupons
            Route::get('/coupons', array('as' => 'Coupon Management', 'uses' => 'APICouponController@getCoupons'));
			Route::get('/coupons/{id}', array('as' => 'Coupon Management', 'uses' => 'APICouponController@getCouponDetail'));
            Route::post('/coupons', array('as' => 'Coupon Management', 'task' => 'create', 'uses' => 'APICouponController@couponStore'));
            Route::get('/coupons/{id}/edit', array('as' => 'Coupon Management', 'uses' => 'APICouponController@getCouponDetail'));
            Route::put('/coupons/{id}/update', array('as' => 'Coupon Management', 'task' => 'update', 'uses' => 'APICouponController@couponUpdate'));
            Route::delete('/coupons/{id}/delete', array('as' => 'Coupon Management', 'task' => 'delete', 'uses' => 'APICouponController@couponDestroy'));
            Route::get('/coupons/{id}/customers', array('as' => 'Coupon Management', 'task' => 'create', 'uses' => 'APICouponController@getCouponCustomers'));
			Route::post('/coupons/{id}/customers', array('as' => 'Coupon Management', 'task' => 'create', 'uses' => 'APICouponController@couponCustomerAdd'));
            Route::delete('/coupons/{id}/customers/{customer_id}/delete', array('as' => 'Coupon Management', 'task' => 'create', 'uses' => 'APICouponController@couponCustomerRemove'));
            Route::get('/coupons/{id}/services', array('as' => 'Coupon Management', 'task' => 'create', 'uses' => 'APICouponController@getCouponService'));
			Route::post('/coupons/{id}/services', array('as' => 'Coupon Management', 'task' => 'create', 'uses' => 'APICouponController@couponServiceAdd'));
            Route::delete('/coupons/{id}/services/{service_id}/delete', array('as' => 'Coupon Management', 'task' => 'create', 'uses' => 'APICouponController@couponServicesRemove'));

            #Dashboard
            Route::get('/home', array('as' => 'partner home', 'uses' => 'APIPartnerController@dashboard'));

            #Wallet
            Route::get('/wallet', array('as' => 'partner wallet', 'uses' => 'APIPartnerWalletController@partnerWalletInfo'));
            Route::get('/wallet/details', array('as' => 'partner wallet details', 'uses' => 'APIPartnerWalletController@partnerWalletTransactionDetailsByID'));
            Route::post('/wallet/bank-account', array('as' => 'partner bank account', 'uses' => 'APIPartnerWalletController@partnerBankAccountAdd'));
            Route::post('/wallet/bank-account/edit/{id}', array('as' => 'partner bank account edit', 'uses' => 'APIPartnerWalletController@partnerBankAccountUpdate'));
            Route::get('/wallet/bank-account/delete/{id}', array('as' => 'partner bank account delete', 'uses' => 'APIPartnerWalletController@partnerBankAccountDelete'));
            Route::get('/wallet/withdrawal', array('as' => 'partner wallet withdrawal', 'uses' => 'APIPartnerWalletController@partnerWalletWithdrawalTransaction'));
            Route::get('/wallet/withdrawal/details/{id}', array('as' => 'partner wallet withdrawal details', 'uses' => 'APIPartnerWalletController@partnerWalletWithdrawalDetailsByTranID'));
            Route::get('/wallet/withdrawal/info', array('as' => 'partner withdrawal info ', 'uses' => 'APIPartnerWalletController@partnerWalletWithdrawalInfo'));
            Route::post('/wallet/withdrawal/confirm', array('as' => 'partner withdrawal confirm ', 'uses' => 'APIPartnerWalletController@partnerWalletWithdrawalRequest'));

            Route::get('/received/bank-list', array('as' => 'partner received bank list ', 'uses' => 'APIPartnerWalletController@partnerBankAccountList'));

            Route::get('/wallet/transaction-list', array('as' => 'partner wallet transaction list', 'uses' => 'APIPartnerWalletController@partnerWalletTransactionListByWallet'));



        });

        #frequency lists
        Route::get('/frequencies', array('as' => 'Frequency Lists', 'uses' => 'APIServiceItemController@frequencyLists'));
        #special tasks
        Route::post('/special-task/add', array('as' => 'Add Special Task', 'uses' => 'APIServiceItemController@addServiceItem'));
        Route::post('/special-task/edit', array('as' => 'Add Special Task', 'uses' => 'APIServiceItemController@editServiceItem'));
        Route::get('/special-task/{special_task_id}/delete', array('as' => 'Add Special Task', 'uses' => 'APIServiceItemController@deleteServiceItem'));
        Route::get('/special-task/{special_task_id}', array('as' => 'Add Special Task', 'uses' => 'APIServiceItemController@partnerServiceItemView'));
        Route::get('/special-tasks', array('as' => 'Special Task Lists', 'uses' => 'APIServiceItemController@getServiceItemForPartner'));
        #order
        Route::group(['prefix' => '/order'], function () {
            Route::get('/requests', array('as' => 'Partner Order Request lists', 'uses' => 'APIServiceOrderRequestController@partnerOrderRequestLists'));
            Route::get('/{order_id}/request', array('as' => 'Request Order details', 'uses' => 'APIServiceOrderRequestController@partnerOrderRequestDetails'));
            Route::post('/request/reject', array('as' => 'Request Order reject', 'uses' => 'APIServiceOrderRequestController@rejectRequestedOrder'));
            Route::post('/negotiation', array('as' => 'Offer generate', 'uses' => 'APIServiceOrderRequestController@saveServiceOrderOffer'));
            Route::get('/{order_id}', array('as' => 'Order Details', 'uses' => 'APIServiceOrderController@partnerOrderDetails'));
            Route::get('/{order_id}/cancel', array('as' => 'Order Details', 'uses' => 'APIServiceOrderController@partnerOrderReject'));
        });
        #image delete
        Route::get('/image/{image_id}/delete', array('as' => 'Image Delete', 'uses' => 'APIServiceItemController@imageDelete'));
        #order review
        Route::post('/order/review', array('as' => 'Submit Order for review', 'uses' => 'APIServiceOrderReviewController@submitOrderForReview'));
        Route::post('/order/review/delete', array('as' => 'delete review image', 'uses' => 'APIServiceOrderReviewController@delReviewImage'));
        Route::get('/order/{order_id}/reviews', array('as' => 'all order reviews', 'uses' => 'APIServiceOrderReviewController@viewPartnerReviewDetails'));

        #dashboard
        Route::get('/orders', array('as' => 'Order Lists', 'uses' => 'APIServiceOrderController@partnerOrderLists'));

//            Route::get('ord-{order_id}/order', array('as'=>'Order Details', 'uses'=>'APIServiceOrderController@partnerOrderDetails'));

        //promote special task
        Route::post('/special-task/promote', array('as' => 'Promote Special Task', 'uses' => 'APIServiceItemPromotionController@store'));

        #promotion list
        Route::get('/promotion-plans', array('as' => 'promotion plans', 'uses' => 'APIServiceItemPromotionController@getPromotionPlanList'));

        #gallery add
        Route::post('/gallery', array('as' => 'Gallery add', 'uses' => 'APIPartnerController@addGallery'));
        Route::post('/gallery/edit', array('as' => 'Gallery edit', 'uses' => 'APIPartnerController@editGallery'));
        Route::get('/gallery/delete/{gallery_id}', array('as' => 'Gallery delete', 'uses' => 'APIPartnerController@deleteGallery'));

        #category lists
        Route::get('/categories', array('as' => 'lists', 'uses' => 'APICategoryController@partnerCategoryListWithoutPagination'));

        #notification settings
        Route::post('/notification/setting', array('as' => 'Notification Setting Add or update', 'task' => 'create', 'uses' => 'NotificationSettingController@setPartnerNotification'));
        Route::get('/notification/settings', array('as' => 'Notification Setting list', 'task' => 'view', 'uses' => 'NotificationSettingController@getPartnerNotificationSettings'));

    });
    #special tasks
    Route::get('/special-task/{special_task_id}', array('as' => 'Special Task Details', 'uses' => 'APIServiceItemController@viewServiceItem'));
    // });

    /*#####################################
    ## Deal Promotion Payment Checkout API
    #######################################*/
    Route::group(['prefix' => '/payment'], function () {

        Route::group(['middleware' => 'auth:api'], function () {
            #OrderCheckout
            Route::post('/deal-promotion/checkout', array('as' => 'PaymentDealPromotionCheckout', 'uses' => 'APIPaymentController@getDealPromotionPaymentCheckoutURL'));
        });
        #OrderCheckout
        Route::post('/deal-promotion/callback', array('as' => 'PaymentDealPromotionCallback', 'uses' => 'APIPaymentController@getDealPromotionPaymentCallBackReceived'));

    });

    /*##############
    ## Customer API
    ################*/

    Route::group(['prefix' => '/customer'], function () {

        Route::post('/registration', array('as' => 'CustomerRegistration', 'uses' => 'APIDoneAppAuthController@getCustomerAppRegistration'));
        //Route::post('/login', array('as'=>'CustomerRegistration', 'uses'=>'APIDoneAppAuthController@getCustomerAppRegistration'));
//        Route::post('/order', array('as' => 'Add Customer Order Request', 'uses' => 'APIServiceOrderRequestController@saveOrderRequest'));

        #CustomerAuth
        Route::group(['middleware' => 'auth:api'], function () {
            Route::post('/logout', array('as' => 'CustomerLogout', 'uses' => 'APIDoneAppAuthController@getAppLogOut'));

            #profileUpdate
            Route::post('/profile/update', array('as' => 'CustomerProfileUpdate', 'uses' => 'APICustomerController@updateCustomerProfile'));
            Route::post('/profile/image/update', array('as' => 'CustomerProfileImageUpdate', 'uses' => 'APICustomerController@updateCustomerProfileImage'));
            #order
            Route::post('/order', array('as' => 'Add Customer Order Request', 'uses' => 'APIServiceOrderRequestController@saveOrderRequest'));
            Route::post('/order/upload', array('as' => 'Add Customer Order Request with upload', 'uses' => 'APIServiceOrderRequestController@saveOrderRequestWithUpload'));

            Route::group(['prefix' => '/order'], function () {
//          Route::post('/request', array('as' => 'Add Customer Order Request', 'uses' => 'APIServiceOrderRequestController@saveOrderRequest'));
            Route::post('/request/accept', array('as' => 'Accept & pay Order Request', 'uses' => 'APIServiceOrderController@saveAcceptedOrder'));
//          Route::post('/special-task', array('as' => 'Add Customer Special Order', 'uses' => 'APIServiceOrderController@saveSpecialTaskOrder'));
            Route::get('/image/delete/{image_id}', array('as' => 'Order Item image Delete', 'uses' => 'APIServiceOrderController@delOrderImage'));
            Route::get('/{order_id}/cancel', array('as' => 'Order Cancel', 'uses' => 'APIServiceOrderController@cancelOrder'));

            });
            Route::get('/orders', array('as' => 'Order Lists', 'uses' => 'APIServiceOrderController@customerOrderLists'));
            Route::get('/current/orders', array('as' => 'Current Order Lists', 'uses' => 'APIServiceOrderController@requestedOrderLists'));
            Route::get('/finish/orders', array('as' => 'Finish Order Lists', 'uses' => 'APIServiceOrderController@closedOrderLists'));
            Route::get('/order/{order_id}', array('as' => 'Order details', 'uses' => 'APIServiceOrderController@customerOrderDetails'));
            Route::get('/request/order/{order_id}/partners/{status}', array('as' => 'Order details', 'uses' => 'APIServiceOrderController@orderRequestWisePartnerLists'));
            Route::get('/current/order/{order_id}', array('as' => 'Current Order details', 'uses' => 'APIServiceOrderController@currentOrderDetails'));
            #negotiation
            Route::post('/negotiation/status/update', array('as' => 'Offer status update', 'uses' => 'APIServiceOrderRequestController@customerPriceOfferStatusUpdate'));
            Route::get('/order/{order_id}/partner/{partner_id}/negotiations', array('as' => 'Price Offer lists', 'uses' => 'APIServiceOrderRequestController@customerPriceOfferLists'));
            Route::get('/order/{order_id}/negotiations', array('as' => 'Price Offer lists', 'uses' => 'APIServiceOrderRequestController@customerOrderPriceOfferLists'));
            #rating
            Route::post('/rating', array('as' => 'Insert Customer Rating', 'uses' => 'APIReviewController@partnerReview'));
            #confirm order
            Route::get('/order/{order_id}/confirm', array('as' => 'Confirm Order', 'uses' => 'APIServiceOrderController@orderConfirm'));

            #order review
            Route::get('/order/{order_id}/review', array('as' => 'Order Review Details', 'uses' => 'APIServiceOrderReviewController@viewReviewDetails'));
            Route::post('/order/review/update', array('as' => 'Order Review update', 'uses' => 'APIServiceOrderReviewController@updateReviewStatus'));

            // Dispute for customer
            Route::get('/disputes', array('as' => 'Dispute Management', 'uses' => 'APIDisputeSystemController@getCustomerDisputes'));
			Route::get('/disputes/{id}', array('as' => 'Dispute Management', 'uses' => 'APIDisputeSystemController@getCustomerDisputeDetail'));
            Route::post('/disputes', array('as' => 'Dispute Management', 'task' => 'create', 'uses' => 'APIDisputeSystemController@customerDisputeStore'));
			Route::get('/disputes/{id}/edit', array('as' => 'Dispute Management', 'task' => 'create', 'uses' => 'APIDisputeSystemController@customerDisputeEdit'));
            Route::put('/disputes/{id}/update', array('as' => 'Dispute Management', 'task' => 'create', 'uses' => 'APIDisputeSystemController@customerDisputeUpdate'));
			Route::delete('/disputes/{id}/delete', array('as' => 'Dispute Management', 'task' => 'create', 'uses' => 'APIDisputeSystemController@customerDisputeDestroy'));
			// Dispute Message
			Route::get('/disputes/{id}/dispute-messages', array('as' => 'Dispute Management', 'task' => 'create', 'uses' => 'APIDisputeSystemController@getCustomerDisputeMessage'));
            Route::post('/disputes/{id}/dispute-messages', array('as' => 'Dispute Management', 'task' => 'create', 'uses' => 'APIDisputeSystemController@customerDisputeMessageStore'));
            // Dispute Message Attachment
            Route::post('/disputes/{id}/dispute-messages/{messageId}/attachments', array('as' => 'Dispute Management', 'task' => 'create', 'uses' => 'APIDisputeSystemController@customerDisputeMessageAttachmentStore'));
            Route::delete('/disputes/{id}/dispute-messages/{messageId}/attachments/{attachmentId}/delete', array('as' => 'Dispute Management', 'task' => 'create', 'uses' => 'APIDisputeSystemController@customerDisputeMessageAttachmentDestroy'));

            //couponServiceAdd
            Route::post('/coupons/redeem-request', array('as' => 'Coupon Management', 'task' => 'create', 'uses' => 'APICouponController@couponRedeemRequest'));
			Route::post('/coupons/coupon-discount', array('as' => 'Coupon Management', 'task' => 'create', 'uses' => 'APICouponController@couponDiscountRequest'));

            #profile
            Route::get('/my-profile', array('as' => 'Price Offer lists', 'uses' => 'APICustomerController@getMyProfileDetails'));

            #notification settings
            Route::post('/notification/setting', array('as' => 'Notification Setting Add or update', 'task' => 'create', 'uses' => 'NotificationSettingController@setCustomerNotification'));
            Route::get('/notification/settings', array('as' => 'Notification Setting list', 'task' => 'view', 'uses' => 'NotificationSettingController@getCustomerNotificationSettings'));

            #get customer & partner by order
            Route::get('/order/get-customer-partner/{order_id}', array('as' => 'Customer & partner by order', 'task' => 'view', 'uses' => 'APIServiceOrderController@getCustomerAndPartnerByOrder'));

        });

    });
    #PopularTask
    Route::get('/customer/popular/tasks', array('as' => 'Popular Task Lists', 'uses' => 'APICategoryController@getPopularTaskList'));
    #special tasks promotion
    Route::get('/customer/special-task/promotions', array('as' => 'Special Task Promotion Lists', 'uses' => 'APIServiceItemPromotionController@index'));
    #special tasks
    Route::get('/customer/special-tasks', array('as' => 'Special Task Lists', 'uses' => 'APIServiceItemController@getServiceItemForCustomer'));
    #searching
    Route::post('/customer/search', array('as' => 'Search', 'uses' => 'APISearchingController@searchData'));
    Route::get('/customer/profile/deals/{partner_id}', array('as' => 'Search Deals list', 'uses' => 'APISearchingController@partnerDealsList'));
    Route::get('/customer/profile/tasks/{partner_id}', array('as' => 'Search task lists', 'uses' => 'APISearchingController@partnerTasksList'));
    Route::get('/customer/profile/gallery/{partner_id}', array('as' => 'Search task lists', 'uses' => 'APISearchingController@partnerGalleryList'));
    Route::get('/customer/profile/review/{partner_id}', array('as' => 'Search task lists', 'uses' => 'APISearchingController@partnerReviewList'));

    #partner
    Route::get('/partner/partner-profile/{partner_id}', array('as' => 'Get Search Partner', 'uses' => 'APISearchingController@partnerProfileAndTask'));
    Route::get('/partner/profile/deals/{partner_id}', array('as' => 'Search Deals list', 'uses' => 'APISearchingController@partnerDealsList'));

    #searchingPartnerProfile
    Route::get('/customer/partner-profile/{partner_id}', array('as' => 'Get Search Partner', 'uses' => 'APISearchingController@searchingPartnerProfileAndTask'));



    //common api
    Route::group(['middleware' => 'auth:api'], function () {
        #messages
        Route::post('/send-message', array('as' => 'Message send', 'uses' => 'APIMessagingController@store'));
        Route::get('/get-all-messages/order/{order_id}', array('as' => 'Receive ALL Messages', 'uses' => 'APIMessagingController@view'));
        Route::get('/message-notifications', array('as' => 'ALL Message Notification', 'uses' => 'APIMessagingController@getMessageNotification'));
        Route::post('/message/status/update', array('as' => 'Message Update', 'uses' => 'APIMessagingController@messageSeenStatusUpdate'));
        Route::post('/receive-message', array('as' => 'Message Receive', 'uses' => 'APIMessagingController@receiveMessage'));

        #DeviceTokenStore
        Route::post('/device-token/store', array('as' => 'DeviceTokenStore', 'uses' => 'APIDoneAppAuthController@deviceTokenStored'));

        #UserExistenceCheck
        Route::post('/check-user-existence', array('as' => 'CheckUserExistence', 'uses' => 'APIDoneAppAuthController@checkUserExistence'));

        #CloneUserCreate
        Route::post('/clone-user-create', array('as' => 'CloneUserCreate', 'uses' => 'APIDoneAppAuthController@cloneUserCreate'));

        #AllNotifications
        Route::get('/notifications/list', array('as' => 'NotificationsList', 'uses' => 'APIPushNotifyController@getAllNotificationsList'));

        #NotificationSeenStatus
        Route::post('/notifications/seen-status/update', array('as' => 'NotificationSeenStatusUpdate', 'uses' => 'APIPushNotifyController@seenStatusUpdateOfNotifications'));

    });

    //category Lists api
    Route::group(['prefix' => '/categories'], function () {
        Route::get('/', array('as' => 'Category lists', 'uses' => 'APICategoryController@getCategoryLists'));
        Route::get('/{category_id}', array('as' => 'Sub Category lists', 'uses' => 'APICategoryController@getSubCategoryLists'));
    });
    //sub category api
    Route::group(['prefix' => '/tasks'], function () {
        Route::get('/cat-{sub_category_id}/partner-lists', array('as' => 'Sub Category lists', 'uses' => 'APICategoryController@getPartnerListForSubcategory'));
//        Route::get('/cat-{sub_category_id}/partner-lists', array('as' => 'Sub Category lists', 'uses' => 'APICategoryController@filterSubCategory'));
    });

    #UserRemove
    #UserExistenceCheck
    Route::post('/user-profile-remove', array('as' => 'UserRemove', 'uses' => 'APIDoneAppAuthController@userProfileRemove'));


    /*##############
    ## SMS API
    ################*/

    Route::group(['prefix' => '/sms'], function () {

        Route::post('/send/auth-sms', array('as' => 'Authenticate SMS Send', 'uses' => 'APISmsManageController@senAuthenticateOTPSMS'));

        Route::post('/verify/auth-code', array('as' => 'Verify Auth Code', 'uses' => 'APISmsManageController@verifiedAuthCodeSMS'));
        Route::post('/verify/auth-code-2', array('as' => 'Verify Auth Code with authentication', 'uses' => 'APISmsManageController@verifiedAuthCodeSMSwithAuthentication'));
    });

    /*##############
    ## PushNotify API
    ################*/
    Route::post('/push-notification/specific-devices', array('as' => 'PushNotificationSpecificDevice', 'uses' => 'APIPushNotifyController@demoSpecificDevicePushNotificationSending'));
    Route::get('/push-notification/send/notify-{notify_id}', array('as' => 'PushNotificationSend', 'uses' => 'APIPushNotifyController@sendPushNotificationById'));
    Route::post('/pusher/auth', array('as' => 'PusherPrivateChannelAuth', 'uses' => 'APIPushNotifyController@privateChannelAuthentication'));

    /*##############
    ## Settings
    ################*/
    Route::group(['prefix' => '/settings'], function () {
        Route::get('/document', array('as' => 'SettingsDocument', 'uses' => 'APISettingsController@getSettingsDocument'));
    });

    /*#######################
    ## Payment Checkout API
    #########################*/
    Route::group(['prefix' => '/payment'], function () {

        Route::group(['middleware' => 'auth:api'], function () {
            #OrderCheckout
            Route::post('/service-order/checkout', array('as' => 'PaymentServiceOrderCheckout', 'uses' => 'APIPaymentController@getOrderPaymentCheckoutURL'));
        });
        #OrderCheckout
        Route::post('/service-order/callback', array('as' => 'PaymentServiceOrderCallback', 'uses' => 'APIPaymentController@getOrderPaymentCallBackReceived'));

    });


});

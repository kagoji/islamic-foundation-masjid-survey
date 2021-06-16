<?php

namespace App\Jobs;

use App\ServiceOrder;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CustomerOrderPaymentUpdateJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    protected $transaction_data;

    public function __construct($transaction_data)
    {
        $this->transaction_data = $transaction_data;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $now = date('Y-m-d H:i:s');

        try {
            \App\ServiceOrder::confirmOrder($this->transaction_data->payment_service_order_id);
            \App\ServiceOrder::orderPaymentStatusUpdate($this->transaction_data->payment_service_order_id);

            $getOrderDetails = \App\ServiceOrder::leftJoin('service_order_items', 'service_orders.id', '=', 'service_order_items.service_orders_id')
                ->leftJoin('service_partner_info', 'service_partner_info.id', '=', 'service_order_items.service_order_partner_id')
                ->leftJoin('services_categories', 'services_categories.id', '=', 'service_order_items.orders_items_category_id')
                ->leftJoin('service_config', 'service_config.id', '=', 'service_order_items.service_order_config_id')
                ->leftJoin('customer_info', 'customer_info.customer_user_id', '=', 'service_orders.service_order_customer_id')
                ->where('service_orders.id', $this->transaction_data->payment_service_order_id)
                ->first();

            $taskdtl = isset($getOrderDetails->category_name) && $getOrderDetails->category_name ? $getOrderDetails->category_name : (isset($getOrderDetails->service_pricing_title) ? $getOrderDetails->service_pricing_title : '');

            //notification for partner
            $notify_data['user_id'] = $getOrderDetails->partner_user_id;
            $notify_data['notify_type'] = 'task_confirmed';
            $notify_data['notify_title'] = 'Payment made by the customer and confirmed the order(for a accepted task)';
            $notify_data['notify_data'] = 'Order ' . $taskdtl . ' has been confirmed and payment has been made by ' . $getOrderDetails->customer_name;
            $notify_data['notify_redirect_api'] = url('/api/v2/partner/order/' . $this->transaction_data->payment_service_order_id . '/request');
            $notify_data['read'] = 'unseen';
            $notify_data['notify_order_id']= $this->transaction_data->payment_service_order_id;
//            \App\System::APILogWrite('confirm notification log partner', ($notify_data));
            if(isset($getOrderDetails->service_items_id) && $getOrderDetails->service_items_id){
                $notify_data['notify_service_item_id'] = $getOrderDetails->service_items_id;
            } else {
                $notify_data['notify_category_id'] = $getOrderDetails->orders_items_category_id;
            }
            $notify_dtl = \App\Notification::saveNotification($notify_data);

            $partner_notification_settings = \App\NotificationSetting::where('partner_id', $getOrderDetails->service_order_partner_id)->first();
            if(isset($partner_notification_settings->is_task_update_push_notify) && $partner_notification_settings->is_task_update_push_notify == 1){
                dispatch((new PushNotificationSendJob($notify_dtl->id))->onQueue('notification_queue'));
            }
            \App\System::CustomLogWritter("jobs", "job_push_notification_log", 'Notification ID: ' . $notify_dtl->id);

            //notification for customer
            $notify_data = [];
            $notify_data['user_id'] = $getOrderDetails->customer_user_id;
            $notify_data['notify_type'] = 'task_confirmed';
            $notify_data['notify_title'] = 'Payment made by the customer and confirmed the order(for a accepted task)';
            $notify_data['notify_data'] = 'Payment has been made and order ' . $taskdtl . ' has been confirmed.';
            $notify_data['notify_redirect_api'] = url('/api/v2/customer/current/order/' . $this->transaction_data->payment_service_order_id);
            $notify_data['read'] = 'unseen';
            $notify_data['notify_order_id']= $this->transaction_data->payment_service_order_id;
            if(isset($getOrderDetails->service_items_id) && $getOrderDetails->service_items_id){
                $notify_data['notify_service_item_id'] = $getOrderDetails->service_items_id;
            } else {
                $notify_data['notify_category_id'] = $getOrderDetails->orders_items_category_id;
            }
//            \App\System::APILogWrite('confirm notification log customer', ($notify_data));
            $notify_dtl = \App\Notification::saveNotification($notify_data);

            $customer_notification_settings = \App\NotificationSetting::where('customer_id', $getOrderDetails->service_order_customer_id)->first();
            if(isset($customer_notification_settings->is_task_update_push_notify) && $customer_notification_settings->is_task_update_push_notify == 1){
                dispatch((new PushNotificationSendJob($notify_dtl->id))->onQueue('notification_queue'));
            }
            \App\System::CustomLogWritter("jobs", "job_push_notification_log", 'Notification ID: ' . $notify_dtl->id);

            \App\System::CustomLogWritter("jobs", "job_order_update_log", json_encode($this->transaction_data));

        } catch (\Exception $e) {

            $message = "Error-Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            \App\System::ErrorLogWrite($message);
            \App\System::CustomLogWritter("jobs", "job_order_update_log", $message);
        }

    }
}

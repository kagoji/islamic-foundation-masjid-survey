<?php

namespace App\Jobs;

use App\ServiceItemPromote;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class PartnerDealPromotionPaymentUpdateJob implements ShouldQueue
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
        $promote_data = \App\ServiceItemPromote::updatePromotionPaymentId($this->transaction_data);

        //notification for customer
        $notify_data = [];
        $notify_data['user_id'] = $this->transaction_data->payment_user_id;
        $notify_data['notify_type'] = 'deal_promote';
        $notify_data['notify_title'] = 'Deal Promotion payment done';
        $notify_data['notify_data'] = 'Deal Promotion payment done';
        $notify_data['notify_redirect_api'] = url('/api/v2/partner/special-task/' . $promote_data->service_item_id);
        $notify_data['notify_service_item_id'] = $promote_data->service_item_id;
        $notify_data['read'] = 'unseen';
        $notify_dtl = \App\Notification::saveNotification($notify_data);

        $partner_dtl = \App\ServicePartner::where('partner_user_id', $this->transaction_data->payment_user_id)->first();
        $customer_notification_settings = \App\NotificationSetting::where('partner_id', $partner_dtl->id)->first();
        if(isset($customer_notification_settings->is_task_update_push_notify) && $customer_notification_settings->is_task_update_push_notify == 1){
            dispatch((new PushNotificationSendJob($notify_dtl->id))->onQueue('notification_queue'));
        }
        \App\System::CustomLogWritter("jobs", "job_promotion_update_log", json_encode($this->transaction_data));
    }
}

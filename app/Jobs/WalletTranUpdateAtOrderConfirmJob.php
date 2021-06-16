<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class WalletTranUpdateAtOrderConfirmJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    protected $order_id;

    public function __construct($order_id)
    {
        $this->order_id = $order_id;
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
            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", 'Processing Wallet OrderConfirm-> Order ID: ' . $this->order_id);

            \DB::beginTransaction();
            $order_details = \App\PaymentTransaction::getOrderDetailsByID($this->order_id);
            if (empty($order_details))
                throw new \Exception('Order Details missing');

            $partner_wallet = \App\PartnerWallet::where('wallet_partner_id', $order_details->service_order_partner_id)->first();

            #PartnerAndDoneCommission
            $commission = \App\ServicePartnerMeta::where('partner_id',$order_details->service_order_partner_id)->where('meta_key','done_app_commission_rate')->first();

            $commission_rate= isset($commission->meta_value)? $commission->meta_value:10.5;
            $done_commission_amount = $order_details->service_order_grand_total * ($commission_rate/100);
            $partner_amount = $order_details->service_order_grand_total - $done_commission_amount;

            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", 'Wallet OrderConfirm-> Order ID: ' . $this->order_id.' | Total:'.$order_details->service_order_grand_total.' | CommissionRate:'.$commission_rate.' | DoneCommission:'.$done_commission_amount.' | PartnerAmount:'.$partner_amount);

            #PartnerBalanceTran
            $partner_tran['balance_tran_date'] = $now;
            $partner_tran['balance_tran_partner_id'] = isset($order_details->service_order_partner_id) ? $order_details->service_order_partner_id : '';
            $partner_tran['balance_tran_order_id'] = $this->order_id;
            $partner_tran['balance_tran_order_service_name'] = isset($order_details->category_name) ? $order_details->category_name : '';

            #PartnerBalanceTranOrder Debit
            $partner_tran['balance_transaction_account_type'] = 'debit';
            $partner_tran['balance_transaction_type'] = 'order_wallet';
            $partner_tran['balance_tran_currency'] = 'EUR';
            $partner_tran['before_partner_wallet_amount'] = isset($partner_wallet->net_order_wallet_amount) ? $partner_wallet->net_order_wallet_amount : 0;
            $partner_tran['balance_tran_amount'] = $order_details->service_order_grand_total;
            $partner_tran['after_partner_wallet_amount'] = isset($partner_wallet->net_order_wallet_amount) ? ($partner_wallet->net_order_wallet_amount - $order_details->service_order_grand_total) : -$order_details->service_order_grand_total;

            $transaction_history_data = \App\PartnerBalanceTranHistory::insert($partner_tran);
            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", "Partner Tran OrderConfirm  Debit-->" . json_encode($partner_tran));

            #PartnerBalanceTranCurrent Credit
            $partner_tran['balance_transaction_account_type'] = 'credit';
            $partner_tran['balance_transaction_type'] = 'current_wallet';
            $partner_tran['balance_tran_currency'] = 'EUR';
            $partner_tran['before_partner_wallet_amount'] = isset($partner_wallet->net_current_wallet_amount) ? $partner_wallet->net_current_wallet_amount : 0;
            $partner_tran['balance_tran_amount'] = $partner_amount;
            $partner_tran['after_partner_wallet_amount'] = isset($partner_wallet->net_current_wallet_amount) ? ($partner_wallet->net_current_wallet_amount + $partner_amount) : $partner_amount;

            $transaction_history_data = \App\PartnerBalanceTranHistory::insert($partner_tran);
            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", "Partner Tran OrderConfirm Credit-->" . json_encode($partner_tran));



            #PartnerWallet
            $partner_wallet_tran['wallet_partner_id'] = isset($order_details->service_order_partner_id) ? $order_details->service_order_partner_id : '';
            $partner_wallet_tran['net_order_wallet_amount'] = isset($partner_wallet->net_order_wallet_amount) ? ($partner_wallet->net_order_wallet_amount - $order_details->service_order_grand_total) : -$order_details->service_order_grand_total;
            $partner_wallet_tran['net_current_wallet_amount'] = isset($partner_wallet->net_current_wallet_amount) ? ($partner_wallet->net_current_wallet_amount + $partner_amount) : $partner_amount;

            $transaction_wallet_data = \App\PartnerWallet::updateorCreate(
                [
                    'wallet_partner_id' => $partner_wallet_tran['wallet_partner_id'],
                ],
                $partner_wallet_tran
            );
            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", "Partner OrderConfirm Wallet -->" . json_encode($transaction_wallet_data));


            #DoneAppTransaction
            $done_wallet = \App\DoneAppWallet::where('done_wallet_name', 'DoneApp')->first();

            $done_tran['done_tran_date'] = $now;
            $done_tran['done_tran_partner_id'] = isset($order_details->service_order_partner_id) ? $order_details->service_order_partner_id : '';
            $done_tran['done_tran_service_id'] = $this->order_id;
            $done_tran['done_tran_service_desc'] = isset($order_details->category_name) ? $order_details->category_name : '';


            #DoneAppTransaction Debit
            $done_tran['done_tran_account_type'] = 'debit';
            $done_tran['done_transaction_type'] = 'order';
            $done_tran['done_tran_currency'] = 'EUR';
            $done_tran['before_done_balance_amount'] = isset($done_wallet->done_net_order_amount) ? $done_wallet->done_net_order_amount : 0;
            $done_tran['done_tran_amount'] = $order_details->service_order_grand_total;
            $done_tran['after_done_balance_amount'] = isset($done_wallet->done_net_order_amount) ? ($done_wallet->done_net_order_amount - $order_details->service_order_grand_total) : -$order_details->service_order_grand_total;

            $done_tran_history_data = \App\DoneAppTransaction::insert($done_tran);
            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", "DoneApp OrderConfirm Tran Debit-->" . json_encode($done_tran));


            #DoneAppTransaction Credit
            $done_tran['done_tran_account_type'] = 'credit';
            $done_tran['done_transaction_type'] = 'commission';
            $done_tran['done_tran_currency'] = 'EUR';
            $done_tran['before_done_balance_amount'] = isset($done_wallet->done_net_commission_amount) ? $done_wallet->done_net_commission_amount : 0;
            $done_tran['done_tran_amount'] = $done_commission_amount;
            $done_tran['after_done_balance_amount'] = isset($done_wallet->done_net_commission_amount) ? ($done_wallet->done_net_commission_amount + $done_commission_amount) : $done_commission_amount;

            $done_tran_history_data = \App\DoneAppTransaction::insert($done_tran);
            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", "DoneApp OrderConfirm Tran Credit-->" . json_encode($done_tran));

            #DoneAppTransaction Locked Credit
            $done_tran['done_tran_account_type'] = 'credit';
            $done_tran['done_transaction_type'] = 'locked';
            $done_tran['done_tran_currency'] = 'EUR';
            $done_tran['before_done_balance_amount'] = isset($done_wallet->done_net_locked_amount) ? $done_wallet->done_net_locked_amount : 0;
            $done_tran['done_tran_amount'] = $partner_amount;
            $done_tran['after_done_balance_amount'] = isset($done_wallet->done_net_locked_amount) ? ($done_wallet->done_net_locked_amount + $partner_amount) : $partner_amount;

            $done_tran_history_data = \App\DoneAppTransaction::insert($done_tran);
            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", "DoneApp OrderConfirm Tran Locked Credit-->" . json_encode($done_tran));


            #DoneAppWallet
            $done_wallet_tran['done_wallet_name'] = 'DoneApp';
            $done_wallet_tran['done_net_order_amount'] = isset($done_wallet->done_net_order_amount) ? ($done_wallet->done_net_order_amount - $order_details->service_order_grand_total) : -$order_details->service_order_grand_total;
            $done_wallet_tran['done_net_commission_amount'] = isset($done_wallet->done_net_commission_amount) ? ($done_wallet->done_net_commission_amount + $done_commission_amount) : $done_commission_amount;
            $done_wallet_tran['done_net_locked_amount'] = isset($done_wallet->done_net_locked_amount) ? ($done_wallet->done_net_locked_amount + $partner_amount) : $partner_amount;

            $done_wallet_tran_data = \App\DoneAppWallet::updateorCreate(
                [
                    'done_wallet_name' => $done_wallet_tran['done_wallet_name'],
                ],
                $done_wallet_tran
            );
            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", "DoneApp OrderConfirm Wallet -->" . json_encode($done_wallet_tran_data));


            #PartnerPaymentLocked
            $mature_locked['matured_lock_partner_id']=isset($order_details->service_order_partner_id) ? $order_details->service_order_partner_id : '';
            $mature_locked['matured_lock_order_id']=$this->order_id;
            $mature_locked['matured_lock_order_service_name']=isset($order_details->category_name) ? $order_details->category_name : '';
            $mature_locked['matured_lock_wallet_currency']='EUR';
            $mature_locked['matured_lock_amount'] = $partner_amount;
            $mature_locked['lock_date'] = $now;
            $mature_locked['matured_date'] = date('Y-m-d H:i:s',strtotime("+7 day"));

            $mature_locked_data = \App\PartnerMaturedLock::updateorCreate(
                [
                    'matured_lock_partner_id' => $mature_locked['matured_lock_partner_id'],
                    'matured_lock_order_id' => $mature_locked['matured_lock_order_id'],
                ],
                $mature_locked
            );
            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", "OrderConfirm PaymentLocked -->" . json_encode($mature_locked_data));

            \DB::commit();



            #PartnerNotification
            $partner_info = \App\ServicePartner::where('id', $order_details->service_order_partner_id)->first();
            $notify_data = [];
            $notify_data['user_id'] = isset($partner_info->partner_user_id) ? $partner_info->partner_user_id : '';
            $notify_data['notify_type'] = 'done_app_wallet';
            $notify_data['notify_title'] = 'DoneApp Wallet';
            $notify_data['notify_data'] = 'DoneApp Current wallet is credited with EUR ' . $partner_amount. ' on ' . date('d-M-Y  H:i:s A T',strtotime($now)).'. Your Current Wallet Balance is EUR '.$transaction_wallet_data->net_current_wallet_amount.'. Thanks.';
            $notify_data['notify_redirect_api'] = url('/api/v2/partner/current/order/' . $this->order_id);
            $notify_data['read'] = 'unseen';
            $notify_data['notify_order_id'] = $this->order_id;
            if (isset($order_details->service_items_id) && $order_details->service_items_id) {
                $notify_data['notify_service_item_id'] = $order_details->service_items_id;
            } else {
                $notify_data['notify_category_id'] = $order_details->orders_items_category_id;
            }

            $notify_dtl = \App\Notification::saveNotification($notify_data);
            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", "OrderConfirm Wallet Notification ADD -->" . json_encode($notify_dtl));

            #NotificationJobQueueAdd
            dispatch((new PushNotificationSendJob($notify_dtl->id))->onQueue('notification_queue'));
            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", "OrderConfirm Wallet Notification Job Send ID-->" . $notify_dtl->id);
            \App\System::CustomLogWritter("jobs", "job_push_notification_log", 'Notification ID: ' . $notify_dtl->id);


            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", 'Complete Wallet OrderConfirm Update-> Order ID: ' . $this->order_id);



        } catch (\Exception $e) {

            \DB::rollback();
            $message = "Error-Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            \App\System::ErrorLogWrite($message);
            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", 'Failed Wallet OrderConfirm Update-> Order ID: ' . $this->order_id);
        }
    }
}

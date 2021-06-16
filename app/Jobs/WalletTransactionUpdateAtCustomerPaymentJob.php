<?php

namespace App\Jobs;

use Dompdf\Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class WalletTransactionUpdateAtCustomerPaymentJob implements ShouldQueue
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
            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", 'Processing Wallet Order Update-> Order ID: ' . $this->transaction_data->payment_service_order_id);

            \DB::beginTransaction();
            $order_details = \App\PaymentTransaction::getOrderDetailsByID($this->transaction_data->payment_service_order_id);
            if (empty($order_details))
                throw new \Exception('Order Details missing');
            $partner_wallet = \App\PartnerWallet::where('wallet_partner_id', $order_details->service_order_partner_id)->first();


            #PartnerBalanceTran
            $partner_tran['balance_tran_date'] = $this->transaction_data->payment_at;
            $partner_tran['balance_tran_partner_id'] = isset($order_details->service_order_partner_id) ? $order_details->service_order_partner_id : '';
            $partner_tran['balance_tran_order_id'] = $this->transaction_data->payment_service_order_id;
            $partner_tran['balance_tran_order_service_name'] = isset($order_details->category_name) ? $order_details->category_name : '';
            $partner_tran['balance_transaction_account_type'] = 'credit';
            $partner_tran['balance_transaction_type'] = 'order_wallet';
            $partner_tran['balance_tran_currency'] = $this->transaction_data->payment_service_currency;
            $partner_tran['before_partner_wallet_amount'] = isset($partner_wallet->net_order_wallet_amount) ? $partner_wallet->net_order_wallet_amount : 0;
            $partner_tran['balance_tran_amount'] = $this->transaction_data->payment_service_amount;
            $partner_tran['after_partner_wallet_amount'] = isset($partner_wallet->net_order_wallet_amount) ? ($partner_wallet->net_order_wallet_amount + $this->transaction_data->payment_service_amount) : $this->transaction_data->payment_service_amount;

            $transaction_history_data = \App\PartnerBalanceTranHistory::insert($partner_tran);
            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", "Partner Tran-->" . json_encode($partner_tran));


            #PartnerWallet
            $partner_wallet_tran['wallet_partner_id'] = isset($order_details->service_order_partner_id) ? $order_details->service_order_partner_id : '';
            $partner_wallet_tran['net_order_wallet_amount'] = isset($partner_wallet->net_order_wallet_amount) ? ($partner_wallet->net_order_wallet_amount + $this->transaction_data->payment_service_amount) : $this->transaction_data->payment_service_amount;

            $transaction_wallet_data = \App\PartnerWallet::updateorCreate(
                [
                    'wallet_partner_id' => $partner_wallet_tran['wallet_partner_id'],
                ],
                $partner_wallet_tran
            );
            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", "Partner Wallet -->" . json_encode($transaction_wallet_data));


            #DoneAppTransaction
            $done_wallet = \App\DoneAppWallet::where('done_wallet_name', 'DoneApp')->first();

            $done_tran['done_tran_date'] = $this->transaction_data->payment_at;
            $done_tran['done_tran_partner_id'] = isset($order_details->service_order_partner_id) ? $order_details->service_order_partner_id : '';
            $done_tran['done_tran_service_id'] = $this->transaction_data->payment_service_order_id;
            $done_tran['done_tran_service_desc'] = isset($order_details->category_name) ? $order_details->category_name : '';
            $done_tran['done_tran_account_type'] = 'credit';
            $done_tran['done_transaction_type'] = 'order';
            $done_tran['done_tran_currency'] = $this->transaction_data->payment_service_currency;
            $done_tran['before_done_balance_amount'] = isset($done_wallet->done_net_order_amount) ? $done_wallet->done_net_order_amount : 0;
            $done_tran['done_tran_amount'] = $this->transaction_data->payment_service_amount;
            $done_tran['after_done_balance_amount'] = isset($done_wallet->done_net_order_amount) ? ($done_wallet->done_net_order_amount + $this->transaction_data->payment_service_amount) : $this->transaction_data->payment_service_amount;

            $done_tran_history_data = \App\DoneAppTransaction::insert($done_tran);
            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", "DoneApp Tran-->" . json_encode($done_tran));

            #DoneAppWallet
            $done_wallet_tran['done_wallet_name'] = 'DoneApp';
            $done_wallet_tran['done_net_order_amount'] = isset($done_wallet->done_net_order_amount) ? ($done_wallet->done_net_order_amount + $this->transaction_data->payment_service_amount) : $this->transaction_data->payment_service_amount;

            $done_wallet_tran_data = \App\DoneAppWallet::updateorCreate(
                [
                    'done_wallet_name' => $done_wallet_tran['done_wallet_name'],
                ],
                $done_wallet_tran
            );
            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", "DoneApp Wallet -->" . json_encode($done_wallet_tran_data));
            \DB::commit();



            #PartnerNotification
            $partner_info = \App\ServicePartner::where('id', $order_details->service_order_partner_id)->first();
            $notify_data = [];
            $notify_data['user_id'] = isset($partner_info->partner_user_id) ? $partner_info->partner_user_id : '';
            $notify_data['notify_type'] = 'done_app_wallet';
            $notify_data['notify_title'] = 'DoneApp Wallet';
            $notify_data['notify_data'] = 'DoneApp Order wallet is credited with ' . $this->transaction_data->payment_service_currency. ' ' . $this->transaction_data->payment_service_amount . ' on ' . date('d-M-Y  H:i:s A T',strtotime($this->transaction_data->payment_at)).'. Your Order Wallet Balance is '.$this->transaction_data->payment_service_currency.' '.$transaction_wallet_data->net_order_wallet_amount.'. Thanks.';
            $notify_data['notify_redirect_api'] = url('/api/v2/partner/current/order/' . $this->transaction_data->payment_service_order_id);
            $notify_data['read'] = 'unseen';
            $notify_data['notify_order_id'] = $this->transaction_data->payment_service_order_id;
            if (isset($order_details->service_items_id) && $order_details->service_items_id) {
                $notify_data['notify_service_item_id'] = $order_details->service_items_id;
            } else {
                $notify_data['notify_category_id'] = $order_details->orders_items_category_id;
            }

            $notify_dtl = \App\Notification::saveNotification($notify_data);
            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", "Wallet Notification ADD -->" . json_encode($notify_dtl));

            #NotificationJobQueueAdd
            dispatch((new PushNotificationSendJob($notify_dtl->id))->onQueue('notification_queue'));
            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", "Wallet Notification Job Send ID-->" . $notify_dtl->id);
            \App\System::CustomLogWritter("jobs", "job_push_notification_log", 'Notification ID: ' . $notify_dtl->id);


            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", 'Complete Wallet Order Update-> Order ID: ' . $this->transaction_data->payment_service_order_id);



        } catch (\Exception $e) {

            \DB::rollback();
            $message = "Error-Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            \App\System::ErrorLogWrite($message);
            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", 'Failed Wallet Order Update-> Order ID: ' . $this->transaction_data->payment_service_order_id);
        }
    }
}

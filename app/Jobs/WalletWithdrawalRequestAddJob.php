<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class WalletWithdrawalRequestAddJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    protected $withdrawal_tran_id;

    public function __construct($withdrawal_tran_id)
    {
        $this->withdrawal_tran_id = $withdrawal_tran_id;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {

            $now = date('Y-m-d H:i:s');
            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", 'Processing Withdrawal Add-> Withdrawal ID: ' . $this->withdrawal_tran_id);

            \DB::beginTransaction();
            $withdrawal_info = \App\PartnerWithdrawalHistories::where('id',$this->withdrawal_tran_id)->first();


            if (!isset($withdrawal_info->id))
                throw new \Exception('Invalid Withdrawal Tran ID');

            $partner_info = \App\ServicePartner::where('id',$withdrawal_info->withdrawal_tran_partner_id)->first();
            $partner_wallet = \App\PartnerWallet::where('wallet_partner_id', $partner_info->id)->first();


            #PartnerBalance Available
            $partner_tran['balance_tran_date'] = $now;
            $partner_tran['balance_tran_partner_id'] = isset($partner_info->id) ? $partner_info->id : '';
            $partner_tran['balance_tran_order_id'] = $this->withdrawal_tran_id;
            $partner_tran['balance_tran_order_service_name'] = $withdrawal_info->withdrawal_tran_desc;
            $partner_tran['balance_tran_currency'] = $withdrawal_info->withdrawal_tran_currency;

            #PartnerBalance Available Debit
            $partner_tran['balance_transaction_account_type'] = 'debit';
            $partner_tran['balance_transaction_type'] = 'available_wallet';
            $partner_tran['before_partner_wallet_amount'] = isset($partner_wallet->net_available_wallet_amount) ? $partner_wallet->net_available_wallet_amount : 0;
            $partner_tran['balance_tran_amount'] = $withdrawal_info->withdrawal_tran_amount;
            $partner_tran['after_partner_wallet_amount'] = isset($partner_wallet->net_available_wallet_amount) ? ($partner_wallet->net_available_wallet_amount - $withdrawal_info->withdrawal_tran_amount) : -$withdrawal_info->withdrawal_tran_amount;

            $transaction_history_data = \App\PartnerBalanceTranHistory::insert($partner_tran);
            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", "Withdrawal Partner Tran Debit-->" . json_encode($partner_tran));


            #PartnerBalanceWithdrawal Credit
            $partner_tran['balance_transaction_account_type'] = 'credit';
            $partner_tran['balance_transaction_type'] = 'withdrawal';
            $partner_tran['before_partner_wallet_amount'] = isset($partner_wallet->net_withdrawal_amount) ? $partner_wallet->net_withdrawal_amount : 0;
            $partner_tran['balance_tran_amount'] = $withdrawal_info->withdrawal_tran_amount;
            $partner_tran['after_partner_wallet_amount'] = isset($partner_wallet->net_withdrawal_amount) ? ($partner_wallet->net_withdrawal_amount + $withdrawal_info->withdrawal_tran_amount) : $withdrawal_info->withdrawal_tran_amount;

            $transaction_history_data = \App\PartnerBalanceTranHistory::insert($partner_tran);
            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", "Withdrawal Partner Tran Credit-->" . json_encode($partner_tran));



            #PartnerWallet
            $partner_wallet_tran['wallet_partner_id'] = isset($partner_info->id) ? $partner_info->id : '';
            $partner_wallet_tran['net_available_wallet_amount'] = isset($partner_wallet->net_available_wallet_amount) ? ($partner_wallet->net_available_wallet_amount - $withdrawal_info->withdrawal_tran_amount) : -$withdrawal_info->withdrawal_tran_amount;
            $partner_wallet_tran['net_withdrawal_amount'] = isset($partner_wallet->net_withdrawal_amount) ? ($partner_wallet->net_withdrawal_amount + $withdrawal_info->withdrawal_tran_amount) : $withdrawal_info->withdrawal_tran_amount;

            $transaction_wallet_data = \App\PartnerWallet::updateorCreate(
                [
                    'wallet_partner_id' => $partner_wallet_tran['wallet_partner_id'],
                ],
                $partner_wallet_tran
            );
            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", "Withdrawal Partner Wallet -->" . json_encode($transaction_wallet_data));

            \DB::commit();


            #PartnerNotification

            $notify_data = [];
            $notify_data['user_id'] = isset($partner_info->partner_user_id) ? $partner_info->partner_user_id : '';
            $notify_data['notify_type'] = 'done_app_wallet';
            $notify_data['notify_title'] = 'DoneApp Wallet';
            $notify_data['notify_data'] = 'DoneApp Withdrawal amount is '.$withdrawal_info->withdrawal_tran_currency. ' ' . $withdrawal_info->withdrawal_tran_amount. ' on ' . date('d-M-Y  H:i:s A T',strtotime($withdrawal_info->withdrawal_tran_date)).'. Your withdrawal request has been received and will be processed shortly. Thanks.';
            $notify_data['notify_redirect_api'] = url('/api/v2/partner/wallet/withdrawal');
            $notify_data['read'] = 'unseen';
            $notify_data['notify_order_id'] = $withdrawal_info->id;


            $notify_dtl = \App\Notification::saveNotification($notify_data);
            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", "Withdrawal Wallet Notification ADD -->" . json_encode($notify_dtl));

            #NotificationJobQueueAdd
            dispatch((new PushNotificationSendJob($notify_dtl->id))->onQueue('notification_queue'));
            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", "Withdrawal Wallet Notification Job Send ID-->" . $notify_dtl->id);
            \App\System::CustomLogWritter("jobs", "job_push_notification_log", 'Notification ID: ' . $notify_dtl->id);


            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", 'Wallet Withdrawal Compelte-> Withdrawal ID: ' . $this->withdrawal_tran_id);


        } catch (\Exception $e) {

            \DB::rollback();
            $message = "Error-Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            \App\System::ErrorLogWrite($message);
            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", 'Failed Wallet Withdrawal Update-> Withdrawal ID: ' . $this->withdrawal_tran_id);
        }
    }
}

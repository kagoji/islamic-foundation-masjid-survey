<?php

namespace App\Jobs;

use App\PartnerMaturedLock;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class WalletUpdaeAtPaymentMaturedJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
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

            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", 'Received Wallet CronJob');

            $all_matured_data = \App\PartnerMaturedLock::whereDate('matured_date','<=',date('Y-m-d'))
                ->where('matured_lock_status','locked')
                ->whereNull('unlock_date')
                ->get();


            if(count($all_matured_data)>0){

                foreach ($all_matured_data as $key => $matured_data){

                    \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", 'Processing Wallet CronJob-> Matured ID: ' . $matured_data->id);

                    \DB::beginTransaction();

                    $partner_wallet = \App\PartnerWallet::where('wallet_partner_id', $matured_data->matured_lock_partner_id)->first();

                    #PartnerBalanceTran
                    $partner_tran['balance_tran_date'] = $now;
                    $partner_tran['balance_tran_partner_id'] = isset($matured_data->matured_lock_partner_id) ? $matured_data->matured_lock_partner_id : '';
                    $partner_tran['balance_tran_order_id'] = $matured_data->matured_lock_order_id;
                    $partner_tran['balance_tran_order_service_name'] = isset($matured_data->matured_lock_order_service_name)? $matured_data->matured_lock_order_service_name : '';

                    #PartnerBalanceTranOrder Debit
                    $partner_tran['balance_transaction_account_type'] = 'debit';
                    $partner_tran['balance_transaction_type'] = 'current_wallet';
                    $partner_tran['balance_tran_currency'] = isset($matured_data->matured_lock_wallet_currency) ? $matured_data->matured_lock_wallet_currency : '';
                    $partner_tran['before_partner_wallet_amount'] = isset($partner_wallet->net_current_wallet_amount) ? $partner_wallet->net_current_wallet_amount : 0;
                    $partner_tran['balance_tran_amount'] = $matured_data->matured_lock_amount;
                    $partner_tran['after_partner_wallet_amount'] = isset($partner_wallet->net_current_wallet_amount) ? ($partner_wallet->net_current_wallet_amount - $matured_data->matured_lock_amount) : -$matured_data->matured_lock_amount;

                    $transaction_history_data = \App\PartnerBalanceTranHistory::insert($partner_tran);
                    \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", "Partner Tran CronJob  Debit-->" . json_encode($partner_tran));

                    #PartnerBalanceTranCurrent Credit
                    $partner_tran['balance_transaction_account_type'] = 'credit';
                    $partner_tran['balance_transaction_type'] = 'available_wallet';
                    $partner_tran['balance_tran_currency'] =  isset($matured_data->matured_lock_wallet_currency) ? $matured_data->matured_lock_wallet_currency : '';
                    $partner_tran['before_partner_wallet_amount'] = isset($partner_wallet->net_available_wallet_amount) ? $partner_wallet->net_available_wallet_amount : 0;
                    $partner_tran['balance_tran_amount'] = $matured_data->matured_lock_amount;
                    $partner_tran['after_partner_wallet_amount'] = isset($partner_wallet->net_available_wallet_amount) ? ($partner_wallet->net_available_wallet_amount + $matured_data->matured_lock_amount) : $matured_data->matured_lock_amount;

                    $transaction_history_data = \App\PartnerBalanceTranHistory::insert($partner_tran);
                    \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", "Partner Tran CronJob Credit-->" . json_encode($partner_tran));



                    #PartnerWallet
                    $partner_wallet_tran['wallet_partner_id'] = isset($matured_data->matured_lock_partner_id) ? $matured_data->matured_lock_partner_id : '';
                    $partner_wallet_tran['net_current_wallet_amount'] = isset($partner_wallet->net_current_wallet_amount) ? ($partner_wallet->net_current_wallet_amount - $matured_data->matured_lock_amount) : -$matured_data->matured_lock_amount;
                    $partner_wallet_tran['net_available_wallet_amount'] = isset($partner_wallet->net_available_wallet_amount) ? ($partner_wallet->net_available_wallet_amount + $matured_data->matured_lock_amount) : $matured_data->matured_lock_amount;

                    $transaction_wallet_data = \App\PartnerWallet::updateorCreate(
                        [
                            'wallet_partner_id' => $partner_wallet_tran['wallet_partner_id'],
                        ],
                        $partner_wallet_tran
                    );
                    \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", "Partner CronJob Wallet -->" . json_encode($transaction_wallet_data));


                    #DoneAppTransaction
                    $done_wallet = \App\DoneAppWallet::where('done_wallet_name', 'DoneApp')->first();

                    $done_tran['done_tran_date'] = $now;
                    $done_tran['done_tran_partner_id'] = isset($matured_data->matured_lock_partner_id) ? $matured_data->matured_lock_partner_id : '';
                    $done_tran['done_tran_service_id'] = $matured_data->matured_lock_order_id;;
                    $done_tran['done_tran_service_desc'] = isset($matured_data->matured_lock_order_service_name) ? $matured_data->matured_lock_order_service_name : '';
                    $done_tran['done_tran_currency'] =  isset($matured_data->matured_lock_wallet_currency) ? $matured_data->matured_lock_wallet_currency : '';


                    #DoneAppTransaction Debit
                    $done_tran['done_tran_account_type'] = 'debit';
                    $done_tran['done_transaction_type'] = 'locked';
                    $done_tran['before_done_balance_amount'] = isset($done_wallet->done_net_locked_amount) ? $done_wallet->done_net_locked_amount : 0;
                    $done_tran['done_tran_amount'] = $matured_data->matured_lock_amount;
                    $done_tran['after_done_balance_amount'] = isset($done_wallet->done_net_locked_amount) ? ($done_wallet->done_net_locked_amount - $matured_data->matured_lock_amount) : -$matured_data->matured_lock_amount;

                    $done_tran_history_data = \App\DoneAppTransaction::insert($done_tran);
                    \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", "DoneApp CronJob Tran Debit-->" . json_encode($done_tran));


                    #DoneAppTransaction Credit
                    $done_tran['done_tran_account_type'] = 'credit';
                    $done_tran['done_transaction_type'] = 'available';
                    $done_tran['before_done_balance_amount'] = isset($done_wallet->done_net_available_amount) ? $done_wallet->done_net_available_amount : 0;
                    $done_tran['done_tran_amount'] = $matured_data->matured_lock_amount;
                    $done_tran['after_done_balance_amount'] = isset($done_wallet->done_net_available_amount) ? ($done_wallet->done_net_available_amount + $matured_data->matured_lock_amount) : $matured_data->matured_lock_amount;

                    $done_tran_history_data = \App\DoneAppTransaction::insert($done_tran);
                    \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", "DoneApp CronJob Tran Credit-->" . json_encode($done_tran));

                    #DoneAppWallet
                    $done_wallet_tran['done_wallet_name'] = 'DoneApp';
                    $done_wallet_tran['done_net_locked_amount'] = isset($done_wallet->done_net_locked_amount) ? ($done_wallet->done_net_locked_amount - $matured_data->matured_lock_amount) : -$matured_data->matured_lock_amount;
                    $done_wallet_tran['done_net_available_amount'] = isset($done_wallet->done_net_available_amount) ? ($done_wallet->done_net_available_amount + $matured_data->matured_lock_amount) : $matured_data->matured_lock_amount;

                    $done_wallet_tran_data = \App\DoneAppWallet::updateorCreate(
                        [
                            'done_wallet_name' => $done_wallet_tran['done_wallet_name'],
                        ],
                        $done_wallet_tran
                    );
                    \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", "DoneApp CronJob Wallet -->" . json_encode($done_wallet_tran_data));

                    #MaturedUpdate
                    $mature_locked_data = \App\PartnerMaturedLock::where('id',$matured_data->id)->update(['matured_lock_status'=>'matured','unlock_date'=>$now]);

                    \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", "CronJob PaymentMatured update--> Matured ID: " . $matured_data->id);

                    \DB::commit();


                    #PartnerNotification
                    $partner_info = \App\ServicePartner::where('id', $matured_data->matured_lock_partner_id)->first();

                    $notify_data = [];
                    $notify_data['user_id'] = isset($partner_info->partner_user_id) ? $partner_info->partner_user_id : '';
                    $notify_data['notify_type'] = 'done_app_wallet';
                    $notify_data['notify_title'] = 'DoneApp Wallet';
                    $notify_data['notify_data'] = 'DoneApp Available wallet is credited with '.$matured_data->matured_lock_wallet_currency. ' ' . $matured_data->matured_lock_amount. ' on ' . date('d-M-Y  H:i:s A T',strtotime($now)).'. Your Current Wallet Balance is EUR '.$transaction_wallet_data->done_net_available_amount.'. Thanks.';
                    $notify_data['notify_redirect_api'] = url('/api/v2/partner/current/order/' . $matured_data->matured_lock_order_id);
                    $notify_data['read'] = 'unseen';
                    $notify_data['notify_order_id'] = $matured_data->matured_lock_order_id;


                    $notify_dtl = \App\Notification::saveNotification($notify_data);
                    \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", "CronJob Wallet Notification ADD -->" . json_encode($notify_dtl));

                    #NotificationJobQueueAdd
                    dispatch((new PushNotificationSendJob($notify_dtl->id))->onQueue('notification_queue'));
                    \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", "CronJob Wallet Notification Job Send ID-->" . $notify_dtl->id);
                    \App\System::CustomLogWritter("jobs", "job_push_notification_log", 'Notification ID: ' . $notify_dtl->id);


                    \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", 'Wallet CronJob Compelte-> Matured ID: ' . $matured_data->id);

                }
            }

            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", 'Complete Total Wallet CronJob-> Count: ' . count($all_matured_data));



        } catch (\Exception $e) {

            \DB::rollback();
            $message = "Error-Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            \App\System::ErrorLogWrite($message);
            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", 'Failed Wallet CronJob Update -> Matured ID :'.$matured_data->id);
        }
    }
}

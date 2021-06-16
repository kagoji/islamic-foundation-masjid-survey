<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class WalletUpdateAtPartnerPaymentJob implements ShouldQueue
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
        try {
            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", 'Processing DealPromotion Update-> Order ID: ' . $this->transaction_data->payment_service_order_id);

            \DB::beginTransaction();
            $partner_info = \App\ServicePartner::where('partner_user_id',$this->transaction_data->payment_user_id)->first();

            if (empty($partner_info))
                throw new \Exception('Partner Details missing');
            $partner_wallet = \App\PartnerWallet::where('wallet_partner_id', $partner_info->id)->first();


            #PartnerBalanceTran
            $partner_tran['balance_tran_date'] = $this->transaction_data->payment_at;
            $partner_tran['balance_tran_partner_id'] = isset($partner_info->id) ? $partner_info->id : '';
            $partner_tran['balance_tran_order_id'] = $this->transaction_data->payment_service_order_id;
            $partner_tran['balance_tran_order_service_name'] = $this->transaction_data->payment_service_description;
            $partner_tran['balance_transaction_account_type'] = 'credit';
            $partner_tran['balance_transaction_type'] = 'deal_promotion';
            $partner_tran['balance_tran_currency'] = $this->transaction_data->payment_service_currency;
            $partner_tran['before_partner_wallet_amount'] = isset($partner_wallet->net_deal_promotion_amount) ? $partner_wallet->net_deal_promotion_amount : 0;
            $partner_tran['balance_tran_amount'] = $this->transaction_data->payment_service_amount;
            $partner_tran['after_partner_wallet_amount'] = isset($partner_wallet->net_deal_promotion_amount) ? ($partner_wallet->net_deal_promotion_amount + $this->transaction_data->payment_service_amount) : $this->transaction_data->payment_service_amount;

            $transaction_history_data = \App\PartnerBalanceTranHistory::insert($partner_tran);
            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", "DealPromotion Partner Tran Credit-->" . json_encode($partner_tran));


            #PartnerWallet
            $partner_wallet_tran['wallet_partner_id'] = isset($partner_info->id) ? $partner_info->id : '';
            $partner_wallet_tran['net_deal_promotion_amount'] = isset($partner_wallet->net_deal_promotion_amount) ? ($partner_wallet->net_deal_promotion_amount + $this->transaction_data->payment_service_amount) : $this->transaction_data->payment_service_amount;

            $transaction_wallet_data = \App\PartnerWallet::updateorCreate(
                [
                    'wallet_partner_id' => $partner_wallet_tran['wallet_partner_id'],
                ],
                $partner_wallet_tran
            );
            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", "DealPromotion Partner Wallet -->" . json_encode($transaction_wallet_data));



            #DoneAppTransaction
            $done_wallet = \App\DoneAppWallet::where('done_wallet_name', 'DoneApp')->first();

            $done_tran['done_tran_date'] = $this->transaction_data->payment_at;
            $done_tran['done_tran_partner_id'] = isset($partner_info->id) ? $partner_info->id : '';
            $done_tran['done_tran_service_id'] = $this->transaction_data->payment_service_order_id;
            $done_tran['done_tran_service_desc'] = $this->transaction_data->payment_service_description;
            $done_tran['done_tran_account_type'] = 'credit';
            $done_tran['done_transaction_type'] = 'deal_promotion';
            $done_tran['done_tran_currency'] = $this->transaction_data->payment_service_currency;
            $done_tran['before_done_balance_amount'] = isset($done_wallet->done_net_deal_promotion_amount) ? $done_wallet->done_net_deal_promotion_amount : 0;
            $done_tran['done_tran_amount'] = $this->transaction_data->payment_service_amount;
            $done_tran['after_done_balance_amount'] = isset($done_wallet->done_net_deal_promotion_amount) ? ($done_wallet->done_net_deal_promotion_amount + $this->transaction_data->payment_service_amount) : $this->transaction_data->payment_service_amount;

            $done_tran_history_data = \App\DoneAppTransaction::insert($done_tran);
            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", "DealPromotion DoneApp Tran-->" . json_encode($done_tran));

            #DoneAppWallet
            $done_wallet_tran['done_wallet_name'] = 'DoneApp';
            $done_wallet_tran['done_net_deal_promotion_amount'] = isset($done_wallet->done_net_deal_promotion_amount) ? ($done_wallet->done_net_deal_promotion_amount + $this->transaction_data->payment_service_amount) : $this->transaction_data->payment_service_amount;

            $done_wallet_tran_data = \App\DoneAppWallet::updateorCreate(
                [
                    'done_wallet_name' => $done_wallet_tran['done_wallet_name'],
                ],
                $done_wallet_tran
            );
            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", "DealPromotion DoneApp Wallet -->" . json_encode($done_wallet_tran_data));
            \DB::commit();


            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", 'Complete DealPromotion Wallet Update-> Order ID: ' . $this->transaction_data->payment_service_order_id);

        } catch (\Exception $e) {

            \DB::rollback();
            $message = "Error-Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            \App\System::ErrorLogWrite($message);
            \App\System::CustomLogWritter("jobs", "job_wallet_tran_update_log", 'Failed Wallet DealPromotion Update-> Order ID: ' . $this->transaction_data->payment_service_order_id);
        }
    }
}

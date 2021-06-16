<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class PartnerDealPromotionPaymentTransactionJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    protected $callback_payload;
    public function __construct($callback_payload)
    {
        $this->callback_payload = $callback_payload;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $now = date('Y-m-d H:i:s');

        try{
            #PaymentTransaction
            $payment_data['payment_user_id'] = $this->callback_payload['payment_user_id'];
            $payment_data['payment_user_type'] = 'partner';
            $payment_data['payment_service_order_id'] = $this->callback_payload['item_promotion_id'];
            $payment_data['payment_service_description'] = isset($this->callback_payload['purchase']['products'][0]['name'])?$this->callback_payload['purchase']['products'][0]['name']:'';
            $payment_data['payment_service_currency'] = $this->callback_payload['payment']['currency'];
            $payment_data['payment_service_amount'] = $this->callback_payload['payment']['amount']/100;
            $payment_data['payment_at'] = date('Y-m-d H:i:s',$this->callback_payload['payment']['paid_on']);
            $payment_data['payment_status'] = $this->callback_payload['status'];
            $payment_data['payment_transactions'] = $this->callback_payload['id'];
            $payment_data['payment_source_country'] = $this->callback_payload['client']['country'];
            $payment_data['payment_details'] = json_encode($this->callback_payload);

            $payment_data['payment_invoice_url'] = !empty($this->callback_payload['invoice_url'])?$this->callback_payload['invoice_url']:$this->callback_payload['checkout_url'];

            $transaction_payment_data = \App\PaymentTransaction::firstorCreate(
                [
                    'payment_user_id'=>$payment_data['payment_user_id'],
                    'payment_service_order_id'=>$payment_data['payment_service_order_id'],
                ],
                $payment_data
            );
            \App\System::CustomLogWritter("jobs","job_deal_promo_payment_trans_log",json_encode($this->callback_payload));

            dispatch((new PartnerDealPromotionPaymentUpdateJob($transaction_payment_data))->onQueue('order_update_queue'));
            \App\System::CustomLogWritter("jobs","job_promotion_update_log",'Promotion Update-> Order ID: '.$transaction_payment_data->payment_service_order_id. '|User ID: ' . $transaction_payment_data->payment_user_id);

            #WalletTransactionUpdate
            dispatch((new WalletUpdateAtPartnerPaymentJob($transaction_payment_data))->onQueue('wallet_update_queue'));
            \App\System::CustomLogWritter("jobs","job_wallet_tran_update_log",'DealPromotion Update-> Deal ID: '.$transaction_payment_data->payment_service_order_id);



        }catch (\Exception $e){

            $message = "Error-Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            \App\System::CustomLogWritter("jobs","job_deal_promo_payment_trans_log",$message);
        }
    }
}

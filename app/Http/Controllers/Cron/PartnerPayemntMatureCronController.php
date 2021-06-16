<?php

namespace App\Http\Controllers\Cron;

use App\Http\Controllers\Controller;
use App\Jobs\WalletUpdaeAtPaymentMaturedJob;
use Illuminate\Http\Request;

class PartnerPayemntMatureCronController extends Controller
{
    /**
     * Run Partner Payment Matured Cron Job
     *
     * @return true.
     */
    public function runPartnerPaymentMaturedCron()
    {
        #WalletTransactionUpdate
        dispatch((new WalletUpdaeAtPaymentMaturedJob())->onQueue('wallet_update_queue'));
        \App\System::CustomLogWritter("jobs","job_wallet_tran_update_log",'Wallet CronJob Send');
        \App\System::CustomLogWritter("cron","cron_job_log",'Run cron job.');

    }
}

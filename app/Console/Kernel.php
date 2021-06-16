<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        Commands\InvitesUpdateCron::class,
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        #OrderInvites Update cron
        $schedule->command('invites-update:cron')->dailyAt('00:15');

        #PartnerPayment Matured cron
        $schedule->call(function () {
            $controller = new \App\Http\Controllers\Cron\PartnerPayemntMatureCronController();
            $controller->runPartnerPaymentMaturedCron();
            \App\System::CustomLogWritter("cron","cron_job_log",'Start cron job.');
        })->dailyAt('00:30');

        $controller = new \App\Http\Controllers\Cron\PartnerPayemntMatureCronController();
        $controller->runPartnerPaymentMaturedCron();
        \App\System::CustomLogWritter("cron","cron_job_log",'Start cron job.');


    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}

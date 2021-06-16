<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;

class InvitesUpdateCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'invites-update:cron';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Invite List Update';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $now =date('Y-m-d H:i:s');
        $time_difference =12; //hours
        $counter =0;
        $all_order_list = \App\ServiceOrder::where('service_order_status','requested')->where('is_invalid',0)->whereDate('created_at','<',$now)->get();
        if(count($all_order_list)>0){
            foreach ($all_order_list as $key => $order){

                $difference= (int)(new Carbon($now))->diff(new Carbon($order->created_at))->format('%d%H');
                if($difference>=$time_difference){
                    $update_order = ['is_invalid'=>1];
                    \App\ServiceOrder::where('id',$order->id)->update($update_order);
                    $message = 'OderID: '.$order->id.' | Created: '.$order->created_at.' | Diff: '.$difference.' | update:'.json_encode($update_order);
                    \App\System::CustomLogWritter("cron","invites_cron",$message);
                    $counter++;
                }
            }
        }
        $cron = 'Date: '.date('Y-m-d H:i:s').' | Total update:'.$counter;
        \App\System::CustomLogWritter("cron","invites_cron",$cron);
        $this->info($cron);
    }
}

<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class PushNotificationSendJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    protected $notification_id;
    public function __construct($notification_id)
    {
        $this->notification_id =$notification_id;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try{

            $now = date('Y-m-d H:i:s');
            $notification_info = \App\Notification::where('id',$this->notification_id)->first();

            if(!isset($notification_info->id))
                throw new \Exception('Invalid notification ID -'.$this->notification_id);

            $user_info = \App\User::where('id',$notification_info->user_id)->first();

            if(!isset($user_info->id))
                throw new \Exception('Notification Receiver not found -'.$this->notification_id);

            if(!isset($user_info->device_token) || empty($user_info->device_token))
                throw new \Exception('Notification Receiver device token missing -'.$this->notification_id);



            #PushAlert
            $push_type =$notification_info->notify_type;
            $messages['notification_type'] = $notification_info->notify_type;
            $messages['user_type'] = $notification_info->notify_user_type;
            $messages['user_id'] = $notification_info->user_id;
            $messages['title'] = $notification_info->notify_title;
            $messages['body'] = $notification_info->notify_data;
            $messages['redirect_api'] = $notification_info->notify_redirect_api;
            $messages['seen_status'] = $notification_info->read;
            $messages['order_id'] = isset($notification_info->notify_order_id)?$notification_info->notify_order_id:null;
            $messages['task_id'] = isset($notification_info->notify_category_id)?$notification_info->notify_category_id:null;
            $messages['deal_id'] = isset($notification_info->notify_service_item_id)?$notification_info->notify_service_item_id:null;
            $messages['created_at'] = $notification_info->created_at;
            if($user_info->device_type=='ios'){

                $push_notification =[
                    'title'=> $notification_info->notify_title,
                    'body' => $notification_info->notify_data,
                    "sound"=> "default"
                ];
                $data = ['to'=>$user_info->device_token,'content_available'=>true,'priority'=>'high','notification' =>$push_notification,'data' =>$messages];

            }else {
                $push_notification =[
                    'title'=> $notification_info->notify_title,
                    'body' => $notification_info->notify_data,
                ];
                $data = ['to'=>$user_info->device_token,'notification' =>$push_notification,'data' =>$messages];
            }

            $push_alert_send = \App\PushNotify::FireBasePushDataSend($data,$push_type);


            #PushInsert
            $result = json_decode($push_alert_send, false, 512, JSON_BIGINT_AS_STRING);
            $push_table_data['push_message_id'] = isset($result->multicast_id)?$result->multicast_id:0;

            /*if($result->failure==1)
                throw new \Exception('Done APP Push Notification Send Failed');*/

            $push_table_data['push_type'] = $push_type;
            $push_table_data['push_device_key'] = $user_info->device_token;
            $push_table_data['push_status'] = $result->success==1? 'success':'failed';
            $push_table_data['push_content_detail'] = !empty($data)? json_encode($data):'';


            $push_table_data_insert = \App\PushNotify::firstorCreate(
                [
                    'push_message_id'=>$push_table_data['push_message_id']
                ],
                $push_table_data
            );

            \App\System::EventLogWrite('insert,push_notification',json_encode($push_table_data_insert));
            \App\System::CustomLogWritter("push_notification",$push_type,$push_table_data_insert);
            \App\System::CustomLogWritter("jobs","job_push_notification_log",json_encode($push_table_data_insert));


        }catch(\Exception $e){

            $message = "Error-Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            \App\System::CustomLogWritter("jobs","job_push_notification_log",$message);

        }
    }
}

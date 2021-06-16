<?php

namespace App\Repositories;


use App\Http\Resources\NotificationGroupCollection;
use App\Http\Resources\NotificationListCollection;
use App\Http\Resources\NotificationModifyCollection;
use App\Repositories\Interfaces\NotificationRepositoryInterface;



class NotificationRepository implements NotificationRepositoryInterface
{

    //get promotion items
    public function getAllNotificationsListByUserID($user_id,$limit, $page){

        $list_data = \App\Notification::where('user_id',$user_id)->orderBy('created_at','DESC')
            //->paginate($limit);
            ->limit($limit)->offset(($page - 1) * $limit)
            ->get();

        $list_count = \App\Notification::where('user_id',$user_id)->count();
        $namelist = collect(NotificationListCollection::collection($list_data))
            ->groupBy(function ($item, $key) {
                if($item['attributes']['order_id'] == -1){
                    return 'doneapp';
                } else if($item['attributes']['task_id']) {
                    $getTaskDtl = \App\ServicesCategory::where('id', $item['attributes']['task_id'])->first();
                    return 'orderId#' . $item['attributes']['order_id'] . '_' . (isset($getTaskDtl['category_name']) ? $getTaskDtl['category_name'] : '');
                } else {
                    $getTaskDtl = \App\ServiceItemPricing::leftJoin('service_config', 'service_item_pricing.service_config_id', '=', 'service_config.id')
                    ->where('service_item_pricing.service_pricing_item_id', $item['attributes']['deal_id'])->select('service_config.service_pricing_title')->first();
                    return 'orderId#' . $item['attributes']['order_id'] . '_' . (isset($getTaskDtl['service_pricing_title']) ? $getTaskDtl['service_pricing_title'] : '');
                }

        });
        $data['notification_list'] = $namelist;//NotificationListCollection::collection($list_data);
        $total_pages = ($list_count > 0 ? ceil($list_count / $limit) : 1);
        $data['paginationData'] = collect([
            'total_pages' =>  $total_pages > 0 ? strval($total_pages) : 1,
            'current_page' => $page,
            'requested_page' => strval($page > 0 && $page < $total_pages ? ($page + 1) : 1),
            'total_items' => strval($list_count),
            'per_page' => strval($limit)
        ]);
        return $data;
    }

    //get notification lists by group by order id
    public function notificationGroupsByUserId($user_id,$limit, $page){
        $list_data = \App\Notification::leftJoin('services_categories', 'services_categories.id', '=', 'notifications.notify_category_id')
            ->leftJoin('service_item_pricing', 'service_item_pricing.service_pricing_item_id', '=', 'notifications.notify_service_item_id')
            ->leftJoin('service_config', 'service_item_pricing.service_config_id', '=', 'service_config.id')
            ->where('user_id',$user_id)->orderBy('created_at','DESC')
            ->limit($limit)->offset(($page - 1) * $limit)
            ->groupBy('notify_order_id')
            ->get();

        $notify_json = NotificationGroupCollection::collection($list_data);
    }


    public function getAllNotificationsListByUserIDResize($user_id,$limit, $page){
        $list_data = \App\Notification::leftJoin('services_categories', 'services_categories.id', '=', 'notifications.notify_category_id')
            ->leftJoin('service_item_pricing', 'service_item_pricing.service_pricing_item_id', '=', 'notifications.notify_service_item_id')
            ->leftJoin('service_config', 'service_item_pricing.service_config_id', '=', 'service_config.id')
            ->whereIn('user_id',$user_id)
//            ->limit($limit)->offset(($page - 1) * $limit)
            ->select('notifications.*', 'service_config.service_pricing_title', 'services_categories.category_name')
            ->orderBy('notifications.created_at', 'desc')
            ->get();
//        print_r($list_data); die();
        $return_arr = []; $countArr = [];
        foreach ($list_data as $data){
//            $noty_key = '';
            $noty_key = $data['notify_order_id'] == -1 ? 'doneapp' : $data['notify_order_id'];
            if($data['notify_category_id']){
                $getImg = \App\Image::where('imageable_id', $data['notify_category_id'])
                    ->where('imageable_type', 'App\ServicesCategory')->first()
                ;
            } else if($data['notify_service_item_id']) {
                $getImg = \App\Image::where('imageable_id', $data['notify_service_item_id'])
                    ->where('imageable_type', 'App\ServiceItem')->first()
                ;
            } else {
                $getImg = '';
            }
            $user_image = '';
            if($data['notify_user_type'] == 'customer'){
                $user_image = \App\Customer::where('customer_user_id', $data['user_id'])->first();
            }else if($data['notify_user_type'] == 'partner'){
                $user_image = \App\ServicePartner::leftJoin('images as partner_images', function($join)
                {
                    $join->on('service_partner_info.id', '=', 'partner_images.imageable_id');
                    $join->where('partner_images.imageable_type', '=', 'App\ServicePartner');
                })
                ->where('partner_user_id', $data['user_id'])->first();
            } else {
                $user_image = '';
            }
            $return_arr[$noty_key]['order_id'] =  $data['notify_order_id'];
            $return_arr[$noty_key]['title'] =  $data['notify_order_id'] == -1 ? 'Done' : ($data['category_name'] ? $data['category_name'] : $data['service_pricing_title']);
            $return_arr[$noty_key]['images'] =  isset($getImg->image_name) ? \App\Image::imageObjArr($getImg->image_name) : [];
            $return_arr[$noty_key]['notification_lists'][] =
                [
                    "id"=> strval($data['id']),
                    "type" => 'notifications list',
                    "attributes" => [
                        "user_id" => strval($data['user_id']),
                        "images" => isset($user_image->customer_profile_image) ? \App\Image::imageObjArr($user_image->customer_profile_image) : (isset($user_image->image_name) ? \App\Image::imageObjArr($user_image->image_name) : []),
                        "notification_type" => $data['notify_type'],
                        "title" => $data['notify_title'],
                        "body" => $data['notify_data'],
                        "redirect_api" => $data['notify_redirect_api'],
                        "seen_status" => $data['read'],
                        'order_id' => isset($data['notify_order_id'])?$data['notify_order_id']:null,
                        'task_id' => isset($data['notify_category_id'])?$data['notify_category_id']:null,
                        'deal_id' => isset($data['notify_service_item_id']) ?$data['notify_service_item_id']:null,
                        "created_at" =>$data['created_at']
                    ],
                ]
            ;
            $return_arr[$noty_key]['total_notifications'] = count(array_values($return_arr[$noty_key]['notification_lists']));

        }
        $list_count = \App\Notification::where('user_id',$user_id)->count();
        $total_pages = ($list_count > 0 ? ceil($list_count / $limit) : 1);
        $data['notification_list'] = $return_arr;
        $data['paginationData'] = collect([
            'total_pages' =>  $total_pages > 0 ? strval($total_pages) : 1,
            'current_page' => $page,
            'requested_page' => strval($page > 0 && $page < $total_pages ? ($page + 1) : 1),
            'total_items' => strval($list_count),
            'per_page' => strval($limit)
        ]);
        return $data;
    }


    //message notification
    public function getMessageNotification($user_id, $user_type, $limit, $page){
        $get_list_obj = \App\ServiceMessage::leftJoin('service_order_items', 'service_messages.order_id', '=', 'service_order_items.service_orders_id')
            ->leftJoin('services_categories', 'services_categories.id', '=', 'service_order_items.orders_items_category_id')
            ->leftJoin('service_config', 'service_order_items.service_order_config_id', '=', 'service_config.id')
            ->leftJoin('customer_info', 'customer_info.customer_user_id', '=', 'service_messages.customer_id')
            ->leftJoin('service_partner_info', 'service_partner_info.id', '=', 'service_messages.partner_id')
            ->leftJoin('images as partner_images', function($join)
            {
                $join->on('service_order_items.service_order_partner_id', '=', 'partner_images.imageable_id');
                $join->where('partner_images.imageable_type', '=', 'App\ServicePartner');
            })
            ->limit($limit)->offset(($page - 1) * $limit)
            ->select('service_messages.*', 'service_config.service_pricing_title',
                'services_categories.category_name', 'service_partner_info.partner_name',
                'partner_images.image_name as partner_image', 'customer_info.customer_name',
                'customer_info.customer_profile_image as customer_image'
            )
            ->orderBy('service_messages.created_at', 'desc')
//            ->get()
        ;
        $list_count = 0;
        if($user_type == 'customer'){
            $get_list_obj = $get_list_obj->where('service_messages.customer_id', $user_id)
                ->where('service_messages.sent_from', 'partner')
                ->where('service_messages.seen', 0)
            ;
            $list_count = \App\ServiceMessage::where('service_messages.customer_id', $user_id)
                ->where('service_messages.sent_from', 'partner')
                ->where('service_messages.seen', 0)
                ->count();
        } else {
            $get_list_obj = $get_list_obj->where('service_messages.partner_id', $user_id)
                ->where('service_messages.sent_from', 'customer')
                ->where('service_messages.seen', 0)
            ;
            $list_count = \App\ServiceMessage::where('service_messages.partner_id', $user_id)
                ->where('service_messages.sent_from', 'customer')
                ->where('service_messages.seen', 0)
                ->count();
        }
        $get_list = $get_list_obj->get();
        $return_arr = []; $counter_message = [];
        foreach ($get_list as $list){
            $partner_obj = [];
            if($user_type == 'customer'){
                $partner_obj = \App\ServicePartner::where('id', $list['partner_id'])->first();
            }
            $sender_id = isset($partner_obj->id) ? $partner_obj->partner_user_id : $list['customer_id'];
            $sender_image = isset($partner_obj->id) && $list['partner_image'] ? \App\Image::imageObjArr($list['partner_image']) : ($list['customer_image'] ? \App\Image::imageObjArr($list['customer_image']) : []);
            @$counter_message[$list['order_id']][$sender_id]++;
            $return_arr[$list['order_id']][$sender_id] = [
                'order_id' => strval($list['order_id']),
                "sender_id" => strval($sender_id),
                "sender_images" => $sender_image,
                "messages" => $list['messages'],
                "task_title" => $list['service_pricing_title'] ? $list['service_pricing_title'] : $list['category_name'],
                "status" => 'not seen',
                "total_messages" => $counter_message[$list['order_id']][$sender_id],
                "created_at" =>$list['created_at']
            ];
//            $return_arr[$list['order_id']][$sender_id]['total_messages'] = count(array_values($return_arr[$list['order_id']][$sender_id]));
        }

        $total_pages = ($list_count > 0 ? ceil($list_count / $limit) : 1);
        $data['notification_list'] = $return_arr;
        $data['paginationData'] = collect([
            'total_pages' =>  $total_pages > 0 ? strval($total_pages) : 1,
            'current_page' => $page,
            'requested_page' => strval($page > 0 && $page < $total_pages ? ($page + 1) : 1),
            'total_items' => strval($list_count),
            'per_page' => strval($limit)
        ]);
        return $data;
    }
}

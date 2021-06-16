<?php

namespace App\Repositories\Interfaces;


interface NotificationRepositoryInterface
{
    public function getAllNotificationsListByUserID($user_id,$limit, $page);
    public function notificationGroupsByUserId($user_id,$limit, $page);
    public function getAllNotificationsListByUserIDResize($user_id,$limit, $page);
    public function getMessageNotification($user_id, $user_type,$limit, $page);
}

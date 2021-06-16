<?php

namespace App\Repositories\Interfaces;


interface ServiceRepositoryInterface
{
    public function getServiceDetailsById($service_id);
    public function getServiceDetailsByIds($service_ids);
    public function getServiceItemByIdUsingCollection($service_id);
    public function getServiceItemsByPartner($partner_id, $page, $limit);
    public function getTotalServiceItemsByPartner($partner_id);
    public function getProfileServiceItemsByPartner($partner_id, $page, $limit);
    public function getProfileTotalServiceItemsByPartner($partner_id);
    public function getAllServiceItems($partner_id, $page, $limit);
    public function getActivePromotionLists();
    public function getServiceItemPromotion($item_promotion_id);
    public function getActivePromotionListsLatest();

}

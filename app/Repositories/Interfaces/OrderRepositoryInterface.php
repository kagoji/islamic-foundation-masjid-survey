<?php

namespace App\Repositories\Interfaces;


interface OrderRepositoryInterface
{

    public function getOrderListForDataTable_old($start, $limit);
    public function getOrderListForDataTable($page, $limit, $columnSearchKey = [], $search = '', $search_key = '', $user_type = '', $user_id = '');
    public function jsonFilterDataCount($search, $search_key, $columnSearchKey, $user_type = '', $user_id = '');
    public function getOrderListForDataTableSearch($start, $limit, $search);
    public function getOrderListByPartnerIdForDataTable($start, $limit, $my_partner_id);
    public function getOrderListByPartnerIdForDataTableSearch($start, $limit, $search, $my_partner_id);
    public function resizeOrderArrayForJson($orderData, $hasViewPermission);
    public function getOrderDetailsByOrderId_old($order_id);
    public function getOrderDetailsByOrderId($order_id);
    public function getOrderDetailsByOrderIdForPartner($order_id, $partner_id);
    public function getOrderDetailsByOrderItemId($order_item_id);
    public function getOrderRequestDetails($partner_id, $order_id, $status);
    public function getOrderRequestDetailsForCustomer($order_id, $status);
    public function getOrderDetailsJson($order_id);
    public function getOrderListsForCustomer($customer_id);
    public function getOrderListsForPartner($partner_id);
    public function checkOrderExist($customer_id, $data);
    public function orderRequestListsByPartner($partner_id);
    public function checkIsOrderApproved($order_id);
    public function getOrderDetailsApproved($order_id);
    public function getNegotiationListsByOrderIdAndPartner($order_id, $partner_id);
    public function getNegotiationListsByOrderId($order_id);
    public function negotiationStatusUpdate($data);
    public function negotiationAutoReject($data);
    public function getOfferRejectedPartners($data);
    public function getInviteRejectedPartners($data);
    public function checkNegotiationStatus($data);
    public function updateServiceOrderRequestStatus($data);
    public function getCurrentOrderLists($customer_id, $page, $limit);
    public function getTotalCurrentOrderLists($customer_id);
    public function getClosedOrderLists($customer_id, $page, $limit);
    public function getTotalFinishOrderLists($customer_id);
    public function getRequestOrderPartnerLists($order_id, $customer_id, $status);
    public function getCurrentRequestOrderDetails($order_id, $customer_id);
    public function getCurrentOrderDetails($order_id, $customer_id);
    public function getPartnerCurrentOrderDetails($order_id, $partner_id);
    public function partnerWeeklyIncome($partner_id);
    public function partnerUpcomingTasks($partner_id);
    public function getPartnerCurrentOrderLists($partner_id, $page, $limit);
    public function getTotalPartnerCurrentOrderLists($partner_id);
    public function getPartnerFinishOrderLists($partner_id, $page, $limit);
    public function getTotalPartnerFinishOrderLists($partner_id);
    public function getOrderDetailsForPayment($order_id, $customer_id);
    public function partnerDealOrderDetails($order_id, $partner_id);
    public function getCurrentOrderDetailsArr($order_id, $customer_id);
    public function getAllOfferLists($order_id, $customer_id);
}

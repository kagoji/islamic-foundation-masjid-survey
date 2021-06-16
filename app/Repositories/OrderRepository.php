<?php

namespace App\Repositories;


use App\Http\Resources\CurrentOrderDetailsCollection;
use App\Http\Resources\CurrentRequestOrderDetailsCollection;
use App\Http\Resources\ImageCollection;
use App\Http\Resources\NegotiationListCollection;
use App\Http\Resources\OrderClosedListsCollection;
use App\Http\Resources\OrderCurrentListsCollection;
use App\Http\Resources\OrderDetailsCollection;
use App\Http\Resources\OrderListsCollection;
use App\Http\Resources\PartnerCurrentOrderDetailsCollection;
use App\Http\Resources\PartnerHomeCollection;
use App\Http\Resources\PartnerOrderCurrentListsCollection;
use App\Http\Resources\PartnerOrderRequestDetailsCollection;
use App\Http\Resources\PartnerOrderRequestListsCollection;
use App\Http\Resources\PartnerWeeklyIncomeCollection;
use App\Http\Resources\RequestOrderPartnerCollection;
use App\Repositories\Interfaces\OrderRepositoryInterface;
use Illuminate\Support\Facades\DB;


class OrderRepository implements OrderRepositoryInterface
{
    public function getOrderListForDataTable_old($start, $limit){
        $getOrderData = \App\ServiceOrder::leftJoin('users', 'users.id', '=', 'service_orders.service_order_customer_id')
            ->leftJoin('service_order_items', 'service_order_items.service_orders_id', '=', 'service_orders.id')
            ->leftJoin('service_partner_info', 'service_partner_info.id', '=', 'service_order_items.service_order_partner_id')
            ->leftJoin('service_config', 'service_config.id', '=', 'service_order_items.service_order_config_id')
            ->whereNull('service_orders.deleted_at')
            ->select('service_orders.*', 'service_order_items.service_date', 'service_order_items.service_time',
                'users.name', 'service_partner_info.id as partner_id', 'service_partner_info.partner_name', 'service_config.service_pricing_currency_unit')
            ->groupBy('service_orders.id')
            ->offset($start)
            ->limit($limit)
            ->orderBy('created_at', 'desc')
            ->get()
            ->toArray();
        return $getOrderData;
    }

    //for done app order lists
    public function getOrderListForDataTable($page, $limit, $columnSearchKey = [], $search = '', $search_key = '', $user_type = '', $user_id = ''){
        $page = ( $page / $limit ) + 1;
        $getDataObj = \App\ServiceOrder::leftJoin('service_order_request_items', function($join)
        {
            $join->on('service_orders.id', '=', 'service_order_request_items.service_orders_id');
            $join->whereNotIn('service_order_request_items.order_request_status', ['accepted']);
            $join->whereNull('service_order_request_items.deleted_at');
        })
            ->leftJoin('service_order_items', 'service_orders.id', '=', 'service_order_items.service_orders_id')
            ->leftJoin('service_partner_info', 'service_partner_info.id', '=', 'service_order_items.service_order_partner_id')
            ->leftJoin('services_categories', 'services_categories.id', '=', 'service_order_request_items.orders_items_category_id')
            ->leftJoin('services_categories as cat_complete', 'cat_complete.id', '=', 'service_order_items.orders_items_category_id')
            ->leftJoin('service_config', 'service_config.id', '=', 'service_order_items.service_order_config_id')
            ->leftJoin('service_order_request_price_offer', 'service_order_request_items.id', '=', 'service_order_request_price_offer.service_order_request_item_id')
            ->leftJoin('service_messages', 'service_orders.id', '=', 'service_messages.order_id')
            ->leftJoin('customer_info', 'customer_info.customer_user_id', '=', 'service_orders.service_order_customer_id')
            ->limit($limit)->offset(($page - 1) * $limit)
            ->select('service_orders.*', 'service_order_request_price_offer.id as negotiation_id',
                'service_messages.id as message_id',
                'service_order_request_items.id as request_order_details_id',
                'service_order_items.id as order_details_id',
                'service_order_request_items.order_delivered_location as request_order_address',
                'service_order_items.order_delivered_location as order_address',
                'service_order_items.service_order_working_hour',
                'service_config.service_pricing_currency_unit',
                'service_config.service_pricing_title', 'services_categories.category_name',
                'cat_complete.category_name as cat_category_name',
                'service_order_request_items.service_date as request_order_date',
                'service_order_items.service_date as order_date',
                'service_order_request_items.service_time as request_order_time',
                'service_order_items.service_time as order_time',
                'service_order_items.order_items_status', 'service_order_request_items.order_request_status',
                'service_partner_info.partner_name', 'customer_info.customer_name',
                'customer_info.customer_profile_image as customer_image'
            )

//            ->get()
        ;
        if(isset($user_type) && $user_type == 'customer'){
            $getDataObj->where('service_orders.service_order_customer_id', '=', $user_id);
        }
        if($search && $search_key){
            if($search_key == 'customer'){
                $getDataObj->where('service_orders.service_order_customer_id', '=', $search);
            } else if($search_key == 'tasker'){

                $getDataObj->where('service_order_items.service_order_partner_id', '=', $search)
                    ->orWhere('service_order_request_items.service_order_partner_id', '=', $search)
                ;
            } else if($search_key == 'service'){
                $getDataObj->where('service_order_items.orders_items_category_id', '=', $search)
                    ->orWhere('service_order_request_items.orders_items_category_id', '=', $search)
                ;
            } else if($search_key == 'deal_near_you') {
                $getDataObj->where('service_order_items.service_items_id', '=', $search)
                    ->orWhere('service_order_request_items.service_items_id', '=', $search)
                ;
            } else if($search_key == 'order_date'){
                $searchdate = explode('/', $search);
                $search = $searchdate[2] . '-' .$searchdate[0] . '-' .$searchdate[1];
                $getDataObj->whereDate('service_orders.created_at', '=', $search);
            } else if($search_key == 'service_date'){
                $searchdate = explode('/', $search);
                $search = $searchdate[2] . '-' .$searchdate[0] . '-' .$searchdate[1];
                $getDataObj->whereDate('service_order_items.service_date', '=', $search)
                    ->whereDate('service_order_items.service_date', '=', $search)
                ;
            }
        }else if($search && !$search_key){
            $getDataObj = $getDataObj->where('service_partner_info.partner_name', 'LIKE', '%' . $search . '%')
                ->orWhere('users.name', 'LIKE', '%' . $search . '%')
                ->orWhere('service_orders.service_order_status', 'LIKE', '%' . $search . '%')
                ->orWhere('service_orders.service_order_deliver_status', 'LIKE', '%' . $search . '%')
                ->orWhere('service_orders.service_order_payment_status', 'LIKE', '%' . $search . '%')
                ;

        }

        if(!empty($columnSearchKey)){
            if($columnSearchKey['service_name']){
                $getDataObj->where('service_config.service_pricing_title', 'LIKE', '%' . $columnSearchKey['service_name'] . '%')
                    ->orWhere('services_categories.category_name', 'LIKE', '%' . $columnSearchKey['service_name'] . '%')
                ;
            } else if($columnSearchKey['is_valid']){
                $getDataObj->where('service_orders.is_valid', 'LIKE', '%' . $columnSearchKey['service_name'] . '%')
                   ;
            } else if($columnSearchKey['service_order_status']){
                $getDataObj->where('service_orders.service_order_status', 'LIKE', '%' . $columnSearchKey['service_order_status'] . '%')
                ;
            } else if($columnSearchKey['service_order_deliver_status']){
                $getDataObj->where('service_orders.service_order_deliver_status', 'LIKE', '%' . $columnSearchKey['service_order_deliver_status'] . '%')
                ;
            } else if($columnSearchKey['service_order_payment_status']){
                $getDataObj->where('service_orders.service_order_payment_status', 'LIKE', '%' . $columnSearchKey['[service_order_payment_status'] . '%')
                ;
            }
        }

        $getData = $getDataObj->groupBy('service_orders.id')
                    ->orderBy('service_orders.created_at', 'desc')
                    ->get();
        return $getData;
    }


    public function jsonFilterDataCount($search, $search_key, $columnSearchKey = [], $user_type = '', $user_id =''){
        $getDataObj = \App\ServiceOrder::leftJoin('service_order_request_items', function($join)
        {
            $join->on('service_orders.id', '=', 'service_order_request_items.service_orders_id');
            $join->whereNotIn('service_order_request_items.order_request_status', ['accepted']);
            $join->whereNull('service_order_request_items.deleted_at');
        })
            ->leftJoin('service_order_items', 'service_orders.id', '=', 'service_order_items.service_orders_id')
            ->groupBy('service_orders.id')
        ;

        if(isset($user_type) && $user_type == 'customer'){
            $getDataObj->where('service_orders.service_order_customer_id', '=', $user_id);
        }

        if($search_key == 'customer'){
            $getDataObj->where('service_orders.service_order_customer_id', '=', $search);
        } else if($search_key == 'tasker'){

            $getDataObj->where('service_order_items.service_order_partner_id', '=', $search)
                ->orWhere('service_order_request_items.service_order_partner_id', '=', $search)
            ;
        } else if($search_key == 'service'){
            $getDataObj->orwhere('service_order_items.orders_items_category_id', '=', $search)
                ->orWhere('service_order_request_items.orders_items_category_id', '=', $search)
            ;
        } else if($search_key == 'deal_near_you') {
            $getDataObj->orwhere('service_order_items.service_items_id', '=', $search)
                ->orWhere('service_order_request_items.service_items_id', '=', $search)
            ;
        } else if($search_key == 'order_date'){
            $searchdate = explode('/', $search);
            $search = $searchdate[2] . '-' .$searchdate[0] . '-' .$searchdate[1];
            $getDataObj->whereDate('service_orders.created_at', '=', $search);
        } else if($search_key == 'service_date'){
            $searchdate = explode('/', $search);
            $search = $searchdate[2] . '-' .$searchdate[0] . '-' .$searchdate[1];
            $getDataObj->whereDate('service_order_items.service_date', '=', $search)
                ->whereDate('service_order_items.service_date', '=', $search)
            ;
        }
        if(!empty($columnSearchKey)){
            if($columnSearchKey['service_name']){
                $getDataObj->where('service_config.service_pricing_title', 'LIKE', '%' . $columnSearchKey['service_name'] . '%')
                    ->orWhere('services_categories.category_name', 'LIKE', '%' . $columnSearchKey['service_name'] . '%')
                ;
            } else if($columnSearchKey['is_valid']){
                $getDataObj->where('service_orders.is_valid', 'LIKE', '%' . $columnSearchKey['service_name'] . '%')
                ;
            } else if($columnSearchKey['service_order_status']){
                $getDataObj->where('service_orders.service_order_status', 'LIKE', '%' . $columnSearchKey['service_order_status'] . '%')
                ;
            } else if($columnSearchKey['service_order_deliver_status']){
                $getDataObj->where('service_orders.service_order_deliver_status', 'LIKE', '%' . $columnSearchKey['service_order_deliver_status'] . '%')
                ;
            } else if($columnSearchKey['service_order_payment_status']){
                $getDataObj->where('service_orders.service_order_payment_status', 'LIKE', '%' . $columnSearchKey['[service_order_payment_status'] . '%')
                ;
            }
        }

        $getData = $getDataObj->get()->count();
//        echo $getData; die();
        return $getData;
    }

    public function getOrderListForDataTableSearch($start, $limit, $search){
        $getOrderData = \App\ServiceOrder::leftJoin('users', 'users.id', '=', 'service_orders.service_order_customer_id')
            ->leftJoin('service_order_items', 'service_order_items.service_orders_id', '=', 'service_orders.id')
            ->leftJoin('service_partner_info', 'service_partner_info.id', '=', 'service_order_items.service_order_partner_id')
            ->leftJoin('service_config', 'service_config.id', '=', 'service_orders.service_order_config_id')
            ->whereNull('service_orders.deleted_at')
            ->where('service_partner_info.partner_name', 'LIKE', '%' . $search . '%')
            ->orWhere('users.name', 'LIKE', '%' . $search . '%')
            ->orWhere('service_orders.service_order_status', 'LIKE', '%' . $search . '%')
            ->orWhere('service_orders.service_order_deliver_status', 'LIKE', '%' . $search . '%')
            ->orWhere('service_orders.service_order_payment_status', 'LIKE', '%' . $search . '%')
            ->select('service_orders.*', 'service_order_items.service_date', 'service_order_items.service_time',
                'users.name', 'service_partner_info.partner_name', 'service_partner_info.id as partner_id', 'service_config.service_pricing_currency_unit')
            ->groupBy('service_orders.id')
            ->offset($start)
            ->limit($limit)
            ->orderBy('created_at', 'desc')
            ->get()
            ->toArray();

        return $getOrderData;
    }

    public function getOrderListByPartnerIdForDataTable($start, $limit, $my_partner_id){
        $getOrderData = \App\ServiceOrder::leftJoin('users', 'users.id', '=', 'service_orders.service_order_customer_id')
            ->leftJoin('service_order_items', 'service_order_items.service_orders_id', '=', 'service_orders.id')
            ->leftJoin('service_partner_info', 'service_partner_info.id', '=', 'service_order_items.service_order_partner_id')
            ->leftJoin('service_config', 'service_config.id', '=', 'service_order_items.service_order_config_id')
            ->where('service_order_items.service_order_partner_id', '=', $my_partner_id)
            ->whereNull('service_orders.deleted_at')
            ->select('service_orders.*', 'service_order_items.service_date', 'service_order_items.service_time', 'users.name', 'service_partner_info.partner_name', 'service_partner_info.id as partner_id', 'service_config.service_pricing_currency_unit')
            ->groupBy('service_orders.id')
            ->offset($start)
            ->limit($limit)
            ->orderBy('created_at', 'desc')
            ->get()
            ->toArray();
        return $getOrderData;
    }

    public function getOrderListByPartnerIdForDataTableSearch($start, $limit, $search, $my_partner_id){
        $getOrderData = \App\ServiceOrder::leftJoin('users', 'users.id', '=', 'service_orders.service_order_customer_id')
            ->leftJoin('service_order_items', 'service_order_items.service_orders_id', '=', 'service_orders.id')
            ->leftJoin('service_partner_info', 'service_partner_info.id', '=', 'service_order_items.service_order_partner_id')
            ->leftJoin('service_config', 'service_config.id', '=', 'service_order_items.service_order_config_id')
            ->whereNull('service_orders.deleted_at')
            ->where('service_order_items.service_order_partner_id', '=', $my_partner_id)
            ->orWhere('service_partner_info.partner_name', 'LIKE', '%' . $search . '%')
            ->orWhere('users.name', 'LIKE', '%' . $search . '%')
            ->orWhere('service_orders.service_order_status', 'LIKE', '%' . $search . '%')
            ->orWhere('service_orders.service_order_deliver_status', 'LIKE', '%' . $search . '%')
            ->orWhere('service_orders.service_order_payment_status', 'LIKE', '%' . $search . '%')
            ->select('service_orders.*', 'service_order_items.service_date', 'service_order_items.service_time', 'users.name', 'service_partner_info.partner_name', 'service_partner_info.id as partner_id', 'service_config.service_pricing_currency_unit')
            ->groupBy('service_orders.id')
            ->offset($start)
            ->limit($limit)
            ->orderBy('created_at', 'desc')
            ->get()
            ->toArray();

        return $getOrderData;
    }


    public function resizeOrderArrayForJson($orderData, $hasViewPermission){
        $data = array();
        $sl = 0;
        if(!empty($orderData)){
            foreach ($orderData as $key => $value) {
                $sl++;
                $service_order_status = '';
                if ($value['service_order_status'] == 'accepted') {
                    $service_order_status = '<span class="label label-success">Accepted</span>';
                } else if ($value['service_order_status'] == 'cancel') {
                    $service_order_status = '<span class="label label-danger">Cancel</span>';
                } else if ($value['service_order_status'] == 'rejected') {
                    $service_order_status = '<span class="label label-warning">Rejected</span>';
                } else {
                    $service_order_status = '<span class="label label-info">Requested</span>';
                }

                $service_order_deliver_status = '';
                if ($value['service_order_deliver_status'] == 'processed') {
                    $service_order_deliver_status = '<span class="label label-info">Processed</span>';
                } else if ($value['service_order_deliver_status'] == 'pending') {
                    $service_order_deliver_status = '<span class="label label-danger">Pending</span>';
                } else if ($value['service_order_deliver_status'] == 'completed') {
                    $service_order_deliver_status = '<span class="label label-success">Completed</span>';
                }

                $service_order_payment_status = '';
                if ($value['service_order_payment_status'] == 'paid') {
                    $service_order_payment_status = '<span class="label label-success">Paid</span>';
                } else if ($value['service_order_payment_status'] == 'unpaid') {
                    $service_order_payment_status = '<span class="label label-danger">Unpaid</span>';
                } else if ($value['service_order_payment_status'] == 'partly-paid') {
                    $service_order_payment_status = '<span class="label label-warning">Partly paid</span>';
                }
//                $data[$key]['expand'] = '<a href="#" class="btn btn-xs tooltips btn-primary expandOrderList" expand_order_id="' . $value['id'] . '"><i class="fa fa-plus-square"></i></a>';
                $data[$key]['expand'] = $sl;
                $data[$key]['created_at'] = substr($value['created_at'], 0, strrpos($value['created_at'], ' '));
                $data[$key]['order_no'] = str_pad($value['id'], 6, "0", STR_PAD_LEFT);
                $data[$key]['customer_name'] = $value['customer_name'];
                $data[$key]['service_name'] = $value['service_pricing_title'] ? $value['service_pricing_title'] : ($value['category_name'] ? $value['category_name'] : $value['cat_category_name']);
                $data[$key]['company_name'] = $value['partner_name'];
                $data[$key]['service_date'] = $value['order_date'] ? $value['order_date'] : $value['request_order_date'];
                $data[$key]['cost'] = ($value['service_pricing_currency_unit'] == 'euro' ? '€' : '$') . $value['service_order_amount'];
                $data[$key]['service_order_grand_total'] = ($value['service_pricing_currency_unit'] == 'euro' ? '€' : '$') . ' ' . $value['service_order_grand_total'];
                $data[$key]['service_order_status'] = $service_order_status;
                $data[$key]['service_order_deliver_status'] = $service_order_deliver_status;
                $data[$key]['service_order_payment_status'] = $service_order_payment_status;
                $data[$key]['is_valid'] = $value['is_invalid'] == 0 ? '<span class="label label-success">Valid</span>' : '<span class="label label-warning">Invalid</span>';
                $data[$key]['action'] = ($hasViewPermission ? '<a href="#" class="btn btn-xs tooltips btn-primary previwOrderDtlsBtn" id="' . $value['id'] . '" partner_id="'. $value['partner_id'] .'" customer_id="' . $value['service_order_customer_id'] . '"><i class="clip-zoom-in"></i></a>' : '')
                    . ($hasViewPermission ? ' <a href="'.url('downloadPDF'). '/' .$value['id'] .'" id="' . $value['id'] . '" class="btn btn-xs tooltips btn-danger" target="_blank"><i class="fa fa-file-pdf-o"></i></a>' : '')
//                . ($hasDelPermission ? ' <a href="#" id="' . $value['id'] . '" class="btn btn-xs tooltips btn-danger deltServiceBtn"><i class="clip-close-2"></i></a>' : '')
                ;
            }
        }
        return $data;
    }


    //order details
    public function getOrderDetailsByOrderId_old($order_id){
        $getOrderDtls = \App\ServiceOrder::leftJoin('service_order_items', 'service_orders.id', '=', 'service_order_items.service_orders_id')
            ->join('service_partner_info', 'service_partner_info.id', '=', 'service_order_items.service_order_partner_id')
            ->leftJoin('service_config', 'service_config.id', '=', 'service_order_items.service_order_config_id')
            ->leftJoin('users', 'users.id', '=', 'service_orders.service_order_customer_id')
//            ->leftJoin('service_catalogue', 'service_catalogue.id', '=', 'service_order_items.orders_items_catalogue_id')
            ->leftJoin('services_categories', 'services_categories.id', '=', 'service_order_items.orders_items_category_id')
            ->where('service_orders.id', '=', $order_id)
            ->whereNull('service_orders.deleted_at')
            ->select('service_order_items.*', 'users.name', 'service_partner_info.partner_name',
                'service_config.service_pricing_currency_unit', 'service_orders.service_order_customer_address','service_orders.service_order_deliver_status',
                'service_orders.service_order_amount', 'service_orders.service_order_tax_amount',
                'service_orders.service_order_grand_total', 'service_orders.service_order_status',
                'service_orders.additional_comment',
//                'service_catalogue.service_name',
                'services_categories.category_name', 'service_orders.created_at',
                'service_config.service_pricing_title','service_config.service_pricing_unit_cost_amount'
            )
            ->get()
            ->toArray();

        return $getOrderDtls;
    }

    //order details
    public function getOrderDetailsByOrderId($order_id){
        $getOrderDtls = \App\ServiceOrder::leftJoin('service_order_request_items', function($join)
        {
            $join->on('service_orders.id', '=', 'service_order_request_items.service_orders_id');
//            $join->whereIn('service_order_request_items.order_request_status', ['pending']);
            $join->whereNull('service_order_request_items.deleted_at');
        })
            ->leftJoin('services_categories', 'services_categories.id', '=', 'service_order_request_items.orders_items_category_id')
            ->leftJoin('images as category_images', function($join)
            {
                $join->on('services_categories.id', '=', 'category_images.imageable_id');
                $join->where('category_images.imageable_type', '=', 'App\ServicesCategory');
            })
            ->leftJoin('service_partner_info', 'service_partner_info.id', '=', 'service_order_request_items.service_order_partner_id')
            ->leftJoin('customer_info', 'customer_info.customer_user_id', '=', 'service_orders.service_order_customer_id')
            ->where('service_orders.id', $order_id)
            ->select('service_orders.*',
                'service_order_request_items.orders_items_category_id',
                'service_order_request_items.id as request_order_details_id',
                'service_order_request_items.order_delivered_location as request_order_address',
                'services_categories.category_name',
                'service_order_request_items.service_date as request_order_date',
                'service_order_request_items.service_time as request_order_time',
                'service_order_request_items.order_request_status',
                'category_images.image_name as category_image',
                'service_partner_info.partner_name', 'customer_info.customer_name'
            )
//            ->groupBy('service_orders.id')
            ->orderBy('service_orders.created_at', 'desc')
            ->get()
        ;
        return $getOrderDtls;
    }

    public function getOrderDetailsApproved($order_id){
        $getOrderDtls = \App\ServiceOrder::leftJoin('service_order_items', 'service_orders.id', '=', 'service_order_items.service_orders_id')
            ->join('service_partner_info', 'service_partner_info.id', '=', 'service_order_items.service_order_partner_id')
            ->leftJoin('categories_partners', 'categories_partners.id', '=', 'service_order_items.orders_category_partner_id')
            ->leftJoin('service_config', 'service_config.id', '=', 'service_order_items.service_order_config_id')
            ->leftJoin('customer_info', 'customer_info.customer_user_id', '=', 'service_orders.service_order_customer_id')
            ->leftJoin('services_categories', 'services_categories.id', '=', 'service_order_items.orders_items_category_id')
            ->leftJoin('images as category_images', function($join)
            {
                $join->on('services_categories.id', '=', 'category_images.imageable_id');
                $join->where('category_images.imageable_type', '=', 'App\ServicesCategory');
            })
            ->leftJoin('images as partner_images', function($join)
            {
                $join->on('service_order_items.service_order_partner_id', '=', 'partner_images.imageable_id');
                $join->where('partner_images.imageable_type', '=', 'App\ServicePartner');
            })
            ->leftJoin('images as service_item_images', function($join)
            {
                $join->on('service_order_items.service_items_id', '=', 'service_item_images.imageable_id');
                $join->where('service_item_images.imageable_type', '=', 'App\ServiceItem');
            })
            ->where('service_orders.id', '=', $order_id)
            ->whereNull('service_orders.deleted_at')
            ->select('service_order_items.*', 'customer_info.customer_name',
                'service_partner_info.partner_name',
                'service_config.service_pricing_currency_unit',
                'service_orders.service_order_customer_id',
                'service_orders.service_order_deliver_status',
                'service_orders.service_order_amount', 'service_orders.service_order_tax_amount',
                'service_orders.service_order_grand_total', 'service_orders.service_order_status',
                'service_orders.service_order_payment_status', 'service_orders.service_order_payment_method',
                'service_orders.created_at','services_categories.category_name', 'service_orders.message',
                'service_config.service_pricing_title','service_config.service_pricing_unit_cost_amount',
                'category_images.image_name as category_image', 'customer_info.customer_profile_image as customer_image',
                'partner_images.image_name as partner_image', 'service_item_images.image_name as service_image'
            )
            ->get();

        return $getOrderDtls;
    }


    public function getOrderDetailsByOrderIdForPartner($order_id, $partner_id){
        $getOrderDtls = \App\ServiceOrder::leftJoin('service_order_items', 'service_orders.id', '=', 'service_order_items.service_orders_id')
            ->join('service_partner_info', 'service_partner_info.id', '=', 'service_order_items.service_order_partner_id')
            ->leftJoin('service_config', 'service_config.id', '=', 'service_order_items.service_order_config_id')
            ->leftJoin('users', 'users.id', '=', 'service_orders.service_order_customer_id')
            ->leftJoin('services_categories', 'services_categories.id', '=', 'service_order_items.orders_items_category_id')
            ->where('service_orders.id', '=', $order_id)
            ->where('service_order_items.service_order_partner_id', '=', $partner_id)
            ->whereNull('service_orders.deleted_at')
            ->select('service_order_items.*', 'users.name', 'service_partner_info.partner_name',
                'service_config.service_pricing_currency_unit', 'service_orders.service_order_customer_address',
                'service_orders.service_order_amount', 'service_orders.service_order_tax_amount',
                'service_orders.service_order_grand_total', 'service_orders.service_order_status',
                'services_categories.category_name', 'service_orders.created_at',
                'service_config.service_pricing_title', 'service_orders.additional_comment'

            )->get()->toArray();
        return $getOrderDtls;
    }

    //get ordered service item name
//    public function getOrderItemName($type_value_id){
//        $getOrderItemName = \App\AttributeValue::where('id', '=', $type_value_id)->get()->toArray();
//        return isset($getOrderItemName[0]['attribute_field_value']) ? $getOrderItemName[0]['attribute_field_value'] : '';
//    }


//order details
    public function getOrderDetailsByOrderItemId($order_item_id){
        $getOrderDtls = \App\ServiceOrder::leftJoin('service_order_items', 'service_orders.id', '=', 'service_order_items.service_orders_id')
            ->join('service_partner_info', 'service_partner_info.id', '=', 'service_order_items.service_order_partner_id')
            ->leftJoin('service_config', 'service_config.id', '=', 'service_order_items.service_order_config_id')
            ->leftJoin('users', 'users.id', '=', 'service_orders.service_order_customer_id')
            ->leftJoin('services_categories', 'services_categories.id', '=', 'service_order_items.orders_items_category_id')
//            ->where('service_orders.id', '=', $order_id)
            ->where('service_order_items.id', '=', $order_item_id)
            ->whereNull('service_orders.deleted_at')
            ->select('service_order_items.*', 'users.name', 'service_partner_info.partner_name',
                'service_config.service_pricing_currency_unit', 'service_orders.service_order_customer_address','service_orders.service_order_deliver_status',
                'service_orders.service_order_amount', 'service_orders.service_order_tax_amount',
                'service_orders.service_order_grand_total', 'service_orders.service_order_status',
                'service_orders.additional_comment',
//                'service_catalogue.service_name',
                'services_categories.category_name', 'service_orders.created_at',
                'service_config.service_pricing_title','service_config.service_pricing_unit_cost_amount'
            )
            ->get()
            ->toArray();
        return $getOrderDtls;
    }

    //order details
    //start work from here
    public function getOrderDetailsJson($order_id){
        $getOrderDtls = \App\ServiceOrder::leftJoin('service_order_items', 'service_orders.id', '=', 'service_order_items.service_orders_id')
            ->join('service_partner_info', 'service_partner_info.id', '=', 'service_order_items.service_order_partner_id')
            ->leftJoin('categories_partners', 'categories_partners.id', '=', 'service_order_items.orders_category_partner_id')
            ->leftJoin('service_config', 'service_config.id', '=', 'service_order_items.service_order_config_id')
            ->leftJoin('customer_info', 'customer_info.customer_user_id', '=', 'service_orders.service_order_customer_id')
            ->leftJoin('services_categories', 'services_categories.id', '=', 'service_order_items.orders_items_category_id')
            ->leftJoin('images as category_images', function($join)
            {
                $join->on('services_categories.id', '=', 'category_images.imageable_id');
                $join->where('category_images.imageable_type', '=', 'App\ServicesCategory');
            })
            ->leftJoin('images as partner_images', function($join)
            {
                $join->on('service_order_items.service_order_partner_id', '=', 'partner_images.imageable_id');
                $join->where('partner_images.imageable_type', '=', 'App\ServicePartner');
            })
            ->leftJoin('images as service_item_images', function($join)
            {
                $join->on('service_order_items.service_items_id', '=', 'service_item_images.imageable_id');
                $join->where('service_item_images.imageable_type', '=', 'App\ServiceItem');
            })
            ->where('service_orders.id', '=', $order_id)
            ->whereNull('service_orders.deleted_at')
            ->select('service_order_items.*', 'customer_info.customer_name',
                'service_partner_info.partner_name',
                'service_config.service_pricing_currency_unit',
                'service_orders.service_order_customer_id',
                'service_orders.service_order_deliver_status',
                'service_orders.service_order_amount', 'service_orders.service_order_tax_amount',
                'service_orders.service_order_grand_total', 'service_orders.service_order_status',
                'service_orders.service_order_payment_status', 'service_orders.service_order_payment_method',
                'service_orders.created_at','services_categories.category_name', 'service_orders.message',
                'service_config.service_pricing_title','service_config.service_pricing_unit_cost_amount',
                'category_images.image_name as category_image', 'customer_info.customer_profile_image as customer_image',
                'partner_images.image_name as partner_image', 'service_item_images.image_name as service_image'
            )
            ->get();

        $return_arr = OrderDetailsCollection::collection($getOrderDtls);
        return $return_arr;
    }

    //order lists for customer
    public function getOrderListsForCustomer($customer_id){
        $getOrderDtls = \App\ServiceOrder::where('service_order_customer_id', $customer_id)
            ->leftJoin('service_order_items', 'service_orders.id', '=', 'service_order_items.service_orders_id')
            ->leftJoin('service_order_request_items', function($join)
            {
                $join->on('service_orders.id', '=', 'service_order_request_items.service_orders_id');
                $join->whereNotIn('service_order_request_items.order_request_status', ['accepted']);
            })
            ->leftJoin('service_partner_info', 'service_partner_info.id', '=', 'service_order_items.service_order_partner_id')
            ->leftJoin('service_config', 'service_config.id', '=', 'service_order_items.service_order_config_id')
            ->leftJoin('services_categories', 'services_categories.id', '=', 'service_order_items.orders_items_category_id')
            ->leftJoin('services_categories as order_request_category', function($join)
            {
                $join->on('order_request_category.id', '=', 'service_order_request_items.orders_items_category_id');
            })
            ->select('service_order_items.*', 'service_order_request_items.id as order_request_id',
                'service_order_request_items.service_orders_id as order_request_service_orders_id',
                'service_order_request_items.orders_items_category_id as order_request_category_id',
                'service_order_request_items.urgent as order_request_is_urgent',
                'service_order_request_items.order_delivered_location as order_request_delivered_location',
                'service_order_request_items.orders_items_type_cost as order_request_items_type_cost',
                'service_order_request_items.service_order_working_hour as order_request_working_hour',
                'service_order_request_items.service_date as order_request_service_date',
                'service_order_request_items.service_time as order_request_service_time',
                'service_partner_info.partner_name',
                'service_config.service_pricing_currency_unit',
                'service_orders.service_order_customer_id',
                'service_orders.service_order_deliver_status',
                'service_orders.service_order_amount', 'service_orders.service_order_tax_amount',
                'service_orders.service_order_grand_total', 'service_orders.service_order_status',
                'service_orders.service_order_deliver_status',
                'service_orders.service_order_payment_status', 'service_orders.service_order_payment_method',
                'service_orders.created_at','services_categories.category_name',
                'order_request_category.category_name as order_request_category_name',
                'service_orders.message',
                'service_config.service_pricing_title','service_config.service_pricing_unit_cost_amount'
            )
            ->groupBy('service_orders.id')
            ->get()
        ;
        $return_arr = OrderListsCollection::collection($getOrderDtls);
        return $return_arr;
    }


    //order lists for customer
    public function getOrderListsForPartner($partner_id){
        $getOrderDtls = \App\ServiceOrder::where('service_order_partner_id', $partner_id)
            ->leftJoin('service_order_items', 'service_orders.id', '=', 'service_order_items.service_orders_id')
//            ->leftJoin('service_order_request_items', function($join)
//            {
//                $join->on('service_orders.id', '=', 'service_order_request_items.service_orders_id');
//                $join->whereNotIn('service_order_request_items.order_request_status', ['accepted']);
//            })
            ->leftJoin('customer_info', 'customer_info.customer_user_id', '=', 'service_orders.service_order_customer_id')
            ->leftJoin('service_config', 'service_config.id', '=', 'service_order_items.service_order_config_id')
            ->leftJoin('services_categories', 'services_categories.id', '=', 'service_order_items.orders_items_category_id')
//            ->leftJoin('services_categories as order_request_category', function($join)
//            {
//                $join->on('order_request_category.id', '=', 'service_order_request_items.orders_items_category_id');
//            })
            ->select('service_order_items.*',
//                'service_order_request_items.id as order_request_id',
//                'service_order_request_items.service_orders_id as order_request_service_orders_id',
//                'service_order_request_items.orders_items_category_id as order_request_category_id',
//                'service_order_request_items.urgent as order_request_is_urgent',
//                'service_order_request_items.order_delivered_location as order_request_delivered_location',
//                'service_order_request_items.orders_items_type_cost as order_request_items_type_cost',
//                'service_order_request_items.service_order_working_hour as order_request_working_hour',
//                'service_order_request_items.service_date as order_request_service_date',
//                'service_order_request_items.service_time as order_request_service_time',
                'customer_info.customer_name',
                'service_config.service_pricing_currency_unit',
                'service_orders.service_order_customer_id',
                'service_orders.service_order_deliver_status',
                'service_orders.service_order_amount', 'service_orders.service_order_tax_amount',
                'service_orders.service_order_grand_total', 'service_orders.service_order_status',
                'service_orders.service_order_deliver_status',
                'service_orders.service_order_payment_status', 'service_orders.service_order_payment_method',
                'service_orders.created_at','services_categories.category_name',
//                'order_request_category.category_name as order_request_category_name',
                'service_orders.message',
                'service_orders.additional_comment',
                'service_config.service_pricing_title','service_config.service_pricing_unit_cost_amount'
            )
            ->groupBy('service_orders.id')
            ->get()
        ;
        $return_arr = OrderListsCollection::collection($getOrderDtls);
        return $return_arr;
    }
    //order request details partner wise
     public function getOrderRequestDetails($partner_id, $order_id, $status){
        $getData = \App\ServiceOrder::leftjoin('service_order_request_items', 'service_orders.id', '=', 'service_order_request_items.service_orders_id')
            ->join('service_partner_info', 'service_partner_info.id', '=', 'service_order_request_items.service_order_partner_id')
            ->leftJoin('services_categories', 'services_categories.id', '=', 'service_order_request_items.orders_items_category_id')
            ->leftJoin('customer_info', 'customer_info.customer_user_id', '=', 'service_orders.service_order_customer_id')
            ->leftJoin('images as category_images', function($join)
            {
                $join->on('services_categories.id', '=', 'category_images.imageable_id');
                $join->where('category_images.imageable_type', '=', 'App\ServicesCategory');
            })
            ->leftJoin('service_order_request_price_offer', function($join) use ($partner_id)
            {
                $join->on('service_orders.id', '=', 'service_order_request_price_offer.service_order_id');
//                $join->on('service_order_request_price_offer.partner_id', '=', $partner_id);
                $join->whereIn('service_order_request_price_offer.offer_status', ['pending']);
                $join->where('service_order_request_price_offer.partner_id', $partner_id);
            })
            ->where('service_orders.id', $order_id)
            ->where('service_order_request_items.service_order_partner_id', $partner_id)
            ->where('service_order_request_items.order_request_status', $status)
            ->whereNull('service_orders.deleted_at')
            ->select('service_order_request_items.*', 'customer_info.customer_name',
                'services_categories.category_name', 'service_orders.message',
                'services_categories.enable_end_location',
                'service_orders.service_order_customer_id','service_orders.additional_comment',
                'service_orders.is_invalid', 'service_orders.service_order_customer_delivery_address',
                'service_order_request_price_offer.orders_items_hour',
                'service_order_request_price_offer.orders_items_cost',
                'service_order_request_price_offer.id as negotiation_id',
//                'service_config.service_pricing_title',
                'category_images.image_name as category_image',
                'customer_info.customer_profile_image as customer_image'
//                'service_item_images.image_name as service_image'
            )
            ->get()
        ;
        $return_arr = PartnerOrderRequestDetailsCollection::collection($getData);
        return $return_arr;
    }

    //request order details for customer
    public function getOrderRequestDetailsForCustomer($order_id, $status){
        $getData = \App\ServiceOrder::leftjoin('service_order_request_items', 'service_orders.id', '=', 'service_order_request_items.service_orders_id')
            ->join('service_partner_info', 'service_partner_info.id', '=', 'service_order_request_items.service_order_partner_id')
            ->leftJoin('services_categories', 'services_categories.id', '=', 'service_order_request_items.orders_items_category_id')
//            ->leftJoin('service_config', 'service_config.id', '=', 'service_order_request_items.service_order_config_id')
            ->leftJoin('customer_info', 'customer_info.customer_user_id', '=', 'service_orders.service_order_customer_id')
            ->leftJoin('images as category_images', function($join)
            {
                $join->on('services_categories.id', '=', 'category_images.imageable_id');
                $join->where('category_images.imageable_type', '=', 'App\ServicesCategory');
            })
            ->leftJoin('images as partner_images', function($join)
            {
                $join->on('service_order_request_items.service_order_partner_id', '=', 'partner_images.imageable_id');
                $join->where('partner_images.imageable_type', '=', 'App\ServicePartner');
            })
            ->where('service_orders.id', $order_id)
            ->where('service_order_request_items.order_request_status', $status)
            ->whereNull('service_orders.deleted_at')
            ->select('service_order_request_items.*', 'customer_info.customer_name',
                'service_partner_info.partner_name',
                'services_categories.category_name', 'service_orders.message as order_details',
                'services_categories.enable_end_location',
                'service_orders.service_order_customer_id',
                'category_images.image_name as category_image',
                'partner_images.image_name as partner_image',
                'service_orders.additional_comment'
            )
            ->groupBy('service_orders.id')
            ->get()
        ;
        $order_images = \App\Image::where('imageable_id', $order_id)
            ->where('imageable_type', 'App\ServiceOrder')
            ->get();
        if(isset($getData[0])){
            $getData[0]['order_images'] = ImageCollection::collection($order_images);
        }
        $return_arr = PartnerOrderRequestDetailsCollection::collection($getData);
        return $return_arr;
    }

    public function OldorderRequestListsByPartner($partner_id){
        $getData = \App\ServiceOrder::leftjoin('service_order_request_items', 'service_orders.id', '=', 'service_order_request_items.service_orders_id')
            ->join('service_partner_info', 'service_partner_info.id', '=', 'service_order_request_items.service_order_partner_id')
            ->leftJoin('services_categories', 'services_categories.id', '=', 'service_order_request_items.orders_items_category_id')
            ->leftJoin('customer_info', 'customer_info.customer_user_id', '=', 'service_orders.service_order_customer_id')
            ->leftJoin('service_order_request_price_offer', 'service_order_request_items.id', '=', 'service_order_request_price_offer.service_order_request_item_id')
            ->leftJoin('images as category_images', function($join)
            {
                $join->on('services_categories.id', '=', 'category_images.imageable_id');
                $join->where('category_images.imageable_type', '=', 'App\ServicesCategory');
            })
            ->where('service_order_request_items.service_order_partner_id', $partner_id)
            ->where('service_order_request_items.order_request_status', 'pending')
            ->where('service_orders.service_order_status', 'requested')
            ->whereNull('service_orders.deleted_at')
            ->select('service_order_request_items.*', 'customer_info.customer_name',
                'service_orders.service_order_customer_id',
                'services_categories.category_name','services_categories.enable_end_location',
            'category_images.image_name as category_image',
                'service_orders.additional_comment',
                'customer_info.customer_profile_image as customer_image',
                'service_order_request_price_offer.id as negotiation_id'
            )
            ->groupBy('service_orders.id')
            ->orderBy('service_orders.created_at', 'desc')
            ->get()
        ;
        $return_arr = PartnerOrderRequestListsCollection::collection($getData);
        return $return_arr;
    }

    //check order existence
    public function checkOrderExist($partner_id, $data){
        $getData = \App\ServiceOrder::with(['service_order_request_items' => function($q) use ($partner_id){
            $q->where('service_order_partner_id', '=', $partner_id);
        }])
            ->get()
            ->toArray()
        ;
    }

    //check is order approved
    public function checkIsOrderApproved($order_id){
        $getData = \App\ServiceOrderItem::where('service_orders_id', $order_id)->first();
        $order_status = 0;
        if(isset($getData->id)){
            $order_status = 1;
        }
        return $order_status;
    }

    //get all offered price list for specific order and partner
    public function getNegotiationListsByOrderIdAndPartner($order_id, $partner_id){
        $getData = \App\ServiceOrderRequestPriceOffer::leftjoin('service_partner_info', 'service_partner_info.id', '=', 'service_order_request_price_offer.partner_id')
            ->leftJoin('customer_info', 'customer_info.customer_user_id', '=', 'service_order_request_price_offer.customer_id')
            ->leftJoin('images as partner_images', function($join)
            {
                $join->on('service_order_request_price_offer.partner_id', '=', 'partner_images.imageable_id');
                $join->where('partner_images.imageable_type', '=', 'App\ServicePartner');
            })
//            ->whereNull('service_order_request_price_offer.deleted_at')
            ->where('service_order_request_price_offer.service_order_id', $order_id)
            ->where('service_order_request_price_offer.partner_id', $partner_id)
            ->select('service_order_request_price_offer.*', 'customer_info.customer_name',
                'customer_info.customer_profile_image as customer_image',
                'partner_images.image_name as partner_image',
                'service_partner_info.partner_name'
            )
            ->get()
        ;
        $return_arr = NegotiationListCollection::collection($getData);
        return $return_arr;
    }

    //get all offered price list for specific order
    public function getNegotiationListsByOrderId($order_id){
        $getData = \App\ServiceOrderRequestPriceOffer::leftjoin('service_partner_info', 'service_partner_info.id', '=', 'service_order_request_price_offer.partner_id')
            ->leftJoin('customer_info', 'customer_info.customer_user_id', '=', 'service_order_request_price_offer.customer_id')
            ->leftJoin('images as partner_images', function($join)
            {
                $join->on('service_order_request_price_offer.partner_id', '=', 'partner_images.imageable_id');
                $join->where('partner_images.imageable_type', '=', 'App\ServicePartner');
            })
//            ->whereNull('service_order_request_price_offer.deleted_at')
            ->where('service_order_request_price_offer.service_order_id', $order_id)
//            ->where('service_order_request_price_offer.partner_id', $partner_id)
            ->select('service_order_request_price_offer.*', 'customer_info.customer_name',
                'customer_info.customer_profile_image as customer_image',
                'partner_images.image_name as partner_image',
                'service_partner_info.partner_name'
//                'service_orders.additional_comment'
            )
            ->get()
        ;
        $return_arr = NegotiationListCollection::collection($getData);
        return $return_arr;
    }

    //get Offer rejected partners
    public function getOfferRejectedPartners($data){
        $return_data = \App\ServiceOrderRequestPriceOffer::leftjoin('service_partner_info', 'service_partner_info.id', '=', 'service_order_request_price_offer.partner_id')
            ->where('service_order_request_price_offer.service_order_id', $data['order_id'])
            ->where('service_order_request_price_offer.offer_status' , 'pending')
            ->select('service_partner_info.*')
            ->get()
        ;
        return $return_data;
    }

    //get rejected partners
    public function getInviteRejectedPartners($data){
        $return_data = \App\ServiceOrderRequestItem::leftjoin('service_partner_info', 'service_partner_info.id', '=', 'service_order_request_items.service_order_partner_id')
            ->where('service_order_request_items.service_orders_id', $data['order_id'])
            ->where('service_order_request_items.service_order_partner_id', '!=', $data['partner_id'])
            ->where('service_order_request_items.order_request_status', 'pending')
            ->select('service_partner_info.*')
            ->get()
        ;
        return $return_data;
    }

    //negotiation status update
    public function negotiationStatusUpdate($data){
        $return_data = \App\ServiceOrderRequestPriceOffer::where('id', $data['negotiation_id'])
            ->where('partner_id', $data['partner_id'])
            ->where('customer_id', auth('api')->user()->id)
            ->update(['offer_status' => $data['status']]);
        return $return_data;
    }

    //negotiation auto rejct
    public function negotiationAutoReject($data){
        $now = date('Y-m-d H:i:s');
        $return_data = \App\ServiceOrderRequestPriceOffer::where('service_order_id', $data['order_id'])
            ->where('id', '!=', $data['negotiation_id'])
            ->where('customer_id', auth('api')->user()->id)
            ->update(['offer_status' => 'rejected', 'deleted_at' => $now])
            ;
        return $return_data;
    }

    //check negotiation status
    public function checkNegotiationStatus($data){
        $return_data = \App\ServiceOrderRequestPriceOffer::where('service_order_id', $data['order_id'])
            ->where('offer_status', '=', $data['status'])->get()->toArray();
        return $return_data;
    }

    //order status update
    public function updateServiceOrderRequestStatus($data){
//        print_r($data); die();
        $now = date('Y-m-d H:i:s');
        $return_data = \App\ServiceOrderRequestItem::where('service_orders_id', $data['order_id'])
            ->where('service_order_partner_id', $data['partner_id'])
            ->update(['order_request_status' => 'accepted',
                'service_order_working_hour' => $data['service_order_working_hour'],
                'orders_items_type_cost' => $data['orders_items_type_cost']
            ])
        ;
        $reject_data = \App\ServiceOrderRequestItem::where('service_orders_id', $data['order_id'])
            ->where('service_order_partner_id', '!=', $data['partner_id'])
            ->update(['order_request_status' => 'rejected', 'deleted_at' => $now])
        ;
        $service_order_data_ = \App\ServiceOrder::where('id', $data['order_id'])
            ->update(['service_order_status' => 'accepted',
                'service_order_grand_total' => $data['orders_items_type_cost'],
                'service_order_amount' => $data['orders_items_type_cost']
            ])
        ;
        return $return_data;
    }

    //current order lists
    public function getCurrentOrderLists($customer_id, $page = 0, $limit = 10){
        $getData = \App\ServiceOrder::leftJoin('service_order_request_items', function($join)
            {
                $join->on('service_orders.id', '=', 'service_order_request_items.service_orders_id');
                $join->whereNotIn('service_order_request_items.order_request_status', ['accepted']);
                $join->whereNull('service_order_request_items.deleted_at');
            })
            ->leftJoin('service_order_items', 'service_orders.id', '=', 'service_order_items.service_orders_id')
            ->leftJoin('service_partner_info', 'service_partner_info.id', '=', 'service_order_items.service_order_partner_id')
            ->leftJoin('services_categories', 'services_categories.id', '=', 'service_order_request_items.orders_items_category_id')
            ->leftJoin('services_categories as cat_complete', 'cat_complete.id', '=', 'service_order_items.orders_items_category_id')
            ->leftJoin('service_config', 'service_config.id', '=', 'service_order_items.service_order_config_id')
            ->leftJoin('service_order_request_price_offer', 'service_order_request_items.id', '=', 'service_order_request_price_offer.service_order_request_item_id')
            ->leftJoin('service_messages', 'service_orders.id', '=', 'service_messages.order_id')
            ->where('service_orders.service_order_customer_id', $customer_id)
//            ->whereNull('service_orders.service_order_payment_id')
            ->whereNotIn('service_orders.service_order_status', ['rejected', 'cancel'])
            ->whereNotIn('service_orders.service_order_deliver_status', ['completed'])
            ->limit($limit)->offset(($page - 1) * $limit)
            ->select('service_orders.*', 'service_order_request_price_offer.id as negotiation_id',
                'service_messages.id as message_id',
                'service_order_request_items.id as request_order_details_id',
                'service_order_items.id as order_details_id',
                'service_order_request_items.order_delivered_location as request_order_address',
                'service_order_items.order_delivered_location as order_address',
                'service_order_items.service_order_working_hour',
                'service_config.service_pricing_currency_unit',
                'service_config.service_pricing_title', 'services_categories.category_name',
                'cat_complete.category_name as cat_category_name',
                'service_order_request_items.service_date as request_order_date',
                'service_order_items.service_date as order_date',
                'service_order_request_items.service_time as request_order_time',
                'service_order_items.service_time as order_time',
                'service_order_items.order_items_status', 'service_order_request_items.order_request_status',
                'service_partner_info.partner_name'
            )
            ->groupBy('service_orders.id')
            ->orderBy('service_orders.created_at', 'desc')
            ->get()
            ;
        $return_arr = OrderCurrentListsCollection::collection($getData);
        return $return_arr;
    }

    public function orderRequestListsByPartner($partner_id){
        $getData = \App\ServiceOrder::leftJoin('service_order_request_items', function($join)
            {
                $join->on('service_orders.id', '=', 'service_order_request_items.service_orders_id');
                $join->where('service_order_request_items.order_request_status', 'pending');
                $join->whereNull('service_order_request_items.deleted_at');
            })
            ->leftJoin('service_order_items', 'service_orders.id', '=', 'service_order_items.service_orders_id')
            ->leftJoin('service_partner_info', 'service_partner_info.id', '=', 'service_order_request_items.service_order_partner_id')
            ->leftJoin('services_categories', 'services_categories.id', '=', 'service_order_request_items.orders_items_category_id')
            ->leftJoin('customer_info', 'customer_info.customer_user_id', '=', 'service_orders.service_order_customer_id')
            ->leftJoin('services_categories as cat_complete', 'cat_complete.id', '=', 'service_order_items.orders_items_category_id')
            ->leftJoin('service_config', 'service_config.id', '=', 'service_order_items.service_order_config_id')
            ->leftJoin('service_order_request_price_offer', 'service_order_request_items.id', '=', 'service_order_request_price_offer.service_order_request_item_id')
            ->leftJoin('images as category_images', function($join)
            {
                $join->on('services_categories.id', '=', 'category_images.imageable_id');
                $join->where('category_images.imageable_type', '=', 'App\ServicesCategory');
            })
            ->where(function ($query) use ($partner_id) {
                $query->where('service_order_request_items.service_order_partner_id', $partner_id)
                    ->orWhere('service_order_items.service_order_partner_id', $partner_id);
            })
//            ->where('service_order_request_items.order_request_status', 'pending')
            ->where('service_orders.service_order_status', 'requested')
            ->whereNull('service_orders.deleted_at')
            ->select('service_order_request_items.*', 'service_order_items.id as order_details_id',
                'service_order_items.order_delivered_location as order_address',
                'service_order_items.service_orders_id as order_id',
                'service_order_items.service_order_working_hour as order_duration',
                'service_order_items.service_items_id',
                'service_config.service_pricing_currency_unit',
                'service_config.service_pricing_title',
                'customer_info.customer_name',
                'service_orders.service_order_customer_id',
                'service_orders.service_order_grand_total',
                'service_orders.created_at',
                'service_orders.is_invalid',
                'service_orders.service_order_customer_delivery_address',
                'services_categories.category_name',
                'cat_complete.category_name as cat_category_name',
                'category_images.image_name as category_image',
                'service_orders.additional_comment',
                'customer_info.customer_profile_image as customer_image',
                'service_order_request_price_offer.id as negotiation_id',
                'service_order_items.service_date as order_date',
                'service_order_items.service_time as order_time',
                'service_order_items.order_items_status'
            )
            ->groupBy('service_orders.id')
            ->orderBy('service_orders.created_at', 'desc')
            ->get()
        ;
        $return_arr = PartnerOrderRequestListsCollection::collection($getData);
        return $return_arr;
    }



    //total current order lists
    public function getTotalCurrentOrderLists($customer_id){
        $getData = \App\ServiceOrder::where('service_orders.service_order_customer_id', $customer_id)
//            ->whereNull('service_orders.service_order_payment_id')
            ->whereNotIn('service_orders.service_order_status', ['rejected', 'cancel'])
            ->whereNotIn('service_orders.service_order_deliver_status', ['completed'])
            ->count()
            ;
        return $getData;
    }

    //current closed lists
    public function getClosedOrderLists($customer_id, $page = 0, $limit = 10){
        $getData = \App\ServiceOrder::leftJoin('service_order_items', 'service_orders.id', '=', 'service_order_items.service_orders_id')
            ->leftJoin('service_order_request_items', function($join)
            {
                $join->on('service_orders.id', '=', 'service_order_request_items.service_orders_id');
                $join->whereIn('service_order_request_items.order_request_status', ['pending']);
                $join->whereNull('service_order_request_items.deleted_at');
            })
            ->leftJoin('service_partner_info', 'service_partner_info.id', '=', 'service_order_items.service_order_partner_id')
            ->leftJoin('services_categories', 'services_categories.id', '=', 'service_order_items.orders_items_category_id')
            ->leftJoin('services_categories as request_cat', 'request_cat.id', '=', 'service_order_request_items.orders_items_category_id')
            ->leftJoin('service_config', 'service_config.id', '=', 'service_order_items.service_order_config_id')
            ->where('service_orders.service_order_customer_id', $customer_id)
//            ->whereNotNull('service_orders.service_order_payment_id')
            ->where(function($q) use ($customer_id) {
                $q->whereIn('service_orders.service_order_deliver_status', ['completed'])
                    ->orWhereIn('service_orders.service_order_status', ['rejected', 'cancel'])
                ;
            })
            ->limit($limit)->offset(($page - 1) * $limit)
            ->select('service_orders.*',
                'service_order_items.id as order_details_id',
                'service_order_items.orders_category_partner_id',
                'service_order_items.order_delivered_location as order_address',
                'service_config.service_pricing_currency_unit',
                'service_config.service_pricing_title', 'services_categories.category_name',
                'request_cat.category_name as request_category_name',
                'service_order_items.service_date as order_date',
                'service_order_items.service_time as order_time',
                'service_partner_info.partner_name',
                'service_order_request_items.id as request_order_details_id',
                'service_order_request_items.order_delivered_location as request_order_address',
                'service_order_request_items.service_date as request_order_date',
                'service_order_request_items.service_time as request_order_time'
            )
            ->orderBy('service_orders.created_at', 'desc')
            ->groupBy('service_orders.id')
            ->get()
        ;
        $return_arr = OrderClosedListsCollection::collection($getData);
        return $return_arr;
    }

    //count total finish lists
    public function getTotalFinishOrderLists($customer_id){
        $getData = \App\ServiceOrder::where('service_orders.service_order_customer_id', $customer_id)
//            ->whereNotNull('service_orders.service_order_payment_id')
            ->where(function($q) use ($customer_id) {
                $q->whereIn('service_orders.service_order_deliver_status', ['completed'])
                    ->orWhereIn('service_orders.service_order_status', ['rejected', 'cancel'])
                ;
            })
            ->count()
        ;
        return $getData;
    }

    //
    public function getRequestOrderPartnerLists($order_id, $customer_id, $status){
        $getData = \App\ServiceOrder::leftJoin('service_order_request_items', function($join) use($status)
        {
            $join->on('service_orders.id', '=', 'service_order_request_items.service_orders_id');
            $join->whereIn('service_order_request_items.order_request_status', [$status]);
            $join->whereNull('service_order_request_items.deleted_at');
        })
            ->leftJoin('service_partner_info', 'service_partner_info.id', '=', 'service_order_request_items.service_order_partner_id')
            ->leftJoin('services_categories', 'services_categories.id', '=', 'service_order_request_items.orders_items_category_id')
            ->where('service_orders.service_order_customer_id', $customer_id)
            ->where('service_orders.id', $order_id)
            ->select('service_orders.*',
                'service_order_request_items.id as request_order_details_id',
                'service_order_request_items.order_delivered_location as request_order_address',
                'services_categories.category_name',
                'service_order_request_items.service_date as request_order_date',
                'service_order_request_items.service_time as request_order_time',
                'service_order_request_items.order_request_status',
                'service_partner_info.partner_name'
            )
            ->orderBy('service_orders.created_at', 'desc')
            ->get()
        ;
        $return_arr = RequestOrderPartnerCollection::collection($getData);
        return $return_arr;
    }


    //details for request order details
    public function getCurrentRequestOrderDetails($order_id, $customer_id){
        $getData = \App\ServiceOrder::leftJoin('service_order_request_items', function($join)
        {
            $join->on('service_orders.id', '=', 'service_order_request_items.service_orders_id');
//            $join->whereIn('service_order_request_items.order_request_status', ['pending']);
            $join->whereNull('service_order_request_items.deleted_at');
        })
            ->leftJoin('services_categories', 'services_categories.id', '=', 'service_order_request_items.orders_items_category_id')
            ->leftJoin('images as category_images', function($join)
            {
                $join->on('services_categories.id', '=', 'category_images.imageable_id');
                $join->where('category_images.imageable_type', '=', 'App\ServicesCategory');
            })
            ->where('service_orders.service_order_customer_id', $customer_id)
            ->where('service_orders.id', $order_id)
            ->select('service_orders.*',
                'service_order_request_items.orders_items_category_id',
                'service_order_request_items.id as request_order_details_id',
                'service_order_request_items.order_delivered_location as request_order_address',
                'services_categories.category_name','services_categories.enable_end_location',
                'service_order_request_items.service_date as request_order_date',
                'service_order_request_items.service_time as request_order_time',
                'service_order_request_items.order_request_status',
                'category_images.image_name as category_image'
            )
            ->groupBy('service_orders.id')
            ->orderBy('service_orders.created_at', 'desc')
            ->get()
            ;
        $return_arr = CurrentRequestOrderDetailsCollection::collection($getData);
        return $return_arr;
    }

    //
    public function getCurrentOrderDetails($order_id, $customer_id){
        $getData = \App\ServiceOrder::leftJoin('service_order_items', function($join)
            {
                $join->on('service_orders.id', '=', 'service_order_items.service_orders_id');
            })
            ->leftJoin('service_partner_info', 'service_partner_info.id', '=', 'service_order_items.service_order_partner_id')
            ->leftJoin('services_categories', 'services_categories.id', '=', 'service_order_items.orders_items_category_id')
            ->leftJoin('service_config', 'service_config.id', '=', 'service_order_items.service_order_config_id')
            ->leftJoin('service_order_request_price_offer', function($join)
            {
                $join->on('service_orders.id', '=', 'service_order_request_price_offer.service_order_id');
                $join->whereIn('service_order_request_price_offer.offer_status', ['accepted']);
            })
            ->leftJoin('images as category_images', function($join)
            {
                $join->on('services_categories.id', '=', 'category_images.imageable_id');
                $join->where('category_images.imageable_type', '=', 'App\ServicesCategory');
            })
            ->leftJoin('images as partner_images', function($join)
            {
                $join->on('service_partner_info.id', '=', 'partner_images.imageable_id');
                $join->where('partner_images.imageable_type', '=', 'App\ServicePartner');
            })
            ->where('service_orders.service_order_customer_id', $customer_id)
            ->where('service_orders.id', $order_id)
            ->select('service_orders.*',
                'service_order_items.service_order_partner_id as partner_id',
                'partner_images.image_name as partner_image',
                'service_order_request_price_offer.id as offer_id',
                'service_order_request_price_offer.orders_items_cost as offer_price',
                'service_order_items.id as order_details_id',
                'service_order_items.order_delivered_location as order_address',
                'service_order_items.service_order_working_hour',
                'services_categories.category_name', 'services_categories.enable_end_location',
                'service_order_items.service_date as order_date',
                'service_order_items.service_time as order_time',
                'service_order_items.orders_items_category_id',
                'service_partner_info.partner_name',
                'service_config.service_pricing_currency_unit',
                'service_config.service_pricing_title',
                'service_order_items.orders_category_partner_id',
                'service_order_items.service_items_id',
                'service_order_items.order_items_status',
                'category_images.image_name as category_image',
                'service_partner_info.partner_user_id'
            )
            ->orderBy('service_orders.created_at', 'desc')
            ->get()
        ;
        $return_arr = CurrentOrderDetailsCollection::collection($getData);
        return $return_arr;
    }


    public function partnerDealOrderDetails($order_id, $partner_id){
        $getData = \App\ServiceOrder::leftJoin('service_order_items', function($join)
        {
            $join->on('service_orders.id', '=', 'service_order_items.service_orders_id');
        })
            ->leftJoin('service_partner_info', 'service_partner_info.id', '=', 'service_order_items.service_order_partner_id')
            ->leftJoin('customer_info', 'customer_info.customer_user_id', '=', 'service_orders.service_order_customer_id')
            ->leftJoin('services_categories', 'services_categories.id', '=', 'service_order_items.orders_items_category_id')
            ->leftJoin('service_config', 'service_config.id', '=', 'service_order_items.service_order_config_id')
            ->leftJoin('images as category_images', function($join)
            {
                $join->on('services_categories.id', '=', 'category_images.imageable_id');
                $join->where('category_images.imageable_type', '=', 'App\ServicesCategory');
            })
            ->where('service_order_items.service_order_partner_id', $partner_id)
            ->where('service_orders.id', $order_id)
            ->select('service_orders.*',
                'service_order_items.service_order_partner_id as partner_id',
                'service_order_items.id as order_details_id',
                'service_order_items.order_delivered_location',
                'services_categories.category_name','services_categories.enable_end_location',
                'service_order_items.service_order_working_hour as orders_items_hour',
                'service_order_items.service_date',
                'service_order_items.service_time',
                'service_order_items.orders_items_category_id',
                'service_order_items.urgent',
                'service_partner_info.partner_name',
                'service_config.service_pricing_currency_unit',
                'service_config.service_pricing_title',
                'service_order_items.service_items_id',
                'service_order_items.order_items_status',
                'category_images.image_name as category_image',
                'customer_info.customer_name',
                'customer_info.customer_profile_image as customer_image'
            )
            ->orderBy('service_orders.created_at', 'desc')
            ->get()
        ;
        $return_arr = PartnerOrderRequestDetailsCollection::collection($getData);
        return $return_arr;

    }

    //
    public function getPartnerCurrentOrderDetails($order_id, $partner_id){
        $getData = \App\ServiceOrder::leftJoin('service_order_items', function($join)
        {
            $join->on('service_orders.id', '=', 'service_order_items.service_orders_id');
        })
            ->leftJoin('service_partner_info', 'service_partner_info.id', '=', 'service_order_items.service_order_partner_id')
            ->leftJoin('customer_info', 'customer_info.customer_user_id', '=', 'service_orders.service_order_customer_id')
            ->leftJoin('services_categories', 'services_categories.id', '=', 'service_order_items.orders_items_category_id')
            ->leftJoin('service_config', 'service_config.id', '=', 'service_order_items.service_order_config_id')
            ->leftJoin('service_order_request_price_offer', function($join)
            {
                $join->on('service_orders.id', '=', 'service_order_request_price_offer.service_order_id');
                $join->whereIn('service_order_request_price_offer.offer_status', ['accepted']);
            })
            ->leftJoin('images as category_images', function($join)
            {
                $join->on('services_categories.id', '=', 'category_images.imageable_id');
                $join->where('category_images.imageable_type', '=', 'App\ServicesCategory');
            })
            ->leftJoin('images as partner_images', function($join)
            {
                $join->on('service_partner_info.id', '=', 'partner_images.imageable_id');
                $join->where('partner_images.imageable_type', '=', 'App\ServicePartner');
            })
            ->where('service_order_items.service_order_partner_id', $partner_id)
            ->where('service_orders.id', $order_id)
            ->select('service_orders.*',
                'service_order_items.service_order_partner_id as partner_id',
                'partner_images.image_name as partner_image',
                'service_order_request_price_offer.id as offer_id',
                'service_order_request_price_offer.orders_items_cost as offer_price',
                'service_order_items.id as order_details_id',
                'service_order_items.order_delivered_location as order_address',
                'services_categories.category_name','services_categories.enable_end_location',
                'service_order_items.service_date as order_date',
                'service_order_items.service_time as order_time',
                'service_order_items.orders_items_category_id',
                'service_partner_info.partner_name',
                'service_config.service_pricing_currency_unit',
                'service_config.service_pricing_title',
                'service_order_items.orders_category_partner_id',
                'service_order_items.service_items_id',
                'service_order_items.order_items_status',
                'service_order_items.service_order_working_hour',
                'category_images.image_name as category_image',
                'customer_info.customer_first_name',
                'customer_info.customer_profile_image',
                'customer_info.customer_user_id as customer_id'
            )
            ->orderBy('service_orders.created_at', 'desc')
            ->get()
        ;
        $return_arr = PartnerCurrentOrderDetailsCollection::collection($getData);
        return $return_arr;
    }


    //partner weekly income
    public function partnerWeeklyIncome($partner_id){
        $monday = strtotime('next Monday -1 week');
        $monday = date('w', $monday)==date('w') ? strtotime(date("Y-m-d",$monday)." +7 days") : $monday;
        $sunday = strtotime(date("Y-m-d",$monday)." +6 days");
        $start_date = date("Y-m-d",$monday);
        $end_date = date("Y-m-d",$sunday);
//        echo $end_date; die();
        $getIncome = \App\ServiceOrder::leftJoin('service_order_items', function($join)
            {
                $join->on('service_orders.id', '=', 'service_order_items.service_orders_id');
            })
            ->where('service_order_items.service_order_partner_id', $partner_id)
            ->where('service_orders.service_order_deliver_status', 'completed')
            ->where('service_orders.service_order_payment_status', 'paid')
            ->where('service_order_items.service_date', '>=', $start_date)
            ->where('service_order_items.service_date', '<=', $end_date)
//            ->get()->toArray()
            ->sum('service_orders.service_order_grand_total')
        ;
        $return_data = [
            "type" => 'weekly income',
            "attributes" => [
                "price" => number_format((float)$getIncome, 2, '.', ''),
            ],
        ];
        return $return_data;
    }

    //upcoming tasks
    public function partnerUpcomingTasks($partner_id){
        $today = date('Y-m-d');
        $getUpcomingTasks = \App\ServiceOrder::leftJoin('service_order_items', function($join)
        {
            $join->on('service_orders.id', '=', 'service_order_items.service_orders_id');
        })
            ->leftJoin('services_categories', 'services_categories.id', '=', 'service_order_items.orders_items_category_id')
            ->leftJoin('service_config', 'service_config.id', '=', 'service_order_items.service_order_config_id')
            ->where('service_order_items.service_order_partner_id', $partner_id)
            ->where('service_orders.service_order_status', 'accepted')
            ->where('service_orders.service_order_deliver_status', 'pending')
            ->where('service_order_items.order_items_status', 'accepted')
            ->where('service_order_items.service_date', '>=', $today)
            ->limit(3)
            ->orderBy('service_order_items.service_date')
            ->select('service_orders.*', 'service_order_items.order_delivered_location as order_address',
            'service_order_items.service_date as order_date', 'service_order_items.service_time as order_time',
                'services_categories.category_name', 'service_config.service_pricing_title',
                'service_order_items.orders_category_partner_id',
                'service_order_items.service_items_id'
            )
            ->get()
        ;
        return PartnerHomeCollection::collection($getUpcomingTasks);
    }

    //partner task invites
    public function partnerTaskInvites($partner_id){
        $getData = \App\ServiceOrder::leftJoin('service_order_request_items', function($join)
        {
            $join->on('service_orders.id', '=', 'service_order_request_items.service_orders_id');
            $join->whereIn('service_order_request_items.order_request_status', ['pending']);
            $join->whereNull('service_order_request_items.deleted_at');
        })
            ->where('service_order_request_items.service_order_partner_id', $partner_id)
            ->count()
        ;
        $return_data = [
            "type" => 'invites',
            "attributes" => [
                "total" => $getData,
            ],
        ];
        return $return_data;
    }


    //partner current order lists
    public function getPartnerCurrentOrderLists($partner_id, $page, $limit){
        $getData = \App\ServiceOrder::leftJoin('service_order_items', 'service_orders.id', '=', 'service_order_items.service_orders_id')
            ->leftJoin('service_partner_info', 'service_partner_info.id', '=', 'service_order_items.service_order_partner_id')
            ->leftJoin('services_categories as cat_complete', 'cat_complete.id', '=', 'service_order_items.orders_items_category_id')
            ->leftJoin('service_config', 'service_config.id', '=', 'service_order_items.service_order_config_id')
            ->leftJoin('customer_info', 'customer_info.customer_user_id', '=', 'service_orders.service_order_customer_id')
            ->where('service_order_items.service_order_partner_id', $partner_id)
            ->whereNotIn('service_orders.service_order_status', ['rejected', 'cancel'])
            ->whereNotIn('service_orders.service_order_deliver_status', ['completed'])
            ->limit($limit)->offset(($page - 1) * $limit)
            ->select('service_orders.*',
                'service_order_items.id as order_details_id',
                'service_order_items.order_delivered_location as order_address',
                'service_order_items.service_order_working_hour',
                'service_config.service_pricing_currency_unit',
                'service_config.service_pricing_title',
                'cat_complete.category_name as cat_category_name',
                'service_order_items.service_date as order_date',
                'service_order_items.service_time as order_time',
                'service_order_items.order_items_status',
                'service_partner_info.partner_name',
                'customer_info.customer_name', 'customer_info.customer_profile_image'
            )
            ->groupBy('service_orders.id')
            ->orderBy('service_orders.created_at', 'desc')
            ->get()
        ;
        $return_arr = PartnerOrderCurrentListsCollection::collection($getData);
        return $return_arr;
    }

    public function getTotalPartnerCurrentOrderLists($partner_id){
        $getData = \App\ServiceOrder::leftJoin('service_order_items', 'service_orders.id', '=', 'service_order_items.service_orders_id')
            ->where('service_order_items.service_order_partner_id', $partner_id)
            ->whereNotIn('service_orders.service_order_status', ['rejected', 'cancel'])
            ->whereNotIn('service_orders.service_order_deliver_status', ['completed'])
            ->count()
            ;

        return $getData;
    }

    //current closed lists
    public function getPartnerFinishOrderLists($partner_id, $page = 0, $limit = 10){
        $getData = \App\ServiceOrder::leftJoin('service_order_items', 'service_orders.id', '=', 'service_order_items.service_orders_id')
            ->leftJoin('service_partner_info', 'service_partner_info.id', '=', 'service_order_items.service_order_partner_id')
            ->leftJoin('customer_info', 'customer_info.customer_user_id', '=', 'service_orders.service_order_customer_id')
            ->leftJoin('services_categories', 'services_categories.id', '=', 'service_order_items.orders_items_category_id')
            ->leftJoin('service_config', 'service_config.id', '=', 'service_order_items.service_order_config_id')
            ->where('service_order_items.service_order_partner_id', $partner_id)
            ->where(function($q){
                $q->whereIn('service_orders.service_order_deliver_status', ['completed'])
                    ->orWhereIn('service_orders.service_order_status', ['rejected', 'cancel'])
                ;
            })
            ->limit($limit)->offset(($page - 1) * $limit)
            ->select('service_orders.*',
                'service_order_items.id as order_details_id',
                'service_order_items.orders_category_partner_id',
                'service_order_items.order_delivered_location as order_address',
                'service_config.service_pricing_currency_unit',
                'service_config.service_pricing_title', 'services_categories.category_name',
                'service_order_items.service_date as order_date',
                'service_order_items.service_time as order_time',
                'service_partner_info.partner_name',
                'customer_info.customer_name', 'customer_info.customer_profile_image'
            )
            ->groupBy('service_orders.id')
            ->orderBy('service_orders.created_at', 'desc')
            ->get()
        ;
        $return_arr = OrderClosedListsCollection::collection($getData);
        return $return_arr;
    }

    //total
    public function getTotalPartnerFinishOrderLists($partner_id){
        $getData = \App\ServiceOrder::leftJoin('service_order_items', 'service_orders.id', '=', 'service_order_items.service_orders_id')
            ->where('service_order_items.service_order_partner_id', $partner_id)
            ->where(function($q){
                $q->whereIn('service_orders.service_order_deliver_status', ['completed'])
                    ->orWhereIn('service_orders.service_order_status', ['rejected', 'cancel'])
                ;
            })
            ->groupBy('service_orders.id')
            ->count()
        ;
        return $getData;
    }

    public function getOrderDetailsForPayment($order_id, $customer_id){

        $getData = \App\ServiceOrder::leftJoin('service_order_items', function($join)
        {
            $join->on('service_orders.id', '=', 'service_order_items.service_orders_id');
        })

        ->leftJoin('services_categories', 'services_categories.id', '=', 'service_order_items.orders_items_category_id')
        ->where('service_orders.service_order_customer_id', $customer_id)
        ->where('service_orders.id', $order_id)
        ->select('service_orders.*','services_categories.category_name','service_order_items.*')->first();

        return $getData;
    }

    //
    public function getCurrentOrderDetailsArr($order_id, $customer_id){
        $getData = \App\ServiceOrder::leftJoin('service_order_items', function($join)
        {
            $join->on('service_orders.id', '=', 'service_order_items.service_orders_id');
        })
            ->leftJoin('service_partner_info', 'service_partner_info.id', '=', 'service_order_items.service_order_partner_id')
            ->leftJoin('services_categories', 'services_categories.id', '=', 'service_order_items.orders_items_category_id')
            ->leftJoin('service_config', 'service_config.id', '=', 'service_order_items.service_order_config_id')
            ->leftJoin('service_order_request_price_offer', function($join)
            {
                $join->on('service_orders.id', '=', 'service_order_request_price_offer.service_order_id');
                $join->whereIn('service_order_request_price_offer.offer_status', ['accepted']);
            })
            ->leftJoin('images as category_images', function($join)
            {
                $join->on('services_categories.id', '=', 'category_images.imageable_id');
                $join->where('category_images.imageable_type', '=', 'App\ServicesCategory');
            })
            ->leftJoin('images as partner_images', function($join)
            {
                $join->on('service_partner_info.id', '=', 'partner_images.imageable_id');
                $join->where('partner_images.imageable_type', '=', 'App\ServicePartner');
            })
            ->leftJoin('customer_info', 'customer_info.customer_user_id', '=', 'service_orders.service_order_customer_id')
            ->where('service_orders.service_order_customer_id', $customer_id)
            ->where('service_orders.id', $order_id)
            ->select('service_orders.*',
                'service_order_items.service_order_partner_id as partner_id',
                'partner_images.image_name as partner_image',
                'service_order_request_price_offer.id as offer_id',
                'service_order_request_price_offer.orders_items_cost as offer_price',
                'service_order_items.id as order_details_id',
                'service_order_items.order_delivered_location as order_address',
                'service_order_items.service_order_working_hour',
                'services_categories.category_name', 'services_categories.enable_end_location',
                'service_order_items.service_date as order_date',
                'service_order_items.service_time as order_time',
                'service_order_items.orders_items_category_id',
                'service_partner_info.partner_name',
                'service_config.service_pricing_currency_unit',
                'service_config.service_pricing_title',
                'service_order_items.orders_category_partner_id',
                'service_order_items.service_items_id',
                'service_order_items.order_items_status',
                'category_images.image_name as category_image',
                'service_partner_info.partner_user_id',
                'customer_info.customer_name', 'customer_info.customer_profile_image'
            )
            ->orderBy('service_orders.created_at', 'desc')
            ->get()->toArray()
        ;
        return $getData;
    }

    public function getAllOfferLists($order_id, $customer_id){
        $getData = \App\ServiceOrderRequestPriceOffer::leftJoin('service_partner_info', 'service_partner_info.id', '=', 'service_order_request_price_offer.partner_id')
            ->leftJoin('customer_info', 'customer_info.customer_user_id', '=', 'service_order_request_price_offer.customer_id')
            ->where('service_order_request_price_offer.service_order_id', '=', $order_id)
            ->withTrashed()
            ->select('service_order_request_price_offer.*', 'customer_info.customer_name', 'service_partner_info.partner_name')
            ->get()->toArray()
        ;
        return $getData;
    }
}

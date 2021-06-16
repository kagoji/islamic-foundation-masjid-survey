<?php

namespace App\Repositories;


use App\Http\Resources\PartnerServiceItemsCollection;
use App\Http\Resources\PromotionCollection;
use App\Http\Resources\ServiceItemsCollection;
use App\Http\Resources\ServiceItemsCustomerCollection;
use App\Repositories\Interfaces\ServiceRepositoryInterface;
use App\ServiceItemPricing;


class ServiceRepository implements ServiceRepositoryInterface
{
    public function getServiceDetailsById($service_id){
        $serviceData = ServiceItemPricing::where(['service_item_pricing.service_pricing_item_id' => $service_id])
            ->leftJoin('services_categories', 'service_item_pricing.service_pricing_category_id', '=', 'services_categories.id')
            ->leftJoin('service_partner_info', 'service_item_pricing.service_pricing_partner_id', '=', 'service_partner_info.id')
            ->leftJoin('service_config', 'service_item_pricing.service_config_id', '=', 'service_config.id')
            ->leftJoin('service_item_frequencies', 'service_item_pricing.service_pricing_item_id', '=', 'service_item_frequencies.service_item_id')
            ->leftJoin('service_frequencies', 'service_frequencies.id', '=', 'service_item_frequencies.service_frequency_id')
            ->leftJoin('images as partner_images', function($join)
            {
                $join->on('service_item_pricing.service_pricing_partner_id', '=', 'partner_images.imageable_id');
                $join->where('partner_images.imageable_type', '=', 'App\ServicePartner');
            })
            ->select(['service_item_pricing.*', 'service_config.service_pricing_title', 'service_config.service_pricing_title_est',
                'service_config.service_pricing_title_rus', 'service_config.service_pricing_description',
                'service_config.service_pricing_description_est', 'service_config.service_pricing_description_rus',
                'service_config.service_pricing_currency_unit', 'service_config.service_pricing_unit_cost_amount',
                'services_categories.category_name', 'services_categories.category_name_est', 'services_categories.category_name_rus',
                'service_frequencies.frequency_name', 'service_frequencies.frequency_name_est',
                'service_frequencies.frequency_name_rus', 'service_partner_info.partner_name',
                'service_partner_info.partner_name_est', 'service_partner_info.partner_name_rus',
                'partner_images.image_name', 'service_config.is_service_date'
            ])
            ->get()
            ->toArray();
        $reArrangeArr = array();
        foreach ($serviceData as $key => $data){
            $reArrangeArr['service_pricing_title'] = $data['service_pricing_title'];
            $reArrangeArr['service_pricing_title_est'] = $data['service_pricing_title_est'];
            $reArrangeArr['service_pricing_title_rus'] = $data['service_pricing_title_rus'];
            $reArrangeArr['service_pricing_description'] = $data['service_pricing_description'];
            $reArrangeArr['service_pricing_description_est'] = $data['service_pricing_description_est'];
            $reArrangeArr['service_pricing_description_rus'] = $data['service_pricing_description_rus'];
            $reArrangeArr['partner_name'] = $data['partner_name'];
            $reArrangeArr['partner_name_est'] = $data['partner_name_est'];
            $reArrangeArr['partner_name_rus'] = $data['partner_name_rus'];
            $reArrangeArr['partner_logo'] = url('/service_images/partner_images').'/' . $data['image_name'];
            $reArrangeArr['service_pricing_currency_unit'] = $data['service_pricing_currency_unit'];
            $reArrangeArr['service_pricing_unit_cost_amount'] = $data['service_pricing_unit_cost_amount'];
            $reArrangeArr['service_frequency'] = $data['frequency_name'];
            $reArrangeArr['service_frequency_est'] = $data['frequency_name_est'];
            $reArrangeArr['service_frequency_rus'] = $data['frequency_name_rus'];
            $reArrangeArr['category_name'] = $data['category_name'];
            $reArrangeArr['category_name_est'] = $data['category_name_est'];
            $reArrangeArr['category_name_rus'] = $data['category_name_rus'];
            $reArrangeArr['is_service_date'] = $data['is_service_date'];
            $reArrangeArr['service_id'] = $service_id;
        }
        $reArrangeArr['service_images'] = \App\Image::where(['imageable_id' => $service_id, 'imageable_type' => 'App\ServiceItem'])->get()->toArray();
        \App\System::EventLogWrite('retrieve,services_item_pricing', json_encode($service_id));

        return $reArrangeArr;
    }


    public function getServiceDetailsByIds($service_ids){
        $serviceData = ServiceItemPricing::leftJoin('services_categories', 'service_item_pricing.service_pricing_category_id', '=', 'services_categories.id')
            ->leftJoin('service_partner_info', 'service_item_pricing.service_pricing_partner_id', '=', 'service_partner_info.id')
            ->leftJoin('service_config', 'service_item_pricing.service_config_id', '=', 'service_config.id')
            ->leftJoin('service_item_frequencies', 'service_item_pricing.service_pricing_item_id', '=', 'service_item_frequencies.service_item_id')
            ->leftJoin('service_frequencies', 'service_frequencies.id', '=', 'service_item_frequencies.service_frequency_id')
            ->leftJoin('images as partner_images', function($join)
            {
                $join->on('service_item_pricing.service_pricing_partner_id', '=', 'partner_images.imageable_id');
                $join->where('partner_images.imageable_type', '=', 'App\ServicePartner');
            })
            ->whereIn('service_item_pricing.service_pricing_item_id', $service_ids)
            ->select(['service_item_pricing.*', 'service_config.service_pricing_title', 'service_config.service_pricing_title_est',
                'service_config.service_pricing_title_rus', 'service_config.service_pricing_description',
                'service_config.service_pricing_description_est', 'service_config.service_pricing_description_rus',
                'service_config.service_pricing_currency_unit', 'service_config.service_pricing_unit_cost_amount',
                'services_categories.category_name', 'services_categories.category_name_est', 'services_categories.category_name_rus',
                'service_frequencies.frequency_name', 'service_frequencies.frequency_name_est',
                'service_frequencies.frequency_name_rus', 'service_partner_info.partner_name',
                'service_partner_info.partner_name_est', 'service_partner_info.partner_name_rus',
                'partner_images.image_name', 'service_config.is_service_date'
            ])
            ->get()
            ->toArray();
        $reArrangeArr = array();
        $totalPrice = array(); $currency = '';
        foreach ($serviceData as $key => $data){
            $reArrangeArr['itemDetails'][$data['service_pricing_item_id']]['service_pricing_title'] = $data['service_pricing_title'];
            $reArrangeArr['itemDetails'][$data['service_pricing_item_id']]['service_pricing_title_est'] = $data['service_pricing_title_est'];
            $reArrangeArr['itemDetails'][$data['service_pricing_item_id']]['service_pricing_title_rus'] = $data['service_pricing_title_rus'];
            $reArrangeArr['itemDetails'][$data['service_pricing_item_id']]['service_pricing_description'] = $data['service_pricing_description'];
            $reArrangeArr['itemDetails'][$data['service_pricing_item_id']]['service_pricing_description_est'] = $data['service_pricing_description_est'];
            $reArrangeArr['itemDetails'][$data['service_pricing_item_id']]['service_pricing_description_rus'] = $data['service_pricing_description_rus'];
            $reArrangeArr['itemDetails'][$data['service_pricing_item_id']]['partner_name'] = $data['partner_name'];
            $reArrangeArr['itemDetails'][$data['service_pricing_item_id']]['partner_name_est'] = $data['partner_name_est'];
            $reArrangeArr['itemDetails'][$data['service_pricing_item_id']]['partner_name_rus'] = $data['partner_name_rus'];
            $reArrangeArr['itemDetails'][$data['service_pricing_item_id']]['partner_logo'] = url('/service_images/partner_images').'/' . $data['image_name'];
            $reArrangeArr['itemDetails'][$data['service_pricing_item_id']]['service_pricing_currency_unit'] = $data['service_pricing_currency_unit'];
            $reArrangeArr['itemDetails'][$data['service_pricing_item_id']]['service_pricing_unit_cost_amount'] = $data['service_pricing_unit_cost_amount'];
            $reArrangeArr['itemDetails'][$data['service_pricing_item_id']]['service_frequency'] = $data['frequency_name'];
            $reArrangeArr['itemDetails'][$data['service_pricing_item_id']]['service_frequency_est'] = $data['frequency_name_est'];
            $reArrangeArr['itemDetails'][$data['service_pricing_item_id']]['service_frequency_rus'] = $data['frequency_name_rus'];
            $reArrangeArr['itemDetails'][$data['service_pricing_item_id']]['category_name'] = $data['category_name'];
            $reArrangeArr['itemDetails'][$data['service_pricing_item_id']]['category_name_est'] = $data['category_name_est'];
            $reArrangeArr['itemDetails'][$data['service_pricing_item_id']]['category_name_rus'] = $data['category_name_rus'];
            $reArrangeArr['itemDetails'][$data['service_pricing_item_id']]['is_service_date'] = $data['is_service_date'];
            $reArrangeArr['itemDetails'][$data['service_pricing_item_id']]['service_images'] = \App\Image::where(['imageable_id' => [$data['service_pricing_item_id']], 'imageable_type' => 'App\ServiceItem'])->get()->toArray();
            $totalPrice[$data['service_pricing_item_id']] = $data['service_pricing_unit_cost_amount'];
            $currency = $data['service_pricing_currency_unit'];
        }
        $reArrangeArr['totalPrice'] = !empty($totalPrice) ? array_sum($totalPrice) : 0;
        $reArrangeArr['currency'] = $currency;
        \App\System::EventLogWrite('retrieve,services_item_pricing', json_encode($service_ids));
        return $reArrangeArr;
    }


    public function getServiceItemByIdUsingCollection($service_id){
        $serviceData = \App\ServiceItemPricing::where(['service_item_pricing.service_pricing_item_id' => $service_id])
            ->leftJoin('services_categories', 'service_item_pricing.service_pricing_category_id', '=', 'services_categories.id')
            ->leftJoin('service_partner_info', 'service_item_pricing.service_pricing_partner_id', '=', 'service_partner_info.id')
            ->leftJoin('service_config', 'service_item_pricing.service_config_id', '=', 'service_config.id')
            ->leftJoin('service_item_frequencies', 'service_item_pricing.service_pricing_item_id', '=', 'service_item_frequencies.service_item_id')
            ->leftJoin('service_frequencies', 'service_frequencies.id', '=', 'service_item_frequencies.service_frequency_id')
            ->leftJoin('images as partner_images', function($join)
            {
                $join->on('service_item_pricing.service_pricing_partner_id', '=', 'partner_images.imageable_id');
                $join->where('partner_images.imageable_type', '=', 'App\ServicePartner');
            })
//            ->leftJoin('images as service_images', function($join)
//            {
//                $join->on('service_item_pricing.service_pricing_item_id', '=', 'service_images.imageable_id');
//                $join->where('service_images.imageable_type', '=', 'App\ServiceItem');
//            })
            ->leftJoin('images as category_images', function($join)
            {
                $join->on('services_categories.id', '=', 'category_images.imageable_id');
                $join->where('category_images.imageable_type', '=', 'App\ServicesCategory');
            })
            ->select(['service_item_pricing.*', 'service_config.service_pricing_title', 'service_config.service_pricing_title_est',
                'service_config.service_pricing_title_rus', 'service_config.service_pricing_description',
                'service_config.service_pricing_description_est', 'service_config.service_pricing_description_rus',
                'service_config.service_pricing_currency_unit', 'service_config.service_pricing_unit_cost_amount',
                'service_config.address as special_task_address','service_config.duration as special_task_duration',
                'services_categories.category_name', 'services_categories.category_name_est', 'services_categories.category_name_rus',
                'service_frequencies.frequency_name', 'service_frequencies.frequency_name_est',
                'service_frequencies.frequency_name_rus', 'service_partner_info.partner_name',
                'service_partner_info.partner_email','service_partner_info.partner_address',
                'service_partner_info.partner_name_est', 'service_partner_info.partner_name_rus',
                'partner_images.image_name as partner_image',
//                'service_images.image_name as service_image',
                'category_images.image_name as category_image',
                'service_config.is_service_date', 'services_categories.parent_id'
            ])
            ->orderBy('service_item_pricing.created_at', 'desc')
            ->get();
        $return_arr = ServiceItemsCollection::collection($serviceData);
        return $return_arr;
    }


    public function getServiceItemsByPartner($partner_id, $page = 0, $limit = 10){
        $serviceData = \App\ServiceItemPricing::leftJoin('services_categories', 'service_item_pricing.service_pricing_category_id', '=', 'services_categories.id')
            ->leftJoin('service_partner_info', 'service_item_pricing.service_pricing_partner_id', '=', 'service_partner_info.id')
            ->leftJoin('service_config', 'service_item_pricing.service_config_id', '=', 'service_config.id')
            ->leftJoin('service_item_frequencies', 'service_item_pricing.service_pricing_item_id', '=', 'service_item_frequencies.service_item_id')
            ->leftJoin('service_frequencies', 'service_frequencies.id', '=', 'service_item_frequencies.service_frequency_id')
            ->leftJoin('images as service_images', function($join)
            {
                $join->on('service_item_pricing.service_pricing_partner_id', '=', 'service_item_pricing.service_pricing_item_id');
                $join->where('service_images.imageable_type', '=', 'App\ServiceItem');
            })
            ->leftJoin('images as category_images', function($join)
            {
                $join->on('services_categories.id', '=', 'category_images.imageable_id');
                $join->where('category_images.imageable_type', '=', 'App\ServicesCategory');
            })
            ->where('service_item_pricing.service_pricing_partner_id', $partner_id)
//            ->where('service_partner_info.partner_status', '=', 'active')
//            ->where('service_item_pricing.status', '=', 'active')
            ->limit($limit)->offset(($page - 1) * $limit)
            ->select(['service_item_pricing.*', 'service_config.service_pricing_title', 'service_config.service_pricing_title_est',
                'service_config.service_pricing_title_rus', 'service_config.service_pricing_description',
                'service_config.service_pricing_description_est', 'service_config.service_pricing_description_rus',
                'service_config.service_pricing_currency_unit', 'service_config.service_pricing_unit_cost_amount',
                'services_categories.category_name', 'services_categories.category_name_est', 'services_categories.category_name_rus',
                'service_frequencies.frequency_name', 'service_frequencies.frequency_name_est',
                'service_frequencies.frequency_name_rus', 'service_partner_info.partner_name',
                'service_partner_info.partner_name_est', 'service_partner_info.partner_name_rus',
                'service_partner_info.partner_email','service_partner_info.partner_address',
                 'service_images.image_name as service_image',
                'category_images.image_name as category_image',
                'service_config.is_service_date', 'services_categories.parent_id',
                'service_config.address', 'service_config.duration'
            ])
            ->groupBy('service_item_pricing.service_pricing_item_id')
            ->orderBy('service_item_pricing.created_at', 'desc')
            ->get();
        $return_arr = PartnerServiceItemsCollection::collection($serviceData);
        return $return_arr;
    }

    //count
    public function getTotalServiceItemsByPartner($partner_id){
        $getData = \App\ServiceItemPricing::leftJoin('service_partner_info', 'service_item_pricing.service_pricing_partner_id', '=', 'service_partner_info.id')
            ->where('service_item_pricing.service_pricing_partner_id', $partner_id)
            ->where('service_partner_info.partner_status', '=', 'active')
            ->where('service_item_pricing.status', '=', 'active')
            ->count();
        return $getData;
    }

    public function getProfileServiceItemsByPartner($partner_id, $page = 0, $limit = 10){
        $serviceData = \App\ServiceItemPricing::leftJoin('services_categories', 'service_item_pricing.service_pricing_category_id', '=', 'services_categories.id')
            ->leftJoin('service_partner_info', 'service_item_pricing.service_pricing_partner_id', '=', 'service_partner_info.id')
            ->leftJoin('service_config', 'service_item_pricing.service_config_id', '=', 'service_config.id')
            ->leftJoin('service_item_frequencies', 'service_item_pricing.service_pricing_item_id', '=', 'service_item_frequencies.service_item_id')
            ->leftJoin('service_frequencies', 'service_frequencies.id', '=', 'service_item_frequencies.service_frequency_id')
            ->leftJoin('images as service_images', function($join)
            {
                $join->on('service_item_pricing.service_pricing_partner_id', '=', 'service_item_pricing.service_pricing_item_id');
                $join->where('service_images.imageable_type', '=', 'App\ServiceItem');
            })
            ->leftJoin('images as category_images', function($join)
            {
                $join->on('services_categories.id', '=', 'category_images.imageable_id');
                $join->where('category_images.imageable_type', '=', 'App\ServicesCategory');
            })
            ->where('service_item_pricing.service_pricing_partner_id', $partner_id)
//            ->where('service_partner_info.partner_status', '=', 'active')
//            ->where('service_item_pricing.status', '=', 'active')
            ->limit($limit)->offset(($page - 1) * $limit)
            ->select(['service_item_pricing.*', 'service_config.service_pricing_title', 'service_config.service_pricing_title_est',
                'service_config.service_pricing_title_rus', 'service_config.service_pricing_description',
                'service_config.service_pricing_description_est', 'service_config.service_pricing_description_rus',
                'service_config.service_pricing_currency_unit', 'service_config.service_pricing_unit_cost_amount',
                'services_categories.category_name', 'services_categories.category_name_est', 'services_categories.category_name_rus',
                'service_frequencies.frequency_name', 'service_frequencies.frequency_name_est',
                'service_frequencies.frequency_name_rus', 'service_partner_info.partner_name',
                'service_partner_info.partner_name_est', 'service_partner_info.partner_name_rus',
                'service_partner_info.partner_email','service_partner_info.partner_address',
                'service_images.image_name as service_image',
                'category_images.image_name as category_image',
                'service_config.is_service_date', 'services_categories.parent_id',
                'service_config.address', 'service_config.duration'
            ])
            ->groupBy('service_item_pricing.service_pricing_item_id')
            ->get();
        $return_arr = PartnerServiceItemsCollection::collection($serviceData);
        return $return_arr;
    }

    //count
    public function getProfileTotalServiceItemsByPartner($partner_id){
        $getData = \App\ServiceItemPricing::where('service_item_pricing.service_pricing_partner_id', $partner_id)
//            ->where('service_partner_info.partner_status', '=', 'active')
//            ->where('service_item_pricing.status', '=', 'active')
            ->count();
        return $getData;
    }

    public function getAllServiceItems($partner_id = '', $page = 0, $limit = 10){
        $serviceData = \App\ServiceItemPricing::leftJoin('services_categories', 'service_item_pricing.service_pricing_category_id', '=', 'services_categories.id')
                ->leftJoin('service_partner_info', 'service_item_pricing.service_pricing_partner_id', '=', 'service_partner_info.id')
                ->leftJoin('service_config', 'service_item_pricing.service_config_id', '=', 'service_config.id')
                ->leftJoin('service_item_frequencies', 'service_item_pricing.service_pricing_item_id', '=', 'service_item_frequencies.service_item_id')
                ->leftJoin('service_frequencies', 'service_frequencies.id', '=', 'service_item_frequencies.service_frequency_id')
                ->leftJoin('images as partner_images', function($join)
                {
                    $join->on('service_item_pricing.service_pricing_partner_id', '=', 'partner_images.imageable_id');
                    $join->where('partner_images.imageable_type', '=', 'App\ServicePartner');
                })
                ->leftJoin('images as category_images', function($join)
                {
                    $join->on('services_categories.id', '=', 'category_images.imageable_id');
                    $join->where('category_images.imageable_type', '=', 'App\ServicesCategory');
                })
                ->where('service_partner_info.partner_status', '=', 'active')
                ->where('service_item_pricing.status', '=', 'active')
                ->whereDate('service_item_pricing.offer_from', '<=', date("Y-m-d"))
                ->whereDate('service_item_pricing.offer_to', '>=', date("Y-m-d"))
                ->limit($limit)->offset(($page - 1) * $limit)
                ->select(['service_item_pricing.*', 'service_config.service_pricing_title', 'service_config.service_pricing_title_est',
                    'service_config.service_pricing_title_rus', 'service_config.service_pricing_description',
                    'service_config.service_pricing_description_est', 'service_config.service_pricing_description_rus',
                    'service_config.service_pricing_currency_unit', 'service_config.service_pricing_unit_cost_amount',
                    'services_categories.category_name', 'services_categories.category_name_est', 'services_categories.category_name_rus',
                    'service_frequencies.frequency_name', 'service_frequencies.frequency_name_est',
                    'service_frequencies.frequency_name_rus', 'service_partner_info.partner_name',
                    'service_partner_info.partner_name_est', 'service_partner_info.partner_name_rus',
                    'service_partner_info.partner_email','service_partner_info.partner_address',
                    'partner_images.image_name as partner_image',
                    'category_images.image_name as category_image',
                    'service_config.is_service_date', 'services_categories.parent_id',
                    'service_config.address as special_task_address',
                    'service_config.duration as special_task_duration',
                    'service_partner_info.partner_user_id'
                ])
                ->orderBy('service_item_pricing.created_at', 'desc')
//                ->get()
        ;
        if($partner_id){
            $serviceData =  $serviceData->whereNotIn('service_item_pricing.service_pricing_partner_id', [$partner_id]);
        }
        $getDataList = $serviceData->get();

        $return_arr = ServiceItemsCustomerCollection::collection($getDataList);
        return $return_arr;
    }


    //get promotion items
    public function getActivePromotionLists(){
        $getAllPromotionList = \App\ServiceItemPromote::leftjoin('service_item_pricing', 'service_item_pricing.service_pricing_item_id', '=', 'service_item_promotion.service_item_id')
            ->leftJoin('service_config', 'service_item_pricing.service_config_id', '=', 'service_config.id')
            ->leftJoin('service_partner_info', 'service_item_pricing.service_pricing_partner_id', '=', 'service_partner_info.id')
            ->whereDate('service_item_promotion.start_date', '<=', date("Y-m-d"))
            ->whereDate('service_item_promotion.end_date', '>=', date("Y-m-d"))
            ->whereDate('service_item_pricing.offer_from', '<=', date("Y-m-d"))
            ->whereDate('service_item_pricing.offer_to', '>=', date("Y-m-d"))
            ->whereNotNull('service_item_promotion.promotion_payment_id')
            ->where('service_item_pricing.status', '=', 'active')
            ->whereNull('service_item_pricing.deleted_at')
            ->get()
//            ->toArray()
        ;

        $return_arr = PromotionCollection::collection($getAllPromotionList);
        return $return_arr;
    }

    //get promotion list same data format
    public function getActivePromotionListsLatest(){
        $getAllPromotionList = \App\ServiceItemPromote::leftjoin('service_item_pricing', 'service_item_pricing.service_pricing_item_id', '=', 'service_item_promotion.service_item_id')
            ->leftJoin('service_config', 'service_item_pricing.service_config_id', '=', 'service_config.id')
            ->leftJoin('service_partner_info', 'service_item_pricing.service_pricing_partner_id', '=', 'service_partner_info.id')
            ->leftJoin('services_categories', 'service_item_pricing.service_pricing_category_id', '=', 'services_categories.id')
            ->leftJoin('service_item_frequencies', 'service_item_pricing.service_pricing_item_id', '=', 'service_item_frequencies.service_item_id')
            ->leftJoin('service_frequencies', 'service_frequencies.id', '=', 'service_item_frequencies.service_frequency_id')
            ->leftJoin('images as partner_images', function($join)
            {
                $join->on('service_item_pricing.service_pricing_partner_id', '=', 'partner_images.imageable_id');
                $join->where('partner_images.imageable_type', '=', 'App\ServicePartner');
            })
            ->leftJoin('images as category_images', function($join)
            {
                $join->on('services_categories.id', '=', 'category_images.imageable_id');
                $join->where('category_images.imageable_type', '=', 'App\ServicesCategory');
            })
            ->whereDate('service_item_promotion.start_date', '<=', date("Y-m-d"))
            ->whereDate('service_item_promotion.end_date', '>=', date("Y-m-d"))
            ->whereDate('service_item_pricing.offer_from', '<=', date("Y-m-d"))
            ->whereDate('service_item_pricing.offer_to', '>=', date("Y-m-d"))
            ->whereNotNull('service_item_promotion.promotion_payment_id')
            ->where('service_item_pricing.status', '=', 'active')
            ->whereNull('service_item_pricing.deleted_at')
            ->select(['service_item_pricing.*', 'service_config.service_pricing_title', 'service_config.service_pricing_title_est',
                'service_config.service_pricing_title_rus', 'service_config.service_pricing_description',
                'service_config.service_pricing_description_est', 'service_config.service_pricing_description_rus',
                'service_config.service_pricing_currency_unit', 'service_config.service_pricing_unit_cost_amount',
                'services_categories.category_name', 'services_categories.category_name_est', 'services_categories.category_name_rus',
                'service_frequencies.frequency_name', 'service_frequencies.frequency_name_est',
                'service_frequencies.frequency_name_rus', 'service_partner_info.partner_name',
                'service_partner_info.partner_name_est', 'service_partner_info.partner_name_rus',
                'service_partner_info.partner_email','service_partner_info.partner_address',
                'partner_images.image_name as partner_image',
                'category_images.image_name as category_image',
                'service_config.is_service_date', 'services_categories.parent_id',
                'service_config.address as special_task_address',
                'service_config.duration as special_task_duration',
                'service_partner_info.partner_user_id'
            ])
            ->get()
//            ->toArray()
        ;

        $return_arr = ServiceItemsCustomerCollection::collection($getAllPromotionList);
        return $return_arr;
    }

    #ServiceItemPromotion
    public function getServiceItemPromotion($item_promotion_id){
        $item_promotion = \App\ServiceItemPromote::where('service_item_promotion.id',$item_promotion_id)
            ->leftJoin('promotion_plans','service_item_promotion.promotion_plan_id','=','promotion_plans.id')
            ->select('service_item_promotion.*','promotion_plans.title as promotion_plan_title')
            ->first();

        return $item_promotion;
    }




}

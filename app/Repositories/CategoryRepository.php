<?php

namespace App\Repositories;


use App\Http\Resources\CategoryCollection;
use App\Http\Resources\CategoryWithoutPaginationCollection;
use App\Http\Resources\PartnerTasksCollection;
use App\Http\Resources\PopularTaskCollection;
use App\Http\Resources\SearchPartnerTasksCollection;
use App\Http\Resources\SubCategoryCollection;
use App\Http\Resources\TasksDetailsPartnerWiseCollection;
use App\Http\Resources\TasksPartnerCollection;
use App\Http\Resources\TasksPartnerModifyCollection;
use App\Repositories\Interfaces\CategoryRepositoryInterface;
use App\ServicePartner;
use Illuminate\Support\Facades\DB;


class CategoryRepository implements CategoryRepositoryInterface
{
    public function getAllCategories(){
        $getAllList = \App\ServicesCategory::leftJoin('images', function($join)
            {
                $join->on('services_categories.id', '=', 'images.imageable_id');
                $join->where('images.imageable_type', '=', 'App\ServicesCategory');
            })
            ->select('services_categories.*', 'images.image_name')
            ->get()->toArray()
            ;
        $return_data = [];
        if(!empty($getAllList)){
            foreach ($getAllList as $key => $val){
                if($val['parent_id'] == -1){
                    $return_data[$val['id']]['name'] = $val['category_name'];
                    $return_data[$val['id']]['image'] = $val['image_name'] ? url('/service_images/category_images').'/' . $val['image_name'] : '';
                } else {
                    $return_data[$val['parent_id']]['subcategory'][$val['id']]['name'] = $val['category_name'];
                    $return_data[$val['parent_id']]['subcategory'][$val['id']]['image'] = $val['image_name'] ? url('/service_images/category_images').'/' . $val['image_name'] : '';
                }
            }
        }
        return $return_data;
    }


    public function getCategories($page = 0, $limit = 10){
        $getAllList = \App\ServicesCategory::leftJoin('images', function($join)
        {
            $join->on('services_categories.id', '=', 'images.imageable_id');
            $join->where('images.imageable_type', '=', 'App\ServicesCategory');
        })
            ->where('services_categories.parent_id', '-1')
            ->select('services_categories.*', 'images.image_name')
//            ->orderBy('services_categories.order')
            ->orderBy('services_categories.created_at', 'desc')
            ->limit($limit)->offset(($page - 1) * $limit)
            ->get()
        ;


        foreach($getAllList as $key => $val){
            $getAllList[$key]->type = 'categories';
        }

        $return_data = CategoryCollection::collection($getAllList);
        return $return_data;
    }


    public function getTotalCategories(){
        $getData  = \App\ServicesCategory::count();
        return $getData;
    }

    public function getSubCategories($category_id, $page = 0, $limit = 10){
        $getAllList = \App\ServicesCategory::where('services_categories.parent_id', $category_id)
        ->leftJoin('images', function($join)
        {
            $join->on('services_categories.id', '=', 'images.imageable_id');
            $join->where('images.imageable_type', '=', 'App\ServicesCategory');
        })
        ->join('categories_partners', 'services_categories.id', '=', 'categories_partners.category_id')
        ->select('services_categories.*', 'images.image_name',DB::raw('count(categories_partners.partner_id) as partner_count'),'categories_partners.partner_categories_fee', 'categories_partners.partner_categories_currency')
        ->groupBy('categories_partners.category_id')
//        ->orderBy('services_categories.order')
        ->orderBy('services_categories.created_at', 'desc')
        ->limit($limit)->offset(($page - 1) * $limit)
        ->get();
        foreach($getAllList as $key => $val){
            $getAllList[$key]->type = 'tasks';
        }
        $return_data = CategoryCollection::collection($getAllList);
        return $return_data;
    }

    //without pagination
    public function getCategoriesListsWithoutPagination(){
        $getAllList = \App\ServicesCategory::leftJoin('images', function($join)
        {
            $join->on('services_categories.id', '=', 'images.imageable_id');
            $join->where('images.imageable_type', '=', 'App\ServicesCategory');
        })
            ->where('services_categories.parent_id', '-1')
            ->select('services_categories.*', 'images.image_name')
            ->orderBy('services_categories.order')
            ->get()
        ;

        $return_data = CategoryWithoutPaginationCollection::collection($getAllList);
        return $return_data;
    }

    public function getSubCategoriesListsWithoutPagination($category_id){
        $getAllList = \App\ServicesCategory::where('services_categories.parent_id', $category_id)
            ->leftJoin('images', function($join)
            {
                $join->on('services_categories.id', '=', 'images.imageable_id');
                $join->where('images.imageable_type', '=', 'App\ServicesCategory');
            })
            ->join('categories_partners', 'services_categories.id', '=', 'categories_partners.category_id')
            ->select('services_categories.*', 'images.image_name',DB::raw('count(categories_partners.partner_id) as partner_count'),'categories_partners.partner_categories_fee', 'categories_partners.partner_categories_currency')
            ->groupBy('categories_partners.category_id')
            ->orderBy('services_categories.order')
            ->get();
        $return_data = CategoryCollection::collection($getAllList);
        return $return_data;
    }

    //new sub categories lists
    public function getAllSubCategories($category_id, $page = 0, $limit = 10){
        $getAllList = \App\ServicesCategory::where('services_categories.parent_id', $category_id)
            ->leftJoin('images', function($join)
            {
                $join->on('services_categories.id', '=', 'images.imageable_id');
                $join->where('images.imageable_type', '=', 'App\ServicesCategory');
            })
            ->select('services_categories.*', 'images.image_name')
            ->orderBy('services_categories.order')
            ->limit($limit)->offset(($page - 1) * $limit)
            ->get();
        $return_data = SubCategoryCollection::collection($getAllList);
        return $return_data;
    }


    public function getTotalSubCategories($category_id){
        $getData = \App\ServicesCategory::where('services_categories.parent_id', $category_id)
            ->count();
        return $getData;
    }

    public function subCatWisePartnerLists($partner_id, $category_id, $page = 0, $limit = 10){
        $getAllList = \App\CategoryPartners::join('services_categories', 'categories_partners.category_id', '=', 'services_categories.id')
            ->join('service_partner_info', 'categories_partners.partner_id', '=', 'service_partner_info.id')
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
            ->leftJoin('partners_meta', function($join)
            {
                $join->on('partners_meta.partner_id', '=', 'categories_partners.partner_id');
                $join->where('partners_meta.meta_key', '=', 'short_note');
            })
            ->where('service_partner_info.partner_status', '=', 'active')
            ->whereNull('service_partner_info.deleted_at')
            ->limit($limit)->offset(($page - 1) * $limit)
            ->select('categories_partners.*', 'services_categories.category_name', 'services_categories.enable_end_location',
                'category_images.image_name as category_image', 'service_partner_info.partner_name',
                'service_partner_info.partner_address', 'partner_images.image_name as partner_image',
                'partners_meta.meta_value as short_note', 'service_partner_info.partner_user_id'
            )
            ->orderBy('services_categories.order')
            ->where('categories_partners.category_id', '=', $category_id)
            ->whereNull('services_categories.deleted_at')
        ;
        if($partner_id){
            $getAllList =  $getAllList->whereNotIn('categories_partners.partner_id', [$partner_id]);
        }
        $getAllList = $getAllList->get();
        $return_arr = TasksPartnerModifyCollection::collection($getAllList);
        return $return_arr;
    }

    //partner wise subcategory lists
    public function partnerWiseSubCategoryLists($partner_id, $page = 0, $limit = 10){
        $getAllList = \App\CategoryPartners::join('services_categories', 'categories_partners.category_id', '=', 'services_categories.id')
            ->where('categories_partners.partner_id', '=', $partner_id)
            ->whereNull('services_categories.deleted_at')
            ->limit($limit)->offset(($page - 1) * $limit)
            ->get()
        ;
//print_r($getAllList); die();
        $return_arr = PartnerTasksCollection::collection($getAllList);
        return $return_arr;
    }


    private function _formatArrayData($getAllList){
        $data_arr = [];
        foreach ($getAllList as $key => $list){
            $data_arr['partners'][$list['partner_id']] = [
                'type'=>'partners',
                'id' => strval($list['partner_id']),
                'data' => [
                    'images' => $list['partner_image'] ? url('/service_images/partner_images').'/' . $list['partner_image'] : '',
                    'name' => $list['partner_name'],
                    'price' => strval($list['partner_categories_fee']),
                    'currency' => $list['partner_categories_currency'],
                ]
            ];
            $data_arr['sub_categories'][$list['category_id']]= [
                'type'=>'sub_categories',
                'id' => strval($list['category_id']),
                'data' => [
                    'images' => $list['category_image'] ? url('/service_images/category_images').'/' . $list['partner_image'] : '',
                    'total_partners' => sizeof($getAllList),
                ]
            ];
        }
        return $data_arr;
    }

    public function popularCategories($limit){

        $tasks = \App\ServiceOrderItem::whereNull('service_order_items.service_items_id')->where('service_order_items.orders_category_partner_id','!=',0)
            ->join('services_categories','service_order_items.orders_items_category_id','=','services_categories.id')
            ->leftJoin('categories_partners','service_order_items.orders_items_category_id','=','categories_partners.category_id')
            ->leftJoin('images as category_images', function($join)
            {
                $join->on('service_order_items.orders_items_category_id', '=', 'category_images.imageable_id');
                $join->where('category_images.imageable_type', '=', 'App\ServicesCategory');
            })
            ->select(DB::raw('count(orders_items_category_id) as category_count'),DB::raw('count( DISTINCT(categories_partners.partner_id)) as partner_count'),'services_categories.*','category_images.image_name as category_image')
            ->whereNull('services_categories.deleted_at')
            ->groupBy('orders_items_category_id')
            ->orderBy('category_count','desc')
            //->take($limit)->get();
            ->get();

        $tasks_list = PopularTaskCollection::collection($tasks);
        return $tasks_list;
    }

    //Search partner wise subcategory lists
    public function searchPartnerWiseSubCategoryLists($partner_id, $page = 0, $limit = 10){
        $getAllList = \App\CategoryPartners::where('categories_partners.partner_id', '=', $partner_id)
            ->leftJoin('services_categories','categories_partners.category_id','=','services_categories.id')
            ->leftJoin('images as category_images', function($join)
            {
                $join->on('services_categories.id', '=', 'category_images.imageable_id');
                $join->where('category_images.imageable_type', '=', 'App\ServicesCategory');
            })
            ->leftJoin('service_partner_info', 'categories_partners.partner_id', '=', 'service_partner_info.id')
            ->select('services_categories.*', 'category_images.image_name','categories_partners.partner_categories_fee', 'categories_partners.partner_categories_currency')
            ->where('services_categories.status','=','active')
            ->whereNull('services_categories.deleted_at')
            ->where('service_partner_info.partner_status', 'active')
            ->limit($limit)->offset(($page - 1) * $limit)
            ->get();

        $return_arr = SearchPartnerTasksCollection::collection($getAllList);
        return $return_arr;
    }

    public function searchTotalPartnerWiseSubCategoryLists($partner_id){
        $getData = \App\CategoryPartners::leftJoin('services_categories','categories_partners.category_id','=','services_categories.id')
            ->where('categories_partners.partner_id', '=', $partner_id)
            ->leftJoin('service_partner_info', 'categories_partners.partner_id', '=', 'service_partner_info.id')
            ->where('service_partner_info.partner_status', 'active')
            ->whereNull('services_categories.deleted_at')
            ->count();
        return $getData;
    }


    //Search partner wise subcategory lists
    public function partnerProfileSubCategoryLists($partner_id, $page = 0, $limit = 10){
        $getAllList = \App\CategoryPartners::where('categories_partners.partner_id', '=', $partner_id)
            ->leftJoin('services_categories','categories_partners.category_id','=','services_categories.id')
            ->leftJoin('images as category_images', function($join)
            {
                $join->on('services_categories.id', '=', 'category_images.imageable_id');
                $join->where('category_images.imageable_type', '=', 'App\ServicesCategory');
            })
            ->leftJoin('service_partner_info', 'categories_partners.partner_id', '=', 'service_partner_info.id')
            ->select('services_categories.*', 'category_images.image_name',
                'categories_partners.partner_categories_fee', 'categories_partners.partner_categories_currency',
                'categories_partners.license_image')
            ->where('services_categories.status','=','active')
            ->orderBy('categories_partners.created_at', 'desc')
//            ->where('service_partner_info.partner_status', 'active')
            ->limit($limit)->offset(($page - 1) * $limit)
            ->get();

        $return_arr = SearchPartnerTasksCollection::collection($getAllList);
        return $return_arr;
    }

    public function partnerProfileTotalSubCategoryLists($partner_id){
        $getData = \App\CategoryPartners::where('categories_partners.partner_id', '=', $partner_id)
            ->count();
        return $getData;
    }

    //count tagged sub category partner wise
    public function countSubcategory($partner_id){
        $getData = \App\CategoryPartners::where('partner_id', $partner_id)->count();
        return $getData;
    }


    public function subCatWisePartnerListsFilterByPrice($partner_id, $category_id, $page = 0, $limit = 10){
        $getAllList = \App\CategoryPartners::join('services_categories', 'categories_partners.category_id', '=', 'services_categories.id')
            ->join('service_partner_info', 'categories_partners.partner_id', '=', 'service_partner_info.id')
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
            ->leftJoin('partners_meta', function($join)
            {
                $join->on('partners_meta.partner_id', '=', 'categories_partners.partner_id');
                $join->where('partners_meta.meta_key', '=', 'short_note');
            })
            ->where('service_partner_info.partner_status', '=', 'active')
            ->whereNull('service_partner_info.deleted_at')
            ->limit($limit)->offset(($page - 1) * $limit)
            ->select('categories_partners.*', 'services_categories.category_name',
                'category_images.image_name as category_image', 'service_partner_info.partner_name',
                'service_partner_info.partner_address', 'partner_images.image_name as partner_image',
                'partners_meta.meta_value as short_note', 'service_partner_info.partner_user_id'
            )
            ->orderBy('categories_partners.partner_categories_fee')
            ->where('categories_partners.category_id', '=', $category_id)
            ->whereNull('services_categories.deleted_at')
        ;
        if($partner_id){
            $getAllList =  $getAllList->whereNotIn('categories_partners.partner_id', [$partner_id]);
        }
        $getAllList = $getAllList->get();
//        print_r($getAllList); die();
        $return_arr = TasksPartnerModifyCollection::collection($getAllList);
        return $return_arr;
    }


    public function subCatWisePartnerListsFilterByRating($partner_id, $category_id, $page = 0, $limit = 10){
        $getAllList =
            \App\CategoryPartners::join('services_categories', 'categories_partners.category_id', '=', 'services_categories.id')
                ->join('service_partner_info', 'categories_partners.partner_id', '=', 'service_partner_info.id')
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
            ->leftJoin('partners_meta as rating', function($join)
            {
                $join->on('rating.partner_id', '=', 'categories_partners.partner_id');
                $join->where('rating.meta_key', '=', 'rating');
            })
            ->leftJoin('partners_meta', function($join)
            {
                $join->on('partners_meta.partner_id', '=', 'categories_partners.partner_id');
                $join->where('partners_meta.meta_key', '=', 'short_note');
            })
            ->where('service_partner_info.partner_status', '=', 'active')
            ->whereNull('service_partner_info.deleted_at')
            ->limit($limit)->offset(($page - 1) * $limit)
            ->select('categories_partners.*', 'services_categories.category_name',
                'category_images.image_name as category_image', 'service_partner_info.partner_name',
                'service_partner_info.partner_address', 'partner_images.image_name as partner_image',
                'partners_meta.meta_value as short_note', 'service_partner_info.partner_user_id'
            )
            ->where('categories_partners.category_id', '=', $category_id)
                ->whereNull('services_categories.deleted_at')
                ->groupBy('service_partner_info.id')
                ->orderBy('rating.meta_value', 'desc')
        ;
        if($partner_id){
            $getAllList =  $getAllList->whereNotIn('categories_partners.partner_id', [$partner_id]);
        }
        $getAllList = $getAllList->get();
//        print_r($getAllList); die();
        $return_arr = TasksPartnerModifyCollection::collection($getAllList);
        return $return_arr;
    }


    public function subCatWisePartnerListsFilterByPopularity($partner_id, $category_id, $page = 0, $limit = 10){
        $getAllList =
            \App\CategoryPartners::join('services_categories', 'categories_partners.category_id', '=', 'services_categories.id')
                ->join('service_partner_info', 'categories_partners.partner_id', '=', 'service_partner_info.id')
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
                ->leftJoin('partners_meta as popularity', function($join)
                {
                    $join->on('popularity.partner_id', '=', 'categories_partners.partner_id');
                    $join->where('popularity.meta_key', '=', 'popularity');
                })
                ->leftJoin('partners_meta', function($join)
                {
                    $join->on('partners_meta.partner_id', '=', 'categories_partners.partner_id');
                    $join->where('partners_meta.meta_key', '=', 'short_note');
                })
                ->where('service_partner_info.partner_status', '=', 'active')
                ->whereNull('service_partner_info.deleted_at')
                ->limit($limit)->offset(($page - 1) * $limit)
                ->select('categories_partners.*', 'services_categories.category_name',
                    'category_images.image_name as category_image', 'service_partner_info.partner_name',
                    'service_partner_info.partner_address', 'partner_images.image_name as partner_image',
                    'partners_meta.meta_value as short_note', 'service_partner_info.partner_user_id'
                )
                ->where('categories_partners.category_id', '=', $category_id)
                ->whereNull('services_categories.deleted_at')
                ->groupBy('service_partner_info.id')
                ->orderBy('popularity.meta_value', 'desc')
        ;
        if($partner_id){
            $getAllList =  $getAllList->whereNotIn('categories_partners.partner_id', [$partner_id]);
        }
        $getAllList = $getAllList->get();
        $return_arr = TasksPartnerModifyCollection::collection($getAllList);
        return $return_arr;
    }

    public function getSubCatDetailByPartner($partner_id, $category_id){
        $getData = \App\CategoryPartners::join('services_categories', 'categories_partners.category_id', '=', 'services_categories.id')
            ->where('categories_partners.category_id',$category_id)
            ->where('categories_partners.partner_id',$partner_id)
            ->select('categories_partners.*', 'services_categories.license', 'services_categories.category_name')
            ->get()
            ;
        $return_arr = TasksDetailsPartnerWiseCollection::collection($getData);
        return $return_arr;
    }
}

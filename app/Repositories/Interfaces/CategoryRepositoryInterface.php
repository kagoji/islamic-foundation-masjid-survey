<?php

namespace App\Repositories\Interfaces;


interface CategoryRepositoryInterface
{
    public function getAllCategories();
    public function getCategories($page, $limit);
    public function getCategoriesListsWithoutPagination();
    public function getTotalCategories();
    public function getSubCategories($category_id, $page, $limit);
    public function getSubCategoriesListsWithoutPagination($category_id);
    public function getTotalSubCategories($category_id);
    public function subCatWisePartnerLists($partner_id, $category_id, $page, $limit);
    public function subCatWisePartnerListsFilterByPrice($partner_id, $category_id, $page, $limit);
    public function subCatWisePartnerListsFilterByRating($partner_id, $category_id, $page, $limit);
    public function subCatWisePartnerListsFilterByPopularity($partner_id, $category_id, $page, $limit);
    public function partnerWiseSubCategoryLists($partner_id, $page, $limit);
    public function searchPartnerWiseSubCategoryLists($partner_id, $page, $limit);
    public function partnerProfileSubCategoryLists($partner_id, $page, $limit);
    public function searchTotalPartnerWiseSubCategoryLists($partner_id);
    public function partnerProfileTotalSubCategoryLists($partner_id);
    public function popularCategories($limit);
    public function countSubcategory($partner_id);
    public function getSubCatDetailByPartner($partner_id, $category_id);

}

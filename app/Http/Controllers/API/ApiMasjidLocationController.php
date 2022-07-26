<?php

namespace App\Http\Controllers\API;

use App\Model\Upazila;
use App\Model\District;
use App\Model\Division;
use App\Traits\APIResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\UpazilaListCollection;
use App\Http\Resources\LocationListCollection;
use App\Http\Resources\DistrictListListCollection;
use App\Http\Resources\UnionListCollection;
use App\Model\Union;

class ApiMasjidLocationController extends Controller
{
    use  APIResponse;
    /**
     * Class constructor.
     * get current route name for page title
     *
     * @param Request $request ;
     */
    public function __construct(Request $request)
    {
        //dd($request);
        $this->page_title = $request->route()->getName();
        $description = $request->route()->getAction();
        $this->page_desc = isset($description['desc']) ? $description['desc'] : $this->page_title;
        \App\System::AccessLogWrite();

    }

    /**
     * All Division List 
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function allDivisionList(Request $request)
    {
        $now = date('Y-m-d H:i:s');
        $division_collection = LocationListCollection::collection(Division::get());
        \App\System::APILogWrite(\Request::all(),$this->successResponse($division_collection,'Division List data',200,$now));
        return $this->successResponse($division_collection,'Division List data successfully',200,$now);
    }

    /**
     * All District List 
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function allDistrcitList(Request $request,$division_id)
    {
        $now = date('Y-m-d H:i:s');
        $district_collection = DistrictListListCollection::collection(District::where('division_id',$division_id)->orderBy('district_code','asc')->get());
        \App\System::APILogWrite(\Request::all(),$this->successResponse($district_collection,'District List data',200,$now));
        return $this->successResponse($district_collection,'District List data successfully',200,$now);
    }

    /**
     * All Upazila List 
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function allUpazilaList(Request $request,$district_id)
    {
        $now = date('Y-m-d H:i:s');
        $upazila_collection = UpazilaListCollection::collection(Upazila::where('district_id',$district_id)->orderBy('upazila_code','asc')->get());
        \App\System::APILogWrite(\Request::all(),$this->successResponse($upazila_collection,'Upazila List data',200,$now));
        return $this->successResponse($upazila_collection,'Upazila List data successfully',200,$now);
    }

    /**
     * All Union List 
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function allUnionList(Request $request,$upazila_id)
    {
        $now = date('Y-m-d H:i:s');
        $union_collection = UnionListCollection::collection(Union::where('upazilla_id',$upazila_id)->orderBy('unions_code','asc')->get());
        \App\System::APILogWrite(\Request::all(),$this->successResponse($union_collection,'Union List data',200,$now));
        return $this->successResponse($union_collection,'Union List data successfully',200,$now);
    }


}

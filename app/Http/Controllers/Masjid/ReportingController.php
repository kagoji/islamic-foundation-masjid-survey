<?php

namespace App\Http\Controllers\Masjid;

use App\Http\Controllers\Controller;
use App\Model\MasjidProfile;
use App\Traits\HasRoleAndPermission;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MasjidExport;

class ReportingController extends Controller
{
    use HasRoleAndPermission;

    /**
     * Class constructor.
     * get current route name for page title
     *
     * @param Request $request ;
     */
    public function __construct(Request $request)
    {
        $this->page_title = $request->route()->getName();
        $description = \Request::route()->getAction();
        $this->page_desc = isset($description['desc']) ? $description['desc'] : $this->page_title;
        \App\System::AccessLogWrite();
    }

    /**
     * Masjid Excel Download
     * @return
     */
    public function masjidRegistrationListExcelExport()
    {   $getPrefix= Request()->route()->getPrefix();
        $prefix = !empty($getPrefix)? $getPrefix:\Auth::check()?\Auth::user()->user_type:'';

        $all_masjid_list = MasjidProfile::whereNotNull('profile_created_by')->where('masjid_status', 1)->orderBy('updated_at', 'DESC')->get();
        $filename = 'masjid-list-'.time();
        return Excel::download(new MasjidExport($all_masjid_list), $filename.'.xlsx');

    }
}

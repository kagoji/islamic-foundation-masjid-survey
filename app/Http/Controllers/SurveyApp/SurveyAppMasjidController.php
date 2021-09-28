<?php

namespace App\Http\Controllers\SurveyApp;

use App\Model\Division;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Traits\HasRoleAndPermission;

class SurveyAppMasjidController extends Controller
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
     * App Majisjid Registration Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function AppMasjidRegistrationPage()
    {
        $getPrefix= Request()->route()->getPrefix();

        $data['all_divisions'] = Division::all();

        $data['prefix'] = $getPrefix;
        $data['page_title'] = $this->page_title;
        return view('survey-app.pages.masjid-reg', $data);
    }
}

<?php

namespace App\Http\Controllers;

use App\Traits\APIResponse;
use App\Traits\HasRoleAndPermission;
use Illuminate\Http\Request;

class PromotionPlanController extends Controller
{
    //
    use HasRoleAndPermission;

    public function __construct(Request $request)
    {
        $this->page_title = 'Promotion Plan';
        $description = \Request::route()->getAction();
        $this->page_desc = isset($description['desc']) ? $description['desc'] : $this->page_title;
        \App\System::AccessLogWrite();
    }

    public function index(){
        $data['page_title'] = $this->page_title;
        $data['promotion_plans']= \App\PromotionPlan::get();
        return view('promotion-plan.index', $data);
    }

    //add plan
    public function add(){
        $data['page_title'] = $this->page_title;
        return view('promotion-plan.add');
    }

    //store
    public function store(Request $request){
        $data['page_title'] = $this->page_title;
        try {
            $rule = [
                'title' => 'Required',
                'price' => 'Required|regex:/^\d+(\.\d{1,2})?$/',
                'days' => 'Required|min:0|max:30',
//                'partner_categories_currency.*' => 'Required'
            ];

            $v = \Validator::make(\Request::all(), $rule);
            if ($v->fails()) {
                return redirect()->back()->with('errormessage',"Something is wrong!");
            }
            $data = $request->all();
            $savePromotionPlan = new \App\PromotionPlan();
            $savePromotionPlan->title = $data['title'];
            $savePromotionPlan->days = $data['days'];
            $savePromotionPlan->price = $data['price'];
            $savePromotionPlan->save($data);
//            $data['promotion_plans']= \App\PromotionPlan::get();
//            return view('promotion-plan.index', $data);
            return \Redirect::to(Request()->route()->getPrefix().'/promotion-plan');
        } catch(\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage',"Something is wrong!");
        }
    }

    //
    public function edit($promotion_plan_id){
        $data['page_title'] = $this->page_title;
        try {
            $data['promotion_plan']= \App\PromotionPlan::where('id', $promotion_plan_id)->first();
            return view('promotion-plan.edit', $data);
        } catch(\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage',"Something is wrong!");
        }
    }

    //update
    public function update(Request $request){
        $data['page_title'] = $this->page_title;
        try {
            $rule = [
                'title' => 'Required',
                'price' => 'Required|regex:/^\d+(\.\d{1,2})?$/',
                'days' => 'Required|min:0|max:30',
//                'partner_categories_currency.*' => 'Required'
            ];

            $v = \Validator::make(\Request::all(), $rule);
            if ($v->fails()) {
                return redirect()->back()->with('errormessage',"Something is wrong!");
            }
            $data = $request->all();
            $savePromotionPlan = \App\PromotionPlan::find($data['promotion_plan_id']);
            $savePromotionPlan->title = $data['title'];
            $savePromotionPlan->days = $data['days'];
            $savePromotionPlan->price = $data['price'];
            $savePromotionPlan->save($data);
//            $data['promotion_plans']= \App\PromotionPlan::get();
//            return view('promotion-plan.index', $data);
            return \Redirect::to(Request()->route()->getPrefix().'/promotion-plan');
        } catch(\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage',"Something is wrong!");
        }
    }

}

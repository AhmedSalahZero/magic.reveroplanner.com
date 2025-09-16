<?php

namespace App\Http\Controllers;
use App\Sensitivity;
use App\ProjectLand;
use App\Redirects\SalesPlansRedirects;
use Session;
use Illuminate\Http\Request;

class SensitivityController extends Controller
{
    public function form(ProjectLand $projectLand)
    {
        $plan =$projectLand->sensitivity;
        $sales_forms = (new SalesPlansRedirects)->salesForms($projectLand);
        $construction_plan = $projectLand->constructionLandplans()->where('type','construction_plan')->first();
        $construction_plan = isset($construction_plan) ? $construction_plan->cost_per_unit : 0;
        $land_scape_plan = $projectLand->constructionLandplans()->where('type','land_scape_plan')->first();
        $land_scape_plan = isset($land_scape_plan) ? $land_scape_plan->cost_per_unit : 0;
        return view('admin.sensitivity',compact('projectLand','plan','sales_forms','construction_plan','land_scape_plan'));
    }

    public function formStore(Request $request,ProjectLand $projectLand)
    {
        $sensitivity = $projectLand->sensitivity;

        if ($sensitivity) {
            $sensitivity->update($request->all());
            Session::flash('success','Updated Successfully');
        }else{
           $sensitivity = Sensitivity::create($request->all());
           Session::flash('success','Created Successfully');
        }
        return redirect()->route('dashboard.form',$projectLand);

    }
}

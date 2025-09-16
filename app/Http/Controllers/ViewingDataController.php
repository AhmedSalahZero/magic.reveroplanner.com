<?php

namespace App\Http\Controllers;
use App\ProjectLand;
use App\Redirects\SalesPlansRedirects;
use App\SharingLinkVisitor;
use App\Traits\ProjectTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class ViewingDataController extends Controller
{
    use ProjectTrait;

    public function viewProject(Request $request ,$slug)
    {
        $project = $this->project($slug);

        $user_ip = $request->ip() ;

        $found_user = SharingLinkVisitor::where('link_code',$slug)->where('ip',$user_ip)->first();
        if ($found_user === null) {
            SharingLinkVisitor::create(['link_code'=>$slug,'ip'=>$user_ip]);
        }
        $saleable_areas = (new SalesPlansRedirects)->salesForms($project);

        return view('admin.viewing.project_info',compact('project','saleable_areas','slug'));
    }

    public function viewConstructionLandScape($slug,$type)
    {
        $project = $this->project($slug);
        $saleable_areas = (new SalesPlansRedirects)->salesForms($project);
        $years =  $years = (new ConstructionLandScapePlanController)->years($project);
        $plan =$project->constructionLandplans()->where('type',$type)->first();
        $annual_rate = Arr::pluck($plan->saleableAreasAnnualRateGet($type),'rate','year');
        return view('admin.viewing.construction_landScape',compact('project','plan','saleable_areas','years','type','annual_rate','slug'));
    }
    public function viewExpensesPlan($slug)
    {
        $project = $this->project($slug);
        $expense = $project->expensesPlan;

        $saleable_areas = (new SalesPlansRedirects)->salesForms($project);
        return view('admin.viewing.expenses_plan',compact('project','saleable_areas','expense','slug'));
    }


    public function viewSaleableAreas($slug,$type)
    {
        $project = $this->project($slug);
        $saleableArea =   $project->plans()->where('type',$type)->first();
        $annual_rate = Arr::pluck($saleableArea->saleableAreasAnnualRateGet($type),'rate','year');
        $years = (new ProjectSaleableAreaController)->years($project);


        $saleable_areas = (new SalesPlansRedirects)->salesForms($project);


        return view('admin.viewing.saleableArea',compact('project','saleable_areas','type','saleableArea','years' ,'annual_rate','slug'));
    }
}

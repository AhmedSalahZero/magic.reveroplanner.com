<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;
use App\ProjectLand;
use App\Providers\RouteServiceProvider;
use App\Redirects\SalesPlansRedirects;
use Auth;


class MainController extends Controller
{
    public function index()
    {
        $projectlands = Auth::user()->projects;
        return view('admin.project_first_page',compact('projectlands'));
    }
    public function mainProjectPage(ProjectLand $projectLand)
    {
        $sales_forms = (new SalesPlansRedirects)->salesForms($projectLand);

        return view('admin.project_main_page',compact('projectLand','sales_forms'));
    }
    public function privacyPolicy()
    {
        return view('admin.privacy_policy');
    }
    public function privacyPolicySubmit(Request $request)
    {
        $user = Auth::user();
        isset($request->acceptance_of_privacy_policy) && $request->acceptance_of_privacy_policy == 1 ? $user->acceptance_of_privacy_policy = 1 : $user->acceptance_of_privacy_policy = 0 ;
        $user->save();
        return redirect(RouteServiceProvider::HOME);
    }
}

<?php

namespace App\Http\Controllers;

use App\ProjectLand;
use App\Sharing;
use Illuminate\Http\Request;

class SharingController extends Controller
{
    public function index(ProjectLand $projectLand)
    {
        $projectLand = $projectLand->load(['sharingLinks'=>function($query){
            $query->orderBy('closed');
        }]);

        return view('admin.sharing',compact('projectLand'));
    }
    public function newLink(Request $request, ProjectLand $projectLand)
    {
        // $request['slug'] = \Str::slug($request->name, '-');
        // $request['link_code'] = uniqid(rand());
        $request['project_land_id'] = $projectLand->id;
        Sharing::create($request->all());
        return redirect()->back();
    }
    public function changeStatus(ProjectLand $projectLand,Sharing $sharing)
    {
        $sharing->closed = $sharing->closed == 0 ? 1 : 0;
        $sharing->save();
        return redirect()->back();
    }
}

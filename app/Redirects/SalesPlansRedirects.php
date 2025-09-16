<?php
    namespace App\Redirects;

    class SalesPlansRedirects
    {
        public function redirectFun($projectLand)
        {

            $type = null;

            if ($projectLand->residential !== null && $projectLand->residential != 0) {
                $type = 'residential';
            }elseif ($projectLand->commercial !== null && $projectLand->commercial != 0) {
                $type = 'commercial';
            }elseif ($projectLand->administrative !== null && $projectLand->administrative != 0) {
                $type = 'administrative';
            }elseif ($projectLand->medical !== null && $projectLand->medical != 0) {
                $type = 'medical';
            }
            if($type != null){
                $route = redirect()->route('projectSaleableArea.form',['projectLand'=>$projectLand,'type'=>$type]);
            }else{
                $route = redirect()->route('ConstructionLandScapePlan.form',['projectLand'=>$projectLand,'type'=>'construction_plan']);
            }
            return  $route ;
        }
        public function salesForms($projectLand)
        {
            $sales_forms=[];

            if ($projectLand->residential != null && $projectLand->residential != 0) {
                array_push($sales_forms,'residential');
            }
            if ($projectLand->commercial != null && $projectLand->commercial != 0) {
                array_push($sales_forms,'commercial');
            }
            if ($projectLand->administrative != null && $projectLand->administrative != 0) {
                array_push($sales_forms,'administrative');
            }
            if ($projectLand->medical != null && $projectLand->medical != 0) {
                array_push($sales_forms,'medical');
            }
            return $sales_forms;
        }

        public function steps($projectLand,$step)
        {
            $forms=[];
            $forms[] =  ['route' => 'edit', 'name' => "Project Info"];
            if ($projectLand->residential !== null && $projectLand->residential != 0) {
                $forms[] =  ['route' => 'residential', 'name' => 'Residential Saleable Plan'];
            }
            if ($projectLand->commercial !== null && $projectLand->commercial != 0 ) {
                $forms[] =  ['route' => 'commercial', 'name' => 'Commercial Saleable Plan' ];
            }
            if ($projectLand->administrative !== null && $projectLand->administrative != 0 ) {
                $forms[] =  ['route' => 'administrative', 'name' =>'Administrative Saleable Plan'];
            }
            if ($projectLand->medical !== null && $projectLand->medical != 0) {
                $forms[] =  ['route' => 'medical', 'name' => 'Medical Saleable Plan'];
            }

            $forms[] =  ['route' => 'construction_plan', 'name' => 'Construction Plan'];
            $forms[] =  ['route' => 'land_scape_plan', 'name' => 'Landscape'];
            $forms[] =  ['route' => 'ExpensesPlan', 'name' => 'Expenses Plan'];

            $number = @count($forms);
            $step_index = array_search($step,array_column($forms,'route'));

            $data =[
                'count' => $number,
                'place_num' =>$step_index+1,
                'route_name' =>$forms[$step_index]['name'],
            ];

            return $data;

        }

    }


?>

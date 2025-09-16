@extends('layouts.app')

@section('content')

    <div class="col-10 offset-1">
        <Div class="ProjectList">
            <Div class="ProjectList">
                <h1 class="d-flex align-items-center steps-span">
                    <span class="p-2"><a href="{{ url()->previous() }}" style="color: white">< {{__("Back")}}</a></span>
                    <span class="p-2">{{ __('Study Main Page') }}</span>

                    {{-- <button  class="ml-auto btn btn-rev"   data-toggle="modal"
                        data-target="#shareModal{{ $projectLand->id }}"><i class="fas fa-share"></i></button> --}}
                </h1>
                <h1 class="bread-crumbs">
                    {{ __('REVERO') }} > {{ $projectLand->name }} > {{ __('Project Main Page') }}
                </h1>
                <?php $project_complete = 0; ?>

                @if ($projectLand->start_date == null || $projectLand->duration == null || $projectLand->selling_start_date == null || $projectLand->country_id == null || $projectLand->land_area == null || $projectLand->land_cost == null || $projectLand->down_payment == null || ($projectLand->balance_rate > 0 ? $projectLand->installment_count == null || $projectLand->balance_rate_interval == null : '') || ($projectLand->residential == null && $projectLand->commercial == null && $projectLand->administrative == null && $projectLand->medical == null))
                    <?php $project_complete = 0; ?>
                @else
                    <?php $project_complete = 1; ?>
                @endif

                <a href="{{ route('projectLand.edit', [$projectLand->id]) }}">
                    <div class="projectItem">
                        {{ __('Project Info') }} {{ $project_complete == 0 ? ' - ' . __('Incomplete') : '' }}
                    </div>
                </a>
                <?php $all_sales_complete = 0; ?>
                @foreach ($sales_forms as $sales)
                    <?php
                    $plan = $projectLand
                    ->plans()
                    ->where('type', $sales)
                    ->first();
                    $annual_rate = isset($plan) ? $plan->saleableAreasAnnualRateGet($sales)->sum('rate') : null;
                    $sales_complete = !isset($plan) || (isset($plan) && ($plan->selling_price == null || $annual_rate ==
                    null || $annual_rate != 100 || $plan->down_payment == null
                    || ($plan->installment_collection_rate > 0 ?
                    $plan->installment_collection_count == null || $plan->installment_collection_interval == null : '')
                    || ($plan->annual_collection_rate > 0 ? $plan->annual_collection_count == null  : '') )) ?
                    0 : 1;
                    ?>
                    <a @if ($project_complete == 0) data-toggle="modal" data-target="#exampleModal"  @else href="{{ route('projectSaleableArea.form', ['projectLand' => $projectLand, 'type' => $sales]) }}" @endif>
                        <div class="projectItem {{ $project_complete == 0 ? 'disabled-class' : '' }} ">
                            {{ __(ucwords($sales) . ' Saleable Plan') }}
                            {{ $sales_complete == 0 ? ' - ' . __('Incomplete') : '' }}
                        </div>
                    </a>
                    <?php $all_sales_complete = $all_sales_complete || $sales_complete; ?>
                @endforeach
                <?php
                $constructionLandPlan = $projectLand
                ->constructionLandplans()
                ->where('type', 'construction_plan')
                ->first();
                $annual_rate = isset($constructionLandPlan) ?
                $constructionLandPlan->saleableAreasAnnualRateGet('construction_plan')->sum('rate') : null;
                $constructionLandPlan_complete = !isset($constructionLandPlan) || (isset($constructionLandPlan) &&
                ($constructionLandPlan->builtup_area == null || $annual_rate == null || $annual_rate != 100 ||
                $constructionLandPlan->start_date == null || $constructionLandPlan->cost_per_unit == null ||
                $constructionLandPlan->down_payment == null)) ? 0 : 1;
                ?>
                <a @if ($project_complete == 0 || $all_sales_complete == 0) data-toggle="modal" data-target="#exampleModal"  @else href="{{ route('ConstructionLandScapePlan.form', ['projectLand' => $projectLand, 'type' => 'construction_plan']) }}" @endif>
                    <div
                        class="projectItem {{ $project_complete == 0 || $all_sales_complete == 0 ? 'disabled-class' : '' }}">
                        {{ __('Construction Plan') }}
                        {{ $constructionLandPlan_complete == 0 ? ' - ' . __('Incomplete') : '' }}
                    </div>
                </a>
                <a @if ($project_complete == 0 || $all_sales_complete == 0 || $constructionLandPlan_complete == 0) data-toggle="modal" data-target="#exampleModal"  @else href="{{ route('ConstructionLandScapePlan.form', ['projectLand' => $projectLand, 'type' => 'land_scape_plan']) }}" @endif>
                    <div
                        class="projectItem {{ $project_complete == 0 || $all_sales_complete == 0 || $constructionLandPlan_complete == 0 ? 'disabled-class' : '' }}">
                        {{ __('Landscape Plan') }}
                    </div>
                </a>
                <a @if ($project_complete == 0 || $all_sales_complete == 0 || $constructionLandPlan_complete == 0) data-toggle="modal" data-target="#exampleModal"  @else href="{{ route('ExpensesPlan.form', [$projectLand->id]) }}" @endif>
                    <div
                        class="projectItem {{ $project_complete == 0 || $all_sales_complete == 0 || $constructionLandPlan_complete == 0 ? 'disabled-class' : '' }}">
                        {{ __('Expenses Plan') }}
                    </div>
                </a>
                {{-- {{$projectLand->start_date != null && $projectLand->selling_start_date	 != null && $projectLand->duration != null ? route('dashboard.form',[$projectLand->id]): ""}} --}}

                <a @if ($project_complete == 0) data-toggle="modal" data-target="#exampleModal"  @else href="{{ route('dashboard.form', [$projectLand->id]) }}" @endif>
                    <div class="projectItem {{ $project_complete == 0 ? 'disabled-class' : '' }}">
                        {{ __('Project Results') }}
                    </div>
                </a>

                <a @if ($project_complete == 0) data-toggle="modal" data-target="#exampleModal"  @else href="{{ route('sensitivity.form', [$projectLand->id]) }}" @endif>
                    <div class="projectItem  {{ $project_complete == 0 ? 'disabled-class' : '' }}">
                        {{ __('Sensitivity') }}
                    </div>
                </a>
            </Div>


            <div class="modal fade " id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header d-none">
                            <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body modal-text text-center">{{ __('Please fill the incomplete page') }}
                            <div class="clearfix"></div>
                        </div>
                    </div>
                </div>
            </div>
        </Div>
    </div>
    {{-- Share Modal --}}
    <div class="modal fade" id="shareModal{{ $projectLand->id }}" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="col-md-12">
                        <?php $projectLand_slug = $projectLand->slug . '-' . $projectLand->id; ?>
                        <input class="form-control" type="text" value="{{ route('project_info.view', [$projectLand_slug]) }}"
                            id="myInput{{ $projectLand->id }}">
                    </div>
                    <br>
                    <button class="btn btn-rev" onclick="myFunction({{ $projectLand->id }})"
                        onmouseout="outFunc({{ $projectLand->id }})">
                        <span class="tooltiptext"><i class="fas fa-copy" id="myTooltip{{ $projectLand->id }}"> Copy Link</i>
                        </span>
                    </button>
                </div>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->
    <div class="clearfix"></div>
@endsection
@section('script')
    <script>
        function myFunction(project_id) {
            var copyText = document.getElementById("myInput" + project_id);
            copyText.select();
            copyText.setSelectionRange(0, 99999);
            document.execCommand("copy");

            var tooltip = document.getElementById("myTooltip" + project_id);
            tooltip.innerHTML = "";
            tooltip.innerHTML = " Copied";
        }

        function outFunc(project_id) {
            var tooltip = document.getElementById("myTooltip" + project_id);
            tooltip.innerHTML = " Copy Link";
        }

    </script>
@endsection

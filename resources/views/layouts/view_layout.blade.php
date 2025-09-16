@extends('layouts.app')
@section('css')
    <style>
        table {
            overflow: scroll;
            font-size: 13px !important;
        }

        .tr-color {
            color: white;
            background-color: #3B368C;
        }

        .td-style {
            width: 50%;
            background-color: lightgrey;
            font-size: 15px !important;
        }

        .nav-tabs {
            background: #fff0 !important;
            width: 108% !important;
        }

        .nav li {
            width: 45% !important;
            margin: 5px !important;
        }

    </style>
@endsection
@section('header_components')

    @if (request()->is('*/view'))
        <a title="{{ __('Contact With Study Owner') }}" class="logout"
            href="{{ route('ContactProjectOwner', [$slug]) }}">
            <i class="fas fa-envelope"></i>
        </a>
    @endif
@endsection
@section('content')



    <div class="col-13">

        <div class="container">
            <h1 class="d-flex justify-content-between steps-span">
                <span>{{ __('View Data') }}</span>
            </h1>
            <h1 class="bread-crumbs">
                {{ __('REVERO') }} > {{ $project->name }} > {{ __('View Data') }}
            </h1>


            <ul class="nav nav-tabs">

                <?php $views = ['project_info' => ['view' => 'project_info.view'], 'saleableArea' => ['view'
                => 'saleableArea.view'], 'construction_plan' => ['view' => 'constructionLandScape.view'], 'land_scape_plan'
                => ['view' => 'constructionLandScape.view'], 'expenses_plan' => ['view' => 'expenses_plan.view'],
                'project_results' => ['view' => 'project_results.view']]; ?>

                @foreach ($views as $name => $model_name)
                    @if ($name == 'saleableArea')
                        @foreach ($saleable_areas as $saleable_area)
                            <?php
                            $saleable_area_name = ucwords($saleable_area);
                            $plan = $project
                            ->plans()
                            ->where('type', $saleable_area)
                            ->first();
                            ?>
                            @if (isset($plan))
                                <li class="text-center"><a
                                        href="{{ route($model_name['view'], [$slug, $saleable_area]) }}"
                                        class="{{ request()->is('*/' . $saleable_area . '/' . $name . '/view') ? 'active' : '' }}">
                                        {{ __($saleable_area_name . ' Saleable Plan') }}</a>
                                </li>
                            @endif
                        @endforeach
                    @elseif($name == 'project_results' || $name == 'project_info')
                        <li class="text-center"><a href="{{ route($model_name['view'], [$slug]) }}"
                                class="{{ request()->is('*/' . $name . '/view') ? 'active' : '' }}">{{ __(ucwords(str_replace('_', ' ', $name))) }}</a>
                        </li>
                    @else
                        @if ($project->start_date != null && $project->selling_start_date != null)
                            <?php
                            $plan = null;
                            $plan =
                            $model_name['view'] == 'constructionLandScape.view'
                            ? $project
                            ->constructionLandplans()
                            ->where('type', $name)
                            ->first()
                            : $project->expensesPlan;

                            $slugs = $model_name['view'] == 'constructionLandScape.view' ? [$slug, $name] :
                            [$slug];
                            ?>
                            @if (isset($plan))
                                <?php $view_name = $name == 'land_scape_plan' ? 'Landscape Plan' :
                                ucwords(str_replace('_', ' ', $name)); ?>
                                <li class="text-center"><a href="{{ route($model_name['view'], $slugs) }}"
                                        class="{{ request()->is('*/' . $name . '/view') ? 'active' : '' }}">{{ __($view_name) }}</a>
                                </li>
                            @endif
                        @endif
                    @endif
                @endforeach
            </ul>
            <div class="tab-content dash-tap">
                {{-- DASHBOARD tab-pane --}}
                <div id="home" class=" fade in active show tableItem ">
                    @yield('tab_content')
                </div>

                <br>
            </div>

        </div>
    </div>




    <div class="clearfix"></div>

@endsection


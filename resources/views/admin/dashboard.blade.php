@extends('layouts.app')

@section('content')


    <div class="col-10  offset-1 text-center" id="dashboard">
        <h1 class="d-flex justify-content-between steps-span">
            <span>{{ __('Study Results') }}</span>
        </h1>
        <h1 class="bread-crumbs">
            {{ __('REVERO') }} > {{ $projectLand->name }} > {{ __('Project Results') }}
        </h1>
        @if (isset($slug))
            <a href="{{route('project_info.view',[$slug])}}" class="btn btn-rev float-right"  name="submit_button" value="next">{{__('View Data')}}</a>
        @endif
        <Div class="clearfix"></Div>
        <br>
        <div class="container2">
            <ul class="nav nav-tabs">
                <li class=""><a data-toggle="tab" href="#home" class="active">{{ __('Results') }}</a></li>
                <li class=""><a data-toggle="tab" href="#menu1">{{ __('Charts') }}</a></li>
                @auth
                    @if (Auth::user()->id == $projectLand->user_id)
                        <li class=""><a data-toggle="tab" href="#menu2">{{ __('Sensitivity') }}</a></li>
                    @endif
                @endauth
            </ul>
            <div class="tab-content">
                <div id="home" class="tab-pane fade in active show">

                    <Div class="ProjectList">
                        <div class="row2">
                            <div class="dashboard_item">
                                <div class="projectItem">
                                    {{ __('Sales') }}
                                </div>
                                <div class="formItem">
                                    {{ number_format($total_sales['total_sales']) }}
                                </div>

                            </div>

                            <div class="dashboard_item">
                                <div class="projectItem">
                                    {{ __('Average Selling Price For Total Saleable Areas') }}
                                </div>
                                <div class="formItem">
                                    {{ number_format($total_sales['sales_avg']) }}
                                </div>
                            </div>

                            <div class="dashboard_item">
                                <div class="projectItem">
                                    {{ __('Land') }}
                                </div>
                                <div class="formItem">
                                    {{ number_format($total_land) }} | <span>
                                        {{ $total_sales['total_sales'] == 0 ? __("NA") : number_format(($total_land / $total_sales['total_sales']) * 100) }}
                                        %</span>
                                </div>
                            </div>

                            <div class="dashboard_item">
                                <div class="projectItem">
                                    {{ __('Construction Cost') }}
                                </div>
                                <div class="formItem">
                                    {{ number_format($total_constructionAndLandScape['totals']['construction_plan']) }} |
                                    <span>
                                        {{ $total_sales['total_sales'] == 0 ? __("NA") : number_format(($total_constructionAndLandScape['totals']['construction_plan'] / $total_sales['total_sales']) * 100) }}
                                        %</span>
                                </div>
                            </div>

                            <div class="dashboard_item">
                                <div class="projectItem">
                                    {{ __('Landscape Cost') }}
                                </div>
                                <div class="formItem">
                                    {{ number_format(@$total_constructionAndLandScape['totals']['land_scape_plan']) }} |
                                    <span>
                                        {{ $total_sales['total_sales'] == 0 ? __("NA") : number_format((@$total_constructionAndLandScape['totals']['land_scape_plan'] / $total_sales['total_sales']) * 100) }}
                                        %</span>
                                </div>
                            </div>
                            <div class="dashboard_item">
                                <div class="projectItem">
                                    {{ __('Average Construction Cost') }}

                                </div>
                                <div class="formItem">
                                    {{ number_format($total_constructionAndLandScape['total_avg']) }}
                                </div>
                            </div>

                            <div class="dashboard_item">
                                <div class="projectItem">
                                    {{ __('Design & Permissions') }}
                                </div>
                                <div class="formItem">
                                    {{ number_format($design_and_permission_cost) }} | <span>
                                        {{ $total_sales['total_sales'] == 0 ? __("NA") : number_format(($design_and_permission_cost / $total_sales['total_sales']) * 100, 1) }}
                                        %</span>
                                </div>
                            </div>

                            <div class="dashboard_item">
                                <div class="projectItem">
                                    {{ __('Marketing Expenses') }}
                                </div>
                                <div class="formItem">
                                    {{ number_format($total_marketing) }} | <span>
                                        {{ $total_sales['total_sales'] == 0 ? __("NA") : number_format(($total_marketing / $total_sales['total_sales']) * 100, 1) }}
                                        %</span>
                                </div>
                            </div>

                            <div class="dashboard_item">
                                <div class="projectItem">
                                    {{ __('Sales Commissions') }}
                                </div>
                                <div class="formItem">

                                    {{ number_format($total_sales_commission) }} | <span>
                                        {{ $total_sales['total_sales'] == 0 ? __("NA") : number_format(($total_sales_commission / $total_sales['total_sales']) * 100, 1) }}
                                        %</span>
                                </div>
                            </div>

                            <div class="dashboard_item">
                                <div class="projectItem">
                                    {{ __('General Expenses') }}
                                </div>
                                <div class="formItem">
                                    {{ number_format($general_expenses) }} | <span>
                                        {{ $total_sales['total_sales'] == 0 ? __("NA") : number_format(($general_expenses / $total_sales['total_sales']) * 100, 1) }}
                                        %</span>
                                </div>
                            </div>

                            <?php

                            $annual_average_return_on_investment =($capital !=0 && $capital != __("NA")) && ($projectLand->duration !=0) ? ((($profit_after_tax - $capital) /$capital)/$projectLand->duration)*100 : 0;
                            ?>
                            <div class="dashboard_item">
                                <div class="projectItem">
                                    {{ __('Total Project Cost') }}
                                </div>
                                <div class="formItem">
                                    {{ number_format($total_project) }} | <span>
                                        {{ $total_sales['total_sales'] == 0 ? __("NA") : number_format(($total_project / $total_sales['total_sales']) * 100) }}
                                        %</span>
                                </div>
                            </div>

                            <div class="dashboard_item">
                                <div class="projectItem">
                                    {{ __('Average Project Cost') }}
                                </div>
                                <div class="formItem">
                                    {{ $total_areas == 0 ? __("NA") : number_format($total_project / $total_areas) }}
                                </div>
                            </div>


                            <div class="dashboard_item">
                                <div class="projectItem">
                                    {{ __('Corporate Tax') }}
                                </div>
                                <div class="formItem">
                                    {{ number_format($taxes) }} | <span>
                                        {{ $total_sales['total_sales'] == 0 ? __("NA") : number_format(($taxes / $total_sales['total_sales']) * 100) }}
                                        %</span>
                                </div>
                            </div>
                            <div class="dashboard_item">
                                <div class="projectItem">
                                    {{ __('Project Profit After Tax') }}
                                </div>
                                <div class="formItem">
                                    {{ number_format($profit_after_tax) }} | <span>
                                        {{ $total_sales['total_sales'] == 0 ? __("NA") : number_format(($profit_after_tax / $total_sales['total_sales']) * 100) }}
                                        %</span>
                                </div>
                            </div>

                            <div class="dashboard_item">
                                <div class="projectItem">
                                    {{ __('Required Investment') }}
                                </div>
                                <div class="formItem">
                                    {{ $capital != __("NA") ? number_format($capital) : $capital }} | <span>{{($capital_date !== null) ? date('M-Y',strtotime($capital_date)) : '-'}}</span>
                                </div>
                            </div>

                            <div class="dashboard_item">
                                <div class="projectItem">
                                    {{ __('Annual Average Return On Investment %') }}
                                </div>
                                <div class="formItem">
                                    {{ number_format($annual_average_return_on_investment,2) }} %
                                </div>
                            </div>

                            <div class="dashboard_item">
                                <div class="projectItem">
                                    {{ __('Required Investment Return') }} %
                                </div>
                                <div class="formItem">
                                    {{ number_format($projectLand->return_rate, 2) }} %
                                </div>
                            </div>

                            <div class="dashboard_item">
                                <div class="projectItem">
                                    {{ __('IRR') }}
                                </div>
                                <div class="formItem">
                                    {{ is_numeric($irr['irr']) ? number_format(@$irr['irr'],2) : @$irr['irr'] }} %
                                </div>
                            </div>

                            <div class="dashboard_item">
                                <div class="projectItem">
                                    {{ __('Net Present Value') }}
                                </div>
                                <div class="formItem">
                                    {{ number_format($irr['net_present_value']) }}
                                </div>
                            </div>
                        </div>
                    </Div>
                    @auth
                        @if (Auth::user()->id == $projectLand->user_id)
                            <a href="{{ route('main.project.page', [$projectLand->id]) }}"
                                class="btn btn-rev float-right main-page-button">{{ __('Go To Main Page') }}</a>
                        @endif
                    @endauth

                </div>
                <div id="menu1" class="tab-pane fade">
                    <!-- HTML -->
                    <Div class="ProjectList">
                        <h1>{{ __('Sales Breakdown') }}</h1>
                        <div class="chartBackGround">
                            <div id="chartdiv1"></div>
                        </div>
                    </Div>
                    <!-- HTML -->
                    <Div class="ProjectList">
                        <h1>{{ __('Accumulated Cash Flow - First 36 Months') }}</h1>
                        <div class="chartBackGround">
                            <div id="chartdiv"></div>
                        </div>
                    </Div>
                    <a href="{{ route('main.project.page', [$projectLand->id]) }}"
                        class="btn btn-rev float-right main-page-button">{{ __('Go To Main Page') }}</a>

                </div>
                @auth
                    @if (Auth::user()->id == $projectLand->user_id)
                        <div id="menu2" class="tab-pane fade ">
                            <?php
                            $sensitivity = [];
                            $annual_rate = [];
                            if (isset($plan)) {
                            $sensitivity = $plan;
                            } elseif (old() !== null) {
                            $sensitivity = old();
                            }
                            ?>
                            <form action="{{ route('sensitivity.store.form', ['projectLand' => $projectLand]) }}"
                                method="POST">
                                {{ csrf_field() }}
                                <Div class="ProjectList">
                                    <div class="row">
                                        <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                                        <input type="hidden" name="project_land_id" value="{{ $projectLand->id }}">

                                        @foreach ($sales_forms as $item)
                                            <?php $selling_price = @$projectLand
                                            ->plans()
                                            ->where('type', $item)
                                            ->first()->selling_price; ?>

                                            <div class="dashboard_item  col-8">
                                                <div class="projectItem">
                                                    {{ __(ucwords($item) . ' Price') }} <br> {{ __('Per Area Unit') }}
                                                </div>
                                                <div class="formItem">
                                                    <input type="text"
                                                        placeholder="{{ __(ucwords($item) . ' Price Per Area Unit') }}"
                                                        disabled readonly value="{{ number_format($selling_price, 0) }}"
                                                        class="form-control" id="marketing_campain">
                                                </div>
                                            </div>

                                            <div class="dashboard_item col-4">
                                                <div class="projectItem">
                                                    {{ __('Rate') }} <br> % (+/-)
                                                </div>
                                                <div class="formItem">
                                                    <input type="text" name="{{ $item }}"
                                                        placeholder="{{ __('Rate') }}" value="{{ @$sensitivity[$item] }}"
                                                        class="form-control" id="{{ $item }}">
                                                </div>
                                            </div>

                                        @endforeach
                                        {{-- Construction Cost Per Unit --}}

                                        <div class="dashboard_item col-8">
                                            <div class="projectItem">
                                                {{ __('Construction Cost') }} <br> {{ __('Per Unit') }}
                                            </div>
                                            <div class="formItem">
                                                <input type="text" step="any"
                                                    placeholder="{{ __('Construction Cost Per Unit') }}" disabled readonly
                                                    value="{{ number_format($construction_plan, 0) }}" class="form-control"
                                                    id="construction_plan_price">
                                            </div>
                                        </div>

                                        <div class="dashboard_item col-4">
                                            <div class="projectItem">
                                                {{ __('Rate') }}<br> % (+/-)
                                            </div>
                                            <div class="formItem">
                                                <input type="number" step="any" name="construction_plan"
                                                    placeholder="{{ __('Rate') }}"
                                                    value="{{ @$sensitivity['construction_plan'] }}" class="form-control"
                                                    id="construction_plan">
                                            </div>
                                        </div>
                                        {{-- Landscape Cost Per Unit --}}

                                        <div class="dashboard_item col-8">
                                            <div class="projectItem">
                                                {{ __('Landscape Cost') }} <br> {{ __('Per Unit') }}
                                            </div>
                                            <div class="formItem">
                                                <input type="text" placeholder="{{ __('Landscape Cost Per Unit') }}" disabled
                                                    readonly value="{{ number_format($land_scape_plan, 0) }}"
                                                    class="form-control" id="lands">
                                            </div>
                                        </div>
                                        <div class="clearfix"></div>

                                        <div class="dashboard_item col-4">
                                            <div class="projectItem">
                                                {{ __('Rate') }} <br> % (+/-)
                                            </div>
                                            <div class="formItem">
                                                <input type="number" step="any" name="land_scape_plan"
                                                    placeholder="{{ __('Rate') }}"
                                                    value="{{ @$sensitivity['land_scape_plan'] }}" class="form-control"
                                                    id="land_scape_plan">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="clearfix"></div>
                                    <button type="submit" class="btn btn-rev float-right">{{ __('Save') }}</button>
                                    <a href="{{ route('main.project.page', [$projectLand->id]) }}"
                                        class="btn btn-rev float-right main-page-button">{{ __('Go To Main Page') }}</a>

                                </Div>
                            </form>
                        </div>
                    @endif
                @endauth
            </div>
        </div>
    </div>
    <div class="clearfix"></div>
    <input type="hidden" id="total" data-total="{{ json_encode($total_sales['chart_data']) }}">
    <input type="hidden" id="accumelated_net_cash_flow_chart"
        data-total="{{ json_encode($accumelated_net_cash_flow_chart) }}">
@endsection
@section('script')

    <script src="https://cdn.amcharts.com/lib/4/core.js"></script>
    <script src="https://cdn.amcharts.com/lib/4/charts.js"></script>
    <script src="https://cdn.amcharts.com/lib/4/themes/dataviz.js"></script>
    <script src="https://cdn.amcharts.com/lib/4/themes/animated.js"></script>


    <!-- Chart code -->
    <script>
        am4core.ready(function() {

            // Themes begin
            am4core.useTheme(am4themes_animated);
            // Themes end

            // Create chart instance
            var chart = am4core.create("chartdiv1", am4charts.PieChart);

            // Add data
            chart.data = $('#total').data('total');
            chart.dateFormatter.inputDateFormat = "yyyy-MM-dd";
            // Add and configure Series
            var pieSeries = chart.series.push(new am4charts.PieSeries());
            pieSeries.dataFields.value = "total";
            pieSeries.dataFields.category = "name";
            pieSeries.innerRadius = am4core.percent(50);
            pieSeries.ticks.template.disabled = true;
            pieSeries.labels.template.disabled = true;

            var rgm = new am4core.RadialGradientModifier();
            rgm.brightnesses.push(-0.8, -0.8, -0.5, 0, -0.5);
            pieSeries.slices.template.fillModifier = rgm;
            pieSeries.slices.template.strokeModifier = rgm;
            pieSeries.slices.template.strokeOpacity = 0.4;
            pieSeries.slices.template.strokeWidth = 0;

            chart.legend = new am4charts.Legend();
            chart.legend.position = "bottom";

        }); // end am4core.ready()

    </script>
    <!-- Chart code -->
    <script>
        am4core.ready(function() {

            // Themes begin
            am4core.useTheme(am4themes_dataviz);
            am4core.useTheme(am4themes_animated);
            // Themes end

            // Create chart instance
            var chart = am4core.create("chartdiv", am4charts.XYChart);
            chart.fontSize = 9;

            // Add data
            chart.data = $('#accumelated_net_cash_flow_chart').data('total');

            // Set input format for the dates
            chart.dateFormatter.inputDateFormat = "yyyy-MM-dd";


            // Create axes
            var dateAxis = chart.xAxes.push(new am4charts.DateAxis());
            var valueAxis = chart.yAxes.push(new am4charts.ValueAxis());

            // Create series
            var series = chart.series.push(new am4charts.LineSeries());
            series.dataFields.valueY = "price";
            series.dataFields.dateX = "date";
            series.tooltipText = "{price}"
            series.strokeWidth = 2;
            series.minBulletDistance = 5;

            // Drop-shaped tooltips
            series.tooltip.background.cornerRadius = 20;
            series.tooltip.background.strokeOpacity = 0;
            series.tooltip.pointerOrientation = "vertical";
            series.tooltip.label.minWidth = 40;
            series.tooltip.label.minHeight = 40;
            series.tooltip.label.textAlign = "middle";
            series.tooltip.label.textValign = "middle";

            // Make bullets grow on hover
            var bullet = series.bullets.push(new am4charts.CircleBullet());
            bullet.circle.strokeWidth = 2;
            bullet.circle.radius = 4;
            bullet.circle.fill = am4core.color("#fff");

            var bullethover = bullet.states.create("hover");
            bullethover.properties.scale = 1.3;

            // Make a panning cursor
            chart.cursor = new am4charts.XYCursor();
            chart.cursor.behavior = "panXY";
            chart.cursor.xAxis = dateAxis;
            chart.cursor.snapToSeries = series;
            valueAxis.cursorTooltipEnabled = false;

            // Create vertical scrollbar and place it before the value axis
            // chart.scrollbarY = new am4core.Scrollbar();
            // chart.scrollbarY.parent = chart.leftAxesContainer;
            // chart.scrollbarY.toBack();

            // Create a horizontal scrollbar with previe and place it underneath the date axis
            chart.scrollbarX = new am4charts.XYChartScrollbar();
            chart.scrollbarX.series.push(series);
            chart.scrollbarX.parent = chart.bottomAxesContainer;

            dateAxis.start = 0.01;
            dateAxis.keepSelection = true;


        }); // end am4core.ready()

    </script>
@stop

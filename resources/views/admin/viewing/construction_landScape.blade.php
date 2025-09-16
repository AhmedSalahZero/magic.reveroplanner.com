@extends('layouts.view_layout')
@section('tab_content')

        <div class="table-responsive">

            <table class="table table-hover text-center" style="width: 100%;">

                <thead>
                    <tr class="tr-color">
                        <th class="tr-color">{{ __('Description') }}</th>
                        <th class="tr-color">{{ __('Value') }}</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $name =( $type == "construction_plan" ? "Construction Plan": "Landscape");
                          $area_name =( $type == "construction_plan" ? "Built-Up": "Landscape");?>
                    {{--   Plan --}}
                    <tr>
                        <th colspan="2" class="share_header"> {{ __($name) }}</th>
                    </tr>
                    <tr class="tr-color">
                        <th class="tr-color">{{__("Total " .$area_name." Area")}}</th>
                        <td class="h5 text-dark td-style">{{ number_format($plan->builtup_area) ?? '-' }}</td>
                    </tr>

                    <tr class="tr-color">
                        <th class="tr-color">{{ __($name.' Start Date') }}</th>
                        <td class="h5 text-dark td-style">{{isset($plan->start_date) ?date('M-Y',strtotime($plan->start_date)) : '-' }}</td>
                    </tr>

                    <tr class="tr-color">
                        <th class="tr-color">{{ __('Average Construction Plan Cost / Area Unit') }} </th>
                        <td class="h5 text-dark td-style">{{ $plan->cost_per_unit  ?? '-'  }}  </td>
                    </tr>
                    <tr class="tr-color">
                        <th class="tr-color">{{ __('Cost Annual Progression Rate') }} %</th>
                        <td class="h5 text-dark td-style">{{ $plan->annual_progression_rate  ?? '-'  }} %</td>
                    </tr>
                    <tr class="tr-color">
                        <th class="tr-color">{{ __('Contingency Rate') }} %</th>
                        <td class="h5 text-dark td-style">{{ $plan->contingency_rate  ?? '-'  }} %</td>
                    </tr>

                    {{--  Construction Plan Annual Execution --}}
                    <tr>
                        <th colspan="2" class="share_header"> {{ __($name .' Annual Execution') }}</th>
                    </tr>
                    @foreach ($years as $year)
                            <tr class="tr-color">
                                <th class="tr-color">{{__("Year") . ' '. $year}} ( % )</th>
                                <td class="h5 text-dark td-style">{{ $annual_rate[$year] ?? 0 }} %</td>
                            </tr>
                    @endforeach

                    {{--  Payment Plan  --}}
                    <tr>
                        <th colspan="2" class="share_header"> {{ __(  'Payment Plan') }}</th>
                    </tr>
                    <tr class="tr-color">
                        <th class="tr-color">{{ __( 'Down Payment') }} %</th>
                        <td class="h5 text-dark td-style">{{ $plan->down_payment ?? '-' }} %</td>
                    </tr>
                    <tr class="tr-color">
                        <th class="tr-color">{{ __( 'Remaining Balance Rate One') }} %</th>
                        <td class="h5 text-dark td-style">{{ $plan->balance_rate_one ?? '-' }} %</td>
                    </tr>
                    <tr class="tr-color">
                        <th class="tr-color">{{__( 'Due In (Days)')  }}</th>
                        <td class="h5 text-dark td-style">{{  $plan->balance_one_due_in ?? '-' }}</td>
                    </tr>
                    <tr class="tr-color">
                        <th class="tr-color">{{ __( 'Remaining Balance Rate Two')  }}%</th>
                        <td class="h5 text-dark td-style">{{ $plan->balance_rate_two ?? '-' }} %</td>
                    </tr>
                    <tr class="tr-color">
                        <th class="tr-color">{{__( 'Due In (Days)')  }}</th>
                        <td class="h5 text-dark td-style">{{  $plan->balance_two_due_in ?? '-' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
@endsection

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
                    {{--  Saleable Plan --}}
                    <tr>
                        <th colspan="2" class="share_header"> {{ __( ucwords($type) . ' Saleable Area') }}</th>
                    </tr>
                    <tr class="tr-color">
                        <th class="tr-color">{{ __( ucwords( $type) . ' Saleable Area') }}</th>
                        <td class="h5 text-dark td-style">{{ number_format($project->$type) ?? '-' }}</td>
                    </tr>

                    <tr class="tr-color">
                        <th class="tr-color">{{__( 'Selling Price Per Area Unit')  }}</th>
                        <td class="h5 text-dark td-style">{{ number_format($saleableArea->selling_price) ?? '-' }}</td>
                    </tr>
                    <tr class="tr-color">
                        <th class="tr-color">{{ __('Annual Progression Rate') }} %</th>
                        <td class="h5 text-dark td-style">{{ $saleableArea->annual_progression_rate  ?? '-'  }} %</td>
                    </tr>

                    {{--  Annual Sales Rate --}}
                    <tr>
                        <th colspan="2" class="share_header"> {{ __('Annual Sales Rate') }}</th>
                    </tr>
                    @foreach ($years as $year)
                            <tr class="tr-color">
                                <th class="tr-color">{{__("Year") . ' '. $year}} ( % )</th>
                                <td class="h5 text-dark td-style">{{ $annual_rate[$year] ?? 0 }} %</td>
                            </tr>
                    @endforeach

                    {{--  Collection Plan  --}}
                    <tr>
                        <th colspan="2" class="share_header"> {{ __(  'Collection Plan') }}</th>
                    </tr>
                    <tr class="tr-color">
                        <th class="tr-color">{{ __( 'Down Payment') }} %</th>
                        <td class="h5 text-dark td-style">{{ $saleableArea->down_payment ?? '-' }} %</td>
                    </tr>
                    <tr class="tr-color">
                        <th class="tr-color">{{ __( 'Total Annual Collection') }} %</th>
                        <td class="h5 text-dark td-style">{{ $saleableArea->annual_collection_rate ?? '-' }} %</td>
                    </tr>
                    <tr class="tr-color">
                        <th class="tr-color">{{__( 'Annual Count')  }}</th>
                        <td class="h5 text-dark td-style">{{  $saleableArea->annual_collection_count ?? '-' }}</td>
                    </tr>
                    <tr class="tr-color">
                        <th class="tr-color">{{ __( 'Total Installment Collection')  }}%</th>
                        <td class="h5 text-dark td-style">{{ $saleableArea->installment_collection_rate ?? '-' }} %</td>
                    </tr>
                    <tr class="tr-color">
                        <th class="tr-color">{{ __('Installment Count') }}</th>
                        <td class="h5 text-dark td-style">{{ $saleableArea->installment_collection_count ?? '-' }}</td>
                    </tr>
                    <tr class="tr-color">
                        <th class="tr-color">{{ __('Installment Count') }}</th>
                        <td class="h5 text-dark td-style">{{ isset($saleableArea->installment_collection_interval ) ? __(ucfirst($saleableArea->installment_collection_interval)) : '-' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
@endsection
